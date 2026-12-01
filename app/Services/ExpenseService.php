<?php

namespace App\Services;

use App\Contracts\ExpenseContract;
use App\Helpers\CustomerDbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Jobs\ParseToExpense;
use App\Models\ExpenseAttachment;
use App\Models\FileExpense;
use App\Models\User;
use Auth;
use Cache;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use App\Support\TenantQuery;

class ExpenseService implements ExpenseContract
{
    use CustomerDbHelper,ExpenseDbHelper;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function create(array $inputs, User $user, $withAttachment = false, $isApi = false)
    {
        // use addedfrom column to check if the expense has attachments
        $addedfrom = $withAttachment ? 2 : 1;

        if ($isApi) {
            $db = $this->tenantDb();
            $currency = $db->table('currencies')->where('name', $inputs['currency'])->first();

            $inputs['currency'] = $currency->id ?? 1;

            $expense_category = TenantQuery::table('expense_categories', $user->slug)->where('name', $inputs['category'])->first();

            if (! $expense_category) {
                $inputs['category'] =
                  TenantQuery::table('expense_categories', $user->slug)
                      ->insertGetId(['name' => $inputs['category'], 'description' => $inputs['category']]);
            } else {
                $inputs['category'] = $expense_category->id;
            }

            $payment_mode = $this->getPaymentModeName($inputs['paymentmode'], $user->slug);

            if (! $payment_mode) {
                $this->createPaymentMode([
                    'name' => $inputs['paymentmode'] ?? '',
                    'description' => $inputs['paymentmode'] ?? '',
                    'selected_by_default' => 0,
                ], $user->slug);

                $inputs['paymentmode'] = $this->getPaymentModeName($inputs['paymentmode'], $user->slug)->id ?? null;

            } else {
                $inputs['paymentmode'] = $payment_mode->id;

            }
        }

        $payload = array_filter([
            'expense_name' => $inputs['expense_name'] ?? null,
            'note' => $inputs['note'] ?? null,
            'category' => $inputs['category'],
            'amount' => $inputs['amount'],
            'date' => $inputs['date'],
            'clientid' => $inputs['customer_id'] ?? 0,
            'currency' => $inputs['currency'],
            'tax' => $inputs['tax'] ?? 0,
            'tax2' => $inputs['tax2'] ?? 0,
            'addedfrom' => $addedfrom,
            'billable' => $inputs['billable'] ?? false,
            'create_invoice_billable' => 0,
            'dateadded' => now(),
            'paymentmode' => $inputs['paymentmode'] ?? null,
            'reference_no' => $inputs['reference_no'] ?? null,
            'recurring' => $inputs['recurring'] ?? null,
            'repeat_every_custom' => $inputs['repeat_every_custom'] ?? null,
            'repeat_type_custom' => $inputs['repeat_type_custom'] ?? null,
        ], static fn ($value) => $value !== null && $value !== '');

        $expense = $this->createExpense($payload, $user->slug);

        return $expense;

    }

    public function list(User $user, $search = '', $startDate = null, $endDate = null)
    {
        return $this->retrieveExpensesAI(15, $user->default_currency, $search, startDate: $startDate, endDate: $endDate, slug: $user->slug);
    }

    public function parseInvoiceWithClaude(UploadedFile $file): array
    {
        $mime = $file->getMimeType();
        $base64 = base64_encode(file_get_contents($file->getRealPath()));

        $source = str_starts_with($mime, 'image/')
            ? ['type' => 'base64', 'media_type' => $mime, 'data' => $base64]
            : ['type' => 'base64', 'media_type' => 'application/pdf', 'data' => $base64];

        $block = str_starts_with($mime, 'image/')
            ? ['type' => 'image', 'source' => $source]
            : ['type' => 'document', 'source' => $source];

        $prompt = <<<'PROMPT'
Extract the invoice/receipt details from the attached file.

Return JSON only in this exact shape (no markdown, no commentary):

{
  "expense_name": "short vendor or item description",
  "amount": number,
  "date": "YYYY-MM-DD",
  "currency": "ISO 4217 code (e.g. DKK, EUR, USD)",
  "reference_no": "invoice/receipt number if present, else empty string",
  "note": "1-2 line summary (vendor, what was bought), else empty string"
}

Rules:
- "amount" must be the total incl. VAT as a plain number (no currency symbol, no thousands separators, use "." as decimal).
- If a field is missing from the invoice, use an empty string (or 0 for amount).
- Do not invent data.
PROMPT;

        $response = Http::timeout(60)->withHeaders([
            'x-api-key' => config('services.claude.key'),
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model' => config('services.claude.model'),
            'max_tokens' => 1024,
            'temperature' => 0,
            'messages' => [[
                'role' => 'user',
                'content' => [
                    $block,
                    ['type' => 'text', 'text' => $prompt],
                ],
            ]],
        ]);

        if (! $response->successful()) {
            return [];
        }

        $text = $response->json('content.0.text') ?? '';
        $text = preg_replace('/^```json|```$/m', '', trim($text));

        $decoded = json_decode(trim($text), true);

        return is_array($decoded) ? $decoded : [];
    }

