<?php

namespace App\Contracts;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

interface ExpenseContract
{
    //
    public function create(array $inputs, User $user, $withAttachment = false, $isApi = false);

    public function list(User $user, $search = '', $startDate = null, $endDate = null);

    public function save_attachment(Request $request, $slug, $expense, $user_id);

    public function fetchEconomicExpenses(User $user, $limit = 10): array;

    public function parse(string $path, $id): int;

     public function parseExpensesWithClaude(string $statementText):mixed;

     public function parseInvoiceWithClaude(UploadedFile $file): array;

}
