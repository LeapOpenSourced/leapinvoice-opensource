<?php

namespace App\Contracts;

use App\Models\User;

interface InvoiceContract
{
    //

    public function store(array $inputs, User $user, NavContract $navService, $isApi = false);

    public function setInvoicePrefix(User $user, string $prefix);

    public function setInvoiceNumber(User $user, $number);

    public function getOptions(User $user);

    public function economicStore($validated, User $user);

    public function fetchAllEconomicInvoices($type, $year, User $user, $pageSize = 10);
}
