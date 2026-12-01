<?php

namespace App\Helpers;

use App\Models\BankStatementFile;
use App\Models\ExpenseAttachment;
use App\Models\InvoiceCredited;
use App\Models\InvoiceEmail;
use App\Models\NavCreditNotes;
use App\Models\NavInvoice;
use App\Models\User;
use App\Models\VatReport;
use Illuminate\Support\Facades\Session;
use Storage;
use App\Support\TenantQuery;

trait CustomerDbHelper
{
    //
    use DbHelper;

    protected function clearCustomerData(User $user)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        InvoiceCredited::where('tenant_slug', $slug)->delete();

        NavCreditNotes::where('tenant_slug', $slug)->delete();
        NavInvoice::where('tenant_slug', $slug)->delete();

        ExpenseAttachment::where('slug', $slug)
            ->get()
            ->each(function ($file) {

                Storage::disk($file->disk)->delete($file->file_path);
                $file->delete();
            });

        ExpenseAttachment::where('slug', $slug)->delete();

        $bankStatementFiles = BankStatementFile::where('user_id', $user->id)->pluck('stored_path')->toArray();

        foreach ($bankStatementFiles as $file) {
            Storage::disk('local')->delete($file);
        }
        BankStatementFile::where('user_id', $user->id)->delete();
        // clear users information
        TenantQuery::table('clients', $slug)->delete();
        TenantQuery::table('expenses', $slug)->delete();
        TenantQuery::table('invoices', $slug)->delete();
        TenantQuery::table('invoices', $slug)->delete();
        TenantQuery::table('credit_notes', $slug)->delete();
        TenantQuery::table('itemables', $slug)->delete();
        TenantQuery::table('expense_categories', $slug)->delete();
        TenantQuery::table('item_taxes', $slug)->delete();

        InvoiceEmail::where('slug', $slug)->delete();
        VatReport::where('user_id', $user->id)->delete();
    }

    protected function updateCustomer(int $customerId, array $data)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        TenantQuery::table('clients', $slug)
            ->where('userid', $customerId)
            ->update($data);

        return TenantQuery::table('clients', $slug)
            ->where('userid', $customerId)
            ->first();
    }

    protected function retrieveCountries()
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return $db->table('countries')
            ->orderBy('short_name', 'asc')
            ->get();
    }

    protected function retrieveCountriesRegister()
    {
        $db = $this->tenantDb();

        return $db->table('countries')
            ->orderBy('short_name', 'asc')
            ->get();
    }

    protected function retrieveCountry(int $countryId)
    {
        $db = $this->tenantDb();

        return $db->table('countries')
            ->where('country_id', $countryId)
            ->orderBy('short_name', 'asc')
            ->first();
    }

    protected function retrieveEvents()
    {
        // The old CRM backend's admin notification feed; no local equivalent.
        return collect();
    }

    protected function retrieveCurrencies($toArray = false, $customArray = false, $slug = null,$nameOnly = false)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');

        if ($customArray) {
            return $db->table('currencies')
                ->select('id', 'name')
                ->orderBy('name', 'asc')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->name => $item->id];
                })
                ->toArray();
        }

        if($nameOnly){
            return $db->table('currencies')
                ->pluck('name')
                ->toArray();
        }

        if ($toArray) {
            return $db->table('currencies')
                ->pluck('id')
                ->toArray();
        }

        return $db->table('currencies')
            ->orderBy('name', 'asc')
            ->get();
    }

    protected function createCustomer(array $data, $slug = null)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');

        // clients' primary key is "userid"; PostgreSQL needs it named to return it.
        return TenantQuery::table('clients', $slug)
            ->insertGetId($data, 'userid');
    }

    protected function retrieveCustomersFromPerfex(int $perPage = 15)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('clients', $slug, 'c')
            ->leftJoin('countries as co', 'co.country_id', '=', 'c.country')
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.default_currency')

            ->select([
                'c.*',
                'co.short_name as country_code',
                'co.long_name as country_name',
                'cu.name as currency',
                'cu.symbol as currency_symbol',

            ])
            ->orderBy('c.userid', 'desc')
            ->paginate($perPage);
    }

    protected function hasCustomers()
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('clients', $slug)
            ->exists();
    }

    protected function hasPaymentModes()
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('payment_modes', $slug)
            ->exists();
    }

    protected function retrieveCustomersFromPerfexWithInvoices(int $perPage = 15, $search = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('clients', $slug, 'c')
            ->leftJoin('countries as co', 'co.country_id', '=', 'c.country')
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.default_currency')
            ->join('invoices as i', fn ($j) => $j->on('i.clientid', '=', 'c.userid')->where('i.tenant_slug', '=', $slug))
            ->select([
                'c.*',
                'co.short_name as country_code',
                'co.long_name as country_name',
                'cu.name as currency',
                'cu.symbol as currency_symbol',
                $db->raw('COUNT(i.id) as invoices_count'),
            ])
            ->groupBy(
                'c.userid',
                'co.short_name',
                'co.long_name',
                'cu.name',
                'cu.symbol'
            )
            ->when($search, function ($query) use ($search) {
                $query->whereLike('c.company', "%$search%");
            })
            ->havingRaw('COUNT(i.id) > 0')
            ->orderByDesc('invoices_count')
            ->paginate($perPage);
    }

    protected function retrieveCustomerFromPerfex(int $customerId, $temp_slug = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($temp_slug) {
            $slug = $temp_slug;
        }

        return TenantQuery::table('clients', $slug, 'c')
            ->leftJoin('countries as co', 'co.country_id', '=', 'c.country')
            ->select([
                'c.*',
                'co.short_name as country_code',
                'co.long_name as country_name',
            ])
            ->where('userid', $customerId)
            ->first();
    }

    protected function retrieveCustomerFromPerfexName(?string $name, ?string $vat, $slug)
    {
        $db = $this->tenantDb();

        $query = TenantQuery::table('clients', $slug, 'c')
            ->leftJoin('countries as co', 'co.country_id', '=', 'c.country')
            ->select([
                'c.*',
                'co.short_name as country_code',
                'co.long_name as country_name',
            ]);

        // prioritize VAT if provided
        if (! empty($vat)) {
            $query->where('vat', $vat);
        }

        // fallback or additional filter
        if (! empty($name)) {
            $query->whereLike('company', '%'.$name.'%');
        }

        return $query->first();
    }
}
