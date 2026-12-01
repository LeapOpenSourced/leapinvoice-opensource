<?php

use App\Helpers\CreditNoteDbHelper;
use App\Helpers\CustomerDbHelper;
use App\Helpers\DashboardDbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Helpers\InvoiceDbHelper;
use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantProvisioner;
use App\Support\Countries;
use App\Support\TenantQuery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * Exposes the tenant data helpers (the same traits the controllers use).
 */
class TenantDataHarness
{
    use CreditNoteDbHelper, CustomerDbHelper, DashboardDbHelper, ExpenseDbHelper, InvoiceDbHelper;

    public function __call(string $method, array $args)
    {
        return $this->{$method}(...$args);
    }
}

function actAsTenant(Tenant $tenant): TenantDataHarness
{
    $user = User::where('tenant_id', $tenant->id)->first()
        ?? User::factory()->create(['tenant_id' => $tenant->id, 'slug' => $tenant->slug, 'default_currency' => 3]);

    test()->actingAs($user);
    Session::put('tenant', ['id' => $tenant->id, 'slug' => $tenant->slug]);

    return new TenantDataHarness;
}

/**
 * Creates a client and an invoice with one taxed line for the current tenant.
 */
function seedInvoice(TenantDataHarness $h, float $rate = 100.0): array
{
    $clientId = $h->createCustomer([
        'company' => 'Acme ApS',
        'vat' => 'DK12345678',
        'default_currency' => 3,
        'address' => 'Street 1',
        'city' => 'Copenhagen',
        'zip' => '1000',
        'country' => Countries::idFor('DK'),
        'datecreated' => now(),
    ]);

    $invoiceId = $h->createNewInvoice([
        'clientid' => $clientId,
        'number' => $h->getNextInvoiceNumber(),
        'prefix' => 'INV-',
        'number_format' => 1,
        'date' => now()->subDays(40)->toDateString(),
        'duedate' => now()->subDays(10)->toDateString(),
        'datecreated' => now(),
        'currency' => 3,
        'subtotal' => $rate,
        'total' => $rate * 1.25,
        'adjustment' => 0,
        'clientnote' => '',
        'adminnote' => '',
        'addedfrom' => 1,
    ]);

    $h->insertItemToInvoice($invoiceId, [[
        'description' => 'Consulting',
        'qty' => 1,
        'rate' => $rate,
        'tax' => (object) ['taxrate' => 25, 'name' => 'VAT'],
    ]]);

    return [$clientId, $invoiceId];
}

beforeEach(function () {
    Countries::flush();
    $provisioner = app(TenantProvisioner::class);
    $this->tenantA = $provisioner->create('Tenant A');
    $this->tenantB = $provisioner->create('Tenant B');
});

it('seeds reference data and per-tenant defaults', function () {
    expect(DB::table('currencies')->where('id', 3)->value('name'))->toBe('DKK')
        ->and(DB::table('currencies')->whereIn('id', [1, 2, 4])->pluck('name')->all())->toBe(['USD', 'EUR', 'HUF'])
        ->and(Countries::idFor('HU'))->not->toBeNull()
        ->and(TenantQuery::table('tenant_options', $this->tenantA->slug)->pluck('value', 'name')->all())
        ->toEqual(['next_invoice_number' => '1', 'invoice_prefix' => 'INV-']);
});

