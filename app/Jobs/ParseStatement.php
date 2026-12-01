<?php

namespace App\Jobs;

use App\Models\BankStatementExpense;
use App\Models\BankStatementFile;
use App\Models\User;
use App\Services\BankStatementService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Smalot\PdfParser\Parser;
use Throwable;

class ParseStatement implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 300;

    public function __construct(
        public string $pdfPath,
        public int $bankStatementFileId,
        public int $userId,
    ) {}

    public function handle(BankStatementService $parserService): void
    {
        $user = User::find($this->userId);

        if (! $user || $user->parsing_limit === 0) {
            return;
        }

        $bankStatementFile = BankStatementFile::find($this->bankStatementFileId);

        if (! $bankStatementFile) {
            return;
        }

        // prevent duplicate parsing
        if ($bankStatementFile->expenses()->exists()) {
            return;
        }

        $bankStatementFile->update([
            'parsing' => 1,
        ]);

        try {

            $fullPath = storage_path('app/private/'.$this->pdfPath);

            $parser = new Parser;
            $pdf = $parser->parseFile($fullPath);

            $text = $pdf->getText();

            $cleaned = $parserService->cleanBankStatement($text);

            $parsed = $parserService->parseExpensesWithClaude($cleaned);

            if ($parsed === 400) {

                $bankStatementFile->update([
                    'parsing' => 0,
                ]);

                return;
            }

            if (isset($parsed['expenses'])) {

                foreach ($parsed['expenses'] as $expense) {

                    BankStatementExpense::create([
                        'bank_statement_file_id' => $bankStatementFile->id,
                        'amount' => $expense['amount'],
                        'currency' => $expense['currency'] ?? null,
                        'transaction_date' => $expense['date'] ?? null,
                        'description' => $expense['description'] ?? null,
                        'counterparty' => $expense['counterparty'] ?? null,
                    ]);
                }
            }

            if (! $parsed) {
                $bankStatementFile->update([
                    'parsing' => 0,
                ]);

                return;
            }

            $bankStatementFile->update([
                'parsed' => true,
                'parsing' => 0,
            ]);

            $user->update([
                'parsing_limit' => max(0, $user->parsing_limit - 1),
            ]);

        } catch (Throwable $e) {

            $bankStatementFile->update([
                'parsing' => 0,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
