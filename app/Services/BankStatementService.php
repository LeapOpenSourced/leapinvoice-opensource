<?php

namespace App\Services;

use App\BankStatement\PdfParser;
use App\Contracts\BankStatementContract;
use App\Helpers\DbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Jobs\ParseStatement;
use App\Models\BankStatementFile;
use Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class BankStatementService implements BankStatementContract
{
    use DbHelper;
    use ExpenseDbHelper;
    use PdfParser;

    public function __construct()
    {
        //
    }

    public function parse(string $pdfPath, $id): int
    {
        $user = Auth::user();

        // AI parsing uses the instance's own Anthropic key (CLAUDE_KEY).
        if (blank(config('services.claude.key'))) {
            return 0;
        }

        $bankStatementFile = BankStatementFile::find($id);

        if (! $bankStatementFile) {
            return 1;
        }

        if ($bankStatementFile->parsing) {
            return 0;
        }

        $bankStatementFile->update(['parsing' => 1, 'notified' => 0]);

        ParseStatement::dispatch(
            $pdfPath,
            $id,
            $user->id
        );

        return 1;
    }

    public function cleanBankStatement(string $text): string
    {
        $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');
        $text = str_replace("\xC2\xA0", ' ', $text);

        $text = preg_replace('/[\x{2000}-\x{200B}]/u', ' ', $text);

        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = preg_replace('/[ \t]+/', ' ', $text);

        $lines = explode("\n", $text);

        $clean = [];

        foreach ($lines as $line) {

            $line = trim($line);

            if ($line === '') {
                continue;
            }

            // remove generator text
            if (str_contains($line, 'Takarékinfo')) {
                continue;
            }

            // remove invoice section
            if (preg_match('/SZÁMLÁZOTT TÉTELEK/i', $line)) {
                break;
            }

            // remove legal paragraphs
            if (preg_match('/Tájékoztatjuk/i', $line)) {
                break;
            }

            // remove page markers
            if (preg_match('/oldal$/i', $line)) {
                continue;
            }

            $clean[] = $line;
        }

        return implode("\n", $clean);
    }

    public function delete(BankStatementFile $bankStatementFile)
    {
        Storage::disk('local')->delete($bankStatementFile->stored_path);

        $project_id = $bankStatementFile->id;
        // delete database record
        $bankStatementFile->delete();

        $this->removeExpensesOverride($project_id);

        return redirect()
            ->back()
            ->with('success', __('bank.bank_deleted'));
    }

    public function parseExpensesWithClaude(string $statementText): mixed
    {
        $ai_model = config('services.claude.model');
        $response = Http::withHeaders([
            'x-api-key' => config('services.claude.key'),
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model' => $ai_model,
            'max_tokens' => 2500,
            'temperature' => 0,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => "
Extract ONLY expenses (money leaving the account) from the following bank statement text.

Ignore:
- incoming transfers
- credits
- deposits
- opening/closing balances
- summaries

Return JSON only in this format:

{
  \"expenses\": [
    {
      \"date\": \"YYYY-MM-DD\",
      \"description\": \"\",
      \"counterparty\": \"\",
      \"amount\": number,
      \"currency\": \"\"
    }
  ]
}

Bank statement text:
{$statementText}
",
                ],
            ],
        ]);
        $data = $response->json();

        if (($data['type'] ?? null) === 'overloaded_error') {
            return 400;
        }

        $json = $data['content'][0]['text'] ?? '';

        // remove possible markdown wrappers
        $json = preg_replace('/^```json|```$/', '', trim($json));

        return json_decode($json, true) ?? [];
    }
}
