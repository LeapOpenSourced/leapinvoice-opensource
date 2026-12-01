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

trait CustomerDbHelper
{
    //
    use DbHelper;

    protected function clearCustomerData(User $user)
    {
        $db = $this->connectToPerfexDatabase();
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
        $db->table($slug.'_tblclients')->delete();
        $db->table($slug.'_tblexpenses')->delete();
        $db->table($slug.'_tblinvoices')->delete();
        $db->table($slug.'_tblinvoices')->delete();
        $db->table($slug.'_tblcreditnotes')->delete();
        $db->table($slug.'_tblitemable')->delete();
        $db->table($slug.'_tblexpenses_categories')->delete();
        $db->table($slug.'_tblitem_tax')->delete();

        InvoiceEmail::where('slug', $slug)->delete();
        VatReport::where('user_id', $user->id)->delete();
    }

    protected function updateCustomer(int $customerId, array $data)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $db->table($slug.'_tblclients')
            ->where('userid', $customerId)
            ->update($data);

        return $db->table($slug.'_tblclients')
            ->where('userid', $customerId)
            ->first();
    }

    protected function retrieveCountries()
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblcountries')
            ->orderBy('short_name', 'asc')
            ->get();
    }

    protected function retrieveCountriesRegister()
    {
        $db = $this->connectToPerfexDatabase();

        return $db->table('tblcountries')
            ->orderBy('short_name', 'asc')
            ->get();
    }

    protected function retrieveCountry(int $countryId)
    {
        $db = $this->connectToPerfexDatabase();

        return $db->table('tblcountries')
            ->where('country_id', $countryId)
            ->orderBy('short_name', 'asc')
            ->first();
    }

    protected function retrieveEvents()
    {
        $db = $this->connectToPerfexDatabase();

        return $db->table('tblnotifications')
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();
    }

    protected function retrieveCurrencies($toArray = false, $customArray = false, $slug = null,$nameOnly = false)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = $slug ?? Session::get('tenant.slug');

        if ($customArray) {
            return $db->table('tblcurrencies')
                ->select('id', 'name')
                ->orderBy('name', 'asc')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->name => $item->id];
                })
                ->toArray();
        }

        if($nameOnly){
            return $db->table('tblcurrencies')
                ->pluck('name')
                ->toArray();
        }

        if ($toArray) {
            return $db->table('tblcurrencies')
                ->pluck('id')
                ->toArray();
        }

        return $db->table('tblcurrencies')
            ->orderBy('name', 'asc')
            ->get();
    }

    protected function createCustomer(array $data, $slug = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = $slug ?? Session::get('tenant.slug');

        return $db->table($slug.'_tblclients')
            ->insertGetId($data);
    }

    protected function retrieveCustomersFromPerfex(int $perPage = 15)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblclients as c')
            ->leftJoin($slug.'_tblcountries as co', 'co.country_id', '=', 'c.country')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'c.default_currency')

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
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblclients')
            ->exists();
    }

    protected function hasPaymentModes()
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblpayment_modes')
            ->exists();
    }

    protected function retrieveCustomersFromPerfexWithInvoices(int $perPage = 15, $search = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblclients as c')
            ->leftJoin($slug.'_tblcountries as co', 'co.country_id', '=', 'c.country')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'c.default_currency')
            ->join($slug.'_tblinvoices as i', 'i.clientid', '=', 'c.userid')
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
                $query->where('c.company', 'like', "%$search%");
            })
            ->havingRaw('COUNT(i.id) > 0')
            ->orderByDesc('invoices_count')
            ->paginate($perPage);
    }

    protected function retrieveCustomerFromPerfex(int $customerId, $temp_slug = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        if ($temp_slug) {
            $slug = $temp_slug;
        }

        return $db->table($slug.'_tblclients as c')
            ->leftJoin($slug.'_tblcountries as co', 'co.country_id', '=', 'c.country')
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
        $db = $this->connectToPerfexDatabase();

        $query = $db->table($slug.'_tblclients as c')
            ->leftJoin($slug.'_tblcountries as co', 'co.country_id', '=', 'c.country')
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
            $query->where('company', 'LIKE', '%'.$name.'%');
        }

        return $query->first();
    }
}
