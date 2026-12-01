<?php

namespace App\Contracts;

use App\Models\PendingInvoiceRequest;

interface PendingInvoiceRequestContract
{
    //

    public function getAllPendingRequestsForUser($tenant_id, bool $onlyApproved = false);

    public function addPendingRequestToExpense(array $data, PendingInvoiceRequest $pendingInvoiceRequest);
}