    public function save_attachment(Request $request, $slug, $expense, $user_id)
    {
        if ($request->hasFile('attachments')) {

            foreach ($request->file('attachments') as $file) {

                $path = $file->store("{$slug}/expenses/{$expense}", 'local');

                ExpenseAttachment::create([
                    'slug' => $slug,
                    'expense_id' => $expense,
                    'file_name' => basename($path),
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'file_extension' => $file->getClientOriginalExtension(),
                    'disk' => 'local',
                    'uploaded_by' => $user_id,
                ]);
            }
        }
    }

    public function fetchEconomicExpenses(User $user, $limit = 10): array
    {
        $cacheKey = "eco_expenses_list_{$user->id}_{$limit}";

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $entries = [];

        try {
            $service = EconomicService::fromUser($user->id);
            if (! $service) {
                return [];
            }

            $journals = $service->getJournals()->json('collection') ?? [];
            $expenseKeys = ['financeVouchers', 'supplierInvoices', 'supplierPayments'];

            // Pull a bit more than $limit so sorting by date still surfaces
            // the true most-recent entries across journals.
            $fetchCap = max($limit * 3, 30);
            $maxPagesPerJournal = 3; // hard ceiling, avoid unbounded pagination

            foreach ($journals as $journal) {
                if (count($entries) >= $fetchCap) {
                    break;
                }

                $journalNumber = $journal['journalNumber'];
                $journalName = $journal['name'] ?? "Journal {$journalNumber}";
                $skipPages = 0;

                do {
                    $response = $service->get("/journals/{$journalNumber}/vouchers", [
                        'skippages' => $skipPages,
                        'pagesize' => $limit,
                    ]);

                    if (! $response->successful()) {
                        break;
                    }

                    $data = $response->json();
                    $vouchers = $data['collection'] ?? [];
                    $skipPages++;

                    $hasMore = ! empty($data['pagination']['nextPage'])
                        && count($vouchers) === $limit
                        && $skipPages < $maxPagesPerJournal;

                    foreach ($vouchers as $voucher) {
                        foreach ($expenseKeys as $key) {
                            foreach ($voucher['entries'][$key] ?? [] as $entry) {
                                if (($entry['amount'] ?? 0) <= 0) {
                                    continue;
                                }
                                $entries[] = array_merge($entry, [
                                    '_journal' => $journalName,
                                ]);
                            }
                        }
                    }

                    if (count($entries) >= $fetchCap) {
                        break;
                    }
                } while ($hasMore);
            }

            // Sort by date desc, then trim to the requested limit
            usort($entries, fn ($a, $b) => strcmp((string) ($b['date'] ?? ''), (string) ($a['date'] ?? '')));
            $entries = array_slice($entries, 0, $limit);
        } catch (\Throwable) {
            // degrade
        }

        Cache::put($cacheKey, $entries, 300);

        return $entries;
    }

    public function parse(string $path, $id): int
    {
        $user = Auth::user();

        // AI parsing uses the instance's own Anthropic key (CLAUDE_KEY).
        if (blank(config('services.claude.key'))) {
            return 0;
        }

        $fileExpense = FileExpense::find($id);

        if (! $fileExpense) {
            return 1;
        }

        if ($fileExpense->parsing) {
            return 0;
        }

        $fileExpense->update(['parsing' => 1, 'notified' => 0]);
        ParseToExpense::dispatch(
            $path,
            $id,
            $user->id
        );

        return 1;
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
Extract ONLY expenses from the Invoice or Receipt text. add vat if present.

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
      \"currency\": \"\",
      \"vat\": number,
      \"quantity\": number,
        \"total_vat\": number,


    }
  ]
}

Invoice or Receipt text:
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