it('creates and lists invoices, items, payments and credit notes for a tenant', function () {
    $h = actAsTenant($this->tenantA);
    [$clientId, $invoiceId] = seedInvoice($h);

    expect($h->getNextInvoiceNumber())->toEqual(2);

    $invoice = $h->retrieveInvoiceFromPerfex($invoiceId);
    expect($invoice->formatted_number)->toBe('INV-000001');

    $items = $h->getInvoiceItems($invoiceId);
    expect($items)->toHaveCount(1)
        ->and((float) $items->first()->taxrate)->toBe(25.0);

    // Unpaid and past its due date.
    expect($h->retrieveInvoicesFromPerfexDue(3))->toHaveCount(1);

    $h->markInvoiceAsPaidInPerfex($invoiceId, ['amount_pay' => 50]);

    $list = $h->retrieveInvoicesFromPerfex(15, 3);
    expect($list->total())->toBe(1)
        ->and((float) $list->items()[0]->paid_balance)->toBe(50.0)
        ->and((int) $list->items()[0]->is_due)->toBe(1);

    expect($h->retrieveCustomersFromPerfexWithInvoices()->total())->toBe(1);

    $creditId = $h->createNewCreditNote([
        'clientid' => $clientId,
        'number' => $h->getNextCreditNumber(),
        'prefix' => 'CN-',
        'number_format' => 1,
        'date' => now()->toDateString(),
        'datecreated' => now(),
        'currency' => 3,
        'subtotal' => 40,
        'total' => 40,
        'reference_no' => null,
    ]);
    expect($h->applyCredit($creditId, ['amount' => 40, 'selected_invoice' => $invoiceId]))->toBe(1);

    expect((float) $h->retrieveCreditNoteFromPerfex($creditId)->credited_amount)->toBe(40.0);
    expect($h->retrieveCreditNotesFromPerfex(15, 3)->total())->toBe(1);
    expect((float) $h->retrieveInvoicesFromPerfex(15, 3)->items()[0]->overall_amount)->toBe(90.0);
});

it('creates and lists expenses for a tenant', function () {
    $h = actAsTenant($this->tenantA);

    $categoryId = $h->createExpenseCategory(['name' => 'Software', 'description' => '']);
    $h->createPaymentMode(['name' => 'Card', 'description' => '', 'selected_by_default' => 1]);
    $modeId = TenantQuery::table('payment_modes', $this->tenantA->slug)->value('id');

    $h->createExpense([
        'expense_name' => 'Laptop',
        'category' => $categoryId,
        'currency' => 3,
        'amount' => 1000,
        'date' => now()->toDateString(),
        'paymentmode' => $modeId,
        'addedfrom' => 1,
        'dateadded' => now(),
    ]);

    $expenses = $h->retrieveExpenses(15, 3, 'lap');
    expect($expenses->total())->toBe(1)
        ->and($expenses->items()[0]->expense_name)->toBe('Laptop');
});

it('isolates every tenant from the others', function () {
    $a = actAsTenant($this->tenantA);
    [, $invoiceId] = seedInvoice($a);
    $a->createExpense([
        'expense_name' => 'Secret',
        'category' => 0,
        'currency' => 3,
        'amount' => 5,
        'date' => now()->toDateString(),
        'addedfrom' => 1,
        'dateadded' => now(),
    ]);

    $b = actAsTenant($this->tenantB);

    expect($b->retrieveInvoicesFromPerfex(15, 3)->total())->toBe(0)
        ->and($b->retrieveInvoiceFromPerfex($invoiceId))->toBeNull()
        ->and($b->getInvoiceItems($invoiceId))->toHaveCount(0)
        ->and($b->retrieveCustomersFromPerfex()->total())->toBe(0)
        ->and($b->retrieveExpenses(15, 3)->total())->toBe(0)
        ->and($b->getNextInvoiceNumber())->toEqual(1);

    // Writes from tenant B cannot touch tenant A's rows.
    $b->removeInvoice($invoiceId);
    expect(TenantQuery::table('invoices', $this->tenantA->slug)->where('id', $invoiceId)->exists())->toBeTrue();

    // Inserts are stamped with the writing tenant.
    [, $invoiceB] = seedInvoice($b);
    expect(DB::table('invoices')->where('id', $invoiceB)->value('tenant_slug'))->toBe($this->tenantB->slug);
});

it('deletes all of a tenant\'s data and nothing else', function () {
    seedInvoice(actAsTenant($this->tenantA));
    seedInvoice(actAsTenant($this->tenantB));

    app(TenantProvisioner::class)->delete($this->tenantA);

    foreach (TenantProvisioner::TENANT_TABLES as $table) {
        expect(DB::table($table)->where('tenant_slug', $this->tenantA->slug)->count())->toBe(0);
    }
    expect(DB::table('invoices')->where('tenant_slug', $this->tenantB->slug)->count())->toBe(1);
});

it('matches users to countries by ISO code', function () {
    $user = User::factory()->make(['country' => Countries::idFor('HU')]);

    expect($user->isHungary())->toBeTrue()
        ->and($user->isDenmark())->toBeFalse();
});
