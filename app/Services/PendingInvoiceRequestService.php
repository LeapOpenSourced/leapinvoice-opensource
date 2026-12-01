<?php

namespace App\Services;

use App\Contracts\PendingInvoiceRequestContract;
use App\Helpers\ExpenseDbHelper;
use App\Models\ExpenseAttachmentLink;
use App\Models\PendingInvoiceRequest;
use App\Support\TenantQuery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PendingInvoiceRequestService implements PendingInvoiceRequestContract
{
    use ExpenseDbHelper;

    public function __construct()
    {
        //
    }

    public function getAllPendingRequestsForUser($tenant_id, bool $onlyApproved = false)
    {
        $query = PendingInvoiceRequest::where('tenant_id', $tenant_id);
        if ($onlyApproved) {
            $query->where('is_approved', true);
        } else {
            $query->where('is_approved', false);
        }

        return $query->paginate(20);
    }

    public function addPendingRequestToExpense(array $data, PendingInvoiceRequest $pendingInvoiceRequest)
    {
        $slug = Session::get('tenant.slug');
        // Fall back to this tenant's first category / default payment mode.
        $category = $data['category']
            ?? TenantQuery::table('expense_categories', $slug)->orderBy('id')->value('id')
            ?? 0;
        $payment_mode = $data['payment_mode']
            ?? TenantQuery::table('payment_modes', $slug)->orderByDesc('selected_by_default')->orderBy('id')->value('id');

        $invoiceNumber = $pendingInvoiceRequest->meta_data['invoice_number'] ?? '';
        $companyName = trim((string) ($pendingInvoiceRequest->company_name ?? ''));

        if ($companyName !== '' && $invoiceNumber !== '') {
            $expenseName = $companyName.' — '.$invoiceNumber;
        } elseif ($invoiceNumber !== '') {
            $expenseName = $invoiceNumber;
        } elseif ($companyName !== '') {
            $expenseName = __('pending.expense_fallback_name', ['company' => $companyName]);
        } else {
            $expenseName = __('pending.expense_fallback_name', ['company' => $pendingInvoiceRequest->user_email]);
        }

        $currencyId = $this->resolveCurrencyIdByName($pendingInvoiceRequest->currency_name)
            ?? (int) (Auth::user()->default_currency ?? 0);

        $payload = array_filter([
            'expense_name' => $expenseName,
            'note' => $pendingInvoiceRequest->note ?? '',
            'category' => $category,
            'amount' => $pendingInvoiceRequest->total ?? 0,
            'date' => optional($pendingInvoiceRequest->created_at)->toDateString() ?? now()->toDateString(),
            'clientid' => 0,
            'currency' => $currencyId ?: null,
            'addedfrom' => 3,
            'billable' => false,
            'create_invoice_billable' => 0,
            'dateadded' => now(),
            'paymentmode' => $payment_mode,
            'reference_no' => $invoiceNumber,
            'recurring' => null,
            'repeat_every_custom' => null,
            'repeat_type_custom' => null,
        ], static fn ($value) => $value !== null && $value !== '');

        $expenseId = $this->createExpense($payload);

        ExpenseAttachmentLink::create([
            'expense_id' => $expenseId,
            'slug' => $slug,
            'invoice_id' => $pendingInvoiceRequest->invoice_id,
            'owner_id' => $pendingInvoiceRequest->from_user_id,
            'sender_slug' => $pendingInvoiceRequest->slug,
        ]);

        $pendingInvoiceRequest->is_approved = true;

        return $pendingInvoiceRequest->save();
    }

    private function resolveCurrencyIdByName(?string $name): ?int
    {
        $name = trim((string) $name);
        if ($name === '') {
            return null;
        }

        $db = $this->tenantDb();
        $row = $db->table('currencies')
            ->whereRaw('LOWER(name) = ?', [strtolower($name)])
            ->first();

        return $row?->id ? (int) $row->id : null;
    }
}
