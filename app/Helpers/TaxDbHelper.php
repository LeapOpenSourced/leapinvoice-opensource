<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Session;

trait TaxDbHelper
{
    //
    use DbHelper;

    protected function getTaxes($perPage = 15, $noPage = false)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        if ($noPage) {
            return $db->table($slug.'_tbltaxes')->get();
        }

        return $db->table($slug.'_tbltaxes')->paginate($perPage);
    }

    protected function createTax(array $payload)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tbltaxes')->insert($payload) > 0;
    }

    protected function removeTax($taxId)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $count = $db->table($slug.'_tblexpenses')->where('tax', $taxId)->orWhere('tax2', $taxId)->count();
        if ($count > 0) {
            // return 2 if currently used
            return 2;
        }

        return $db->table($slug.'_tbltaxes')->delete($taxId) > 0;

    }

    protected function updateTax(int $taxId, array $payload)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tbltaxes')->where('id', $taxId)->update($payload) > 0;
    }

    protected function getTax(int $taxId, $slug = null)
    {
        if (! $taxId) {
            return null;
        }
        $db = $this->connectToPerfexDatabase();
        $slug = $slug ?? Session::get('tenant.slug');

        return $db->table($slug.'_tbltaxes')->where('id', $taxId)->first();
    }
}
