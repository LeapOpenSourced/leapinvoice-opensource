<?php

namespace App\Contracts;

use App\Models\BankStatementFile;

interface BankStatementContract
{
    public function parse(string $pdfPath, $id);

    public function delete(BankStatementFile $bankStatementFile);

    public function cleanBankStatement(string $text): string;

    public function parseExpensesWithClaude(string $statementText): mixed;
}
