<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Session;
use App\Support\TenantQuery;

trait TaxDbHelper
{
    //
    use DbHelper;

    protected function getTaxes($perPage = 15, $noPage = false)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($noPage) {
            return TenantQuery::table('taxes', $slug)->get();
        }

        return TenantQuery::table('taxes', $slug)->paginate($perPage);
    }

    protected function createTax(array $payload)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('taxes', $slug)->insert($payload) > 0;
    }

    protected function removeTax($taxId)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        $count = TenantQuery::table('expenses', $slug)->where(fn ($q) => $q->where('tax', $taxId)->orWhere('tax2', $taxId))->count();
        if ($count > 0) {
            // return 2 if currently used
            return 2;
        }

        return TenantQuery::table('taxes', $slug)->delete($taxId) > 0;

    }

    protected function updateTax(int $taxId, array $payload)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('taxes', $slug)->where('id', $taxId)->update($payload) > 0;
    }

    protected function getTax(int $taxId, $slug = null)
    {
        if (! $taxId) {
            return null;
        }
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');

        return TenantQuery::table('taxes', $slug)->where('id', $taxId)->first();
    }
}
