<?php

namespace App\Jobs;

use App\Helpers\ExpenseDbHelper;
use App\Models\FileExpense;
use App\Models\User;
use App\Services\ExpenseService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Throwable;

class ParseToExpense implements ShouldQueue
{
    use ExpenseDbHelper, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 300;

    public function __construct(
        public string $pdfPath,
        public int $bankStatementFileId,
        public int $userId,
    ) {}

    public function handle(ExpenseService $parserService): void
    {
        $user = User::find($this->userId);

        if (! $user || $user->parsing_limit === 0) {
            return;
        }

        $fileExpense = FileExpense::find($this->bankStatementFileId);

        if (! $fileExpense) {
            return;
        }

        // prevent duplicate parsing
        if ($fileExpense->expenses()->exists()) {
            return;
        }

        $fileExpense->update([
            'parsing' => 1,
        ]);

        try {

            $fullPath = storage_path('app/private/'.$this->pdfPath);

            $text = (new TesseractOCR($fullPath))->lang('eng')->run();

            $parsed = $parserService->parseExpensesWithClaude($text);

            if ($parsed === 400) {

                $fileExpense->update([
                    'parsing' => 0,
                ]);

                return;
            }

            if (isset($parsed['expenses'])) {

                foreach ($parsed['expenses'] as $expense) {
                    $payload = array_filter([
                        'expense_name' => $expense['description'] ?? 'Unknown Expense',
                        'note' => $expense['counterparty'] ?? '',
                        'category' => $expense['category'] ?? 0,
                        'amount' => $expense['amount'] ?? 0,
                        'date' => $expense['transaction_date'] ?? now(),
                        'clientid' => 0,
                        'currency' => DB::table('currencies')->where('name', strtoupper((string) ($expense['currency'] ?? 'USD')))->value('id') ?? 1,
                        'tax' => $expense['vat'] ?? 0,
                        'tax2' => $expense['total_vat'] ?? 0,
                        'addedfrom' => 1,
                        'billable' => false,
                        'project_id' => null,
                        'create_invoice_billable' => 0,
                        'dateadded' => $expense['date'] ?? now(),
                        'paymentmode' => null,
                        'reference_no' => '',
                        'recurring' => null,
                        'repeat_every_custom' => null,
                        'repeat_type_custom' => null,
                    ], static fn ($value) => $value !== null && $value !== '');

                    $this->createExpense($payload,$user->slug);
                }
            }

            if (! $parsed) {
                $fileExpense->update([
                    'parsing' => 0,
                ]);

                return;
            }

            $fileExpense->update([
                'parsed' => true,
                'parsing' => 0,
            ]);

            $user->update([
                'parsing_limit' => max(0, $user->parsing_limit - 1),
            ]);

        } catch (Throwable $e) {

            $fileExpense->update([
                'parsing' => 0,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
