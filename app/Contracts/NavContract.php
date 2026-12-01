<?php

namespace App\Contracts;

use App\Enums\Itemables;

interface NavContract
{
    //
    public function saveToNav(array $invoice_data, array $items, bool $test_run = false, Itemables $item_type = Itemables::INVOICE, $credit_id = null);

    public function checkNavSetup(int $userid);

    public function testConnection(array $data);
}
