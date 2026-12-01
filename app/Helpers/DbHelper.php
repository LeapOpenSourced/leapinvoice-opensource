<?php

namespace App\Helpers;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Support\TenantQuery;

trait DbHelper
{
    //

    /**
     * Tenant data lives in the application's default database connection
     * (DB_CONNECTION); rows are scoped by tenant_slug.
     */
    protected function tenantDb(): ConnectionInterface
    {
        return DB::connection();
    }

    protected function getPaymentModes($toArray = false, $perPage = 0)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        if ($toArray) {
            return TenantQuery::table('payment_modes', $slug)->get()->toArray();
        }

        if ($perPage > 0) {
            return TenantQuery::table('payment_modes', $slug)->paginate($perPage);
        }

        return TenantQuery::table('payment_modes', $slug)->get();
    }

    protected function getPaymentMode($mode, $temp_slug = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($temp_slug) {
            $slug = $temp_slug;
        }

        return TenantQuery::table('payment_modes', $slug)
            ->where('id', $mode)
            ->first();
    }

    protected function getPaymentModeName($mode, $temp_slug = null)
    {
        $db = $this->tenantDb();

        $slug = $temp_slug;

        $query = TenantQuery::table('payment_modes', $slug);

        return $query
            ->where(function ($q) use ($mode) {
                $q->whereLike('name', '%'.$mode.'%')
                    ->orWhereLike('description', '%'.$mode.'%');
            })
            ->first();
    }
}
