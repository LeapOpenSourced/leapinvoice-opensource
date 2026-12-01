<?php

namespace App\Http\Controllers;

use App\Contracts\ExpenseContract;
use App\Exports\ExpensesExport;
use App\Helpers\CustomerDbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Models\ExpenseAttachment;
use App\Services\EconomicService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    use CustomerDbHelper;
    use ExpenseDbHelper;

    public ExpenseContract $expenseService;

    public function __construct(ExpenseContract $expenseContract)
    {
        $this->expenseService = $expenseContract;
    }

    public function create($locale)
    {
        if ($this->retrieveExpenseCategoriesCount() == 0) {
            // categories are required
            return redirect()->route('expenses.category.create', ['locale' => app()->getLocale()])->with('error', __('http_messages.expense_atleast_one'));
        }

        $customers = $this->retrieveCustomersFromPerfex(100);
        $currencies = $this->retrieveCurrencies();
        $categories = $this->retrieveExpensesCategories();
        $taxes = $this->getExpenseTaxes(0, true);
        $payment_modes = $this->getPaymentModes();

        $economicJournals = [];
        $user = Auth::user();
        if ($user->hasEconomic()) {
            try {
                $service = EconomicService::fromUser($user);
                $jr = $service->getJournals();
                if ($jr->successful()) {
                    $economicJournals = $jr->json('collection') ?? [];
                }
            } catch (\Throwable) {
            }
        }

        return view('expenses.create', [
            'taxes' => $taxes,
            'customers' => $customers,
            'currencies' => $currencies,
            'categories' => $categories,
            'payment_modes' => $payment_modes,
            'economicJournals' => $economicJournals,
        ]);
    }

    public function store(Request $request, $locale)
    {
        $currencies = $this->retrieveCurrencies(true);
        $recurringOptions = array_map('strval', range(1, 12));
        $recurringOptions[] = 'custom';
        $slug = Session::get('tenant.slug');

        $categoryOptions = $this->retrieveExpensesCategories(true);
        $validated = $request->validate([
            'expense_name' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
            'category' => ['required', 'integer', Rule::in($categoryOptions)],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'customer_id' => ['nullable', 'integer'],
            'currency' => ['required', 'integer', Rule::in($currencies)],
            'tax' => ['nullable', 'integer', 'min:1'],
            'tax2' => ['nullable', 'integer', 'min:1'],
            'billable' => ['nullable', 'boolean'],
            'paymentmode' => ['nullable', 'string', 'max:255'],
            'reference_no' => ['nullable', 'string', 'max:255'],
            'recurring' => ['nullable', Rule::in($recurringOptions)],
            'repeat_every_custom' => ['required_if:recurring,custom', 'nullable', 'integer', 'min:1'],
            'repeat_type_custom' => ['required_if:recurring,custom', 'nullable', Rule::in(['day', 'week', 'month', 'year'])],
            'economic_journal_number' => ['nullable', 'integer', 'min:1'],

            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],

        ], [
            'attachments.*.max' => __('http_messages.attachment_not_exceed'),
            'attachments.*.mimes' => __('http_messages.attachment_only_images'),

        ]);

        $expense = $this->expenseService->create($validated, Auth::user(), $request->hasFile('attachments'), false);

        $this->expenseService->save_attachment($request, $slug, $expense, Auth::user()->id);

        $this->syncExpenseToEconomic($validated, $expense);

        return redirect()
            ->route('expenses.index', ['locale' => app()->getLocale()])
            ->with('status', __('http_messages.expense_added'));
    }

    private function syncExpenseToEconomic(array $validated, int $expenseId): void
    {
        $user = Auth::user();

        if (! $user->hasEconomic()) {
            \Log::info('eco-expense: skipped — no economic tokens', ['expense_id' => $expenseId]);

            return;
        }

        // Journal from per-expense form; contra account from saved profile setting
        $journalNumber = isset($validated['economic_journal_number']) && $validated['economic_journal_number']
            ? (int) $validated['economic_journal_number']
            : null;
        $contraAccount = $user->economic_expense_contra_account ? (int) $user->economic_expense_contra_account : null;

        if (! $journalNumber || ! $contraAccount) {
            \Log::info('eco-expense: skipped — journal not selected or contra account not set in settings', [
                'journal' => $journalNumber,
                'contra' => $contraAccount,
                'expense_id' => $expenseId,
            ]);

            return;
        }

        $categoryId = (int) ($validated['category'] ?? 0);
        $expenseAccount = $this->getExpenseCategoryEconomicAccount($categoryId);

        if (! $expenseAccount) {
            \Log::info('eco-expense: skipped — category has no economic account mapped', [
                'category_id' => $categoryId,
                'expense_id' => $expenseId,
            ]);

            return;
        }

        try {
            $service = EconomicService::fromUser($user);

            $year = $service->getCurrentAccountingYear();
            if (! $year) {
                \Log::warning('eco-expense: no open accounting year found');

                return;
            }

            // Resolve ISO currency code from Perfex integer currency ID
            $db = $this->connectToPerfexDatabase();
            $currencyRow = $db->table('tblcurrencies')->where('id', $validated['currency'])->first();
            $currencyCode = $currencyRow?->name ?? 'DKK';

            $text = trim(($validated['expense_name'] ?? '').' '.($validated['note'] ?? ''));
            if ($text === '') {
                $text = 'Expense #'.$expenseId;
            }

            $response = $service->createJournalVoucher($journalNumber, [
                'accountingYear' => ['year' => $year['year']],
                'journal' => ['journalNumber' => $journalNumber],
                'entries' => [
                    'financeVouchers' => [[
                        'date' => $validated['date'],
                        'text' => mb_substr($text, 0, 250),
                        'amount' => (float) $validated['amount'],
                        'currency' => ['code' => $currencyCode],
                        'account' => ['accountNumber' => $expenseAccount],
                        'contraAccount' => ['accountNumber' => $contraAccount],
                    ]],
                ],
            ]);

            if (! $response->successful()) {
                \Log::error('eco-expense: API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'expense_id' => $expenseId,
                ]);
            } else {
                \Log::info('eco-expense: voucher created', ['expense_id' => $expenseId]);
            }
        } catch (\Throwable $e) {
            \Log::error('eco-expense: exception', ['message' => $e->getMessage(), 'expense_id' => $expenseId]);
        }
    }

    public function scan(Request $request, $locale)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'file.max' => __('http_messages.attachment_not_exceed'),
            'file.mimes' => __('http_messages.attachment_only_images'),
        ]);

        $user = Auth::user();
        if ($user->scan_limit <= 0) {
            return response()->json([
                'error' => 'Scan limit reached. Please wait until '.$user->parsing_limit_refresh->format('F j, Y \a\t g:i A'),
            ], 405);
        }

        if(!$user->is_pro) {
            return response()->json([
                'error' => 'Scan feature is only available for Pro users. Please upgrade to Pro to use this feature.',
            ], 403);
        }

        $parsed = $this->expenseService->parseInvoiceWithClaude($request->file('file'));

        if (empty($parsed)) {
            return response()->json(['error' => 'Could not read invoice.'], 422);
        }

        // Map currency code -> Perfex currency ID
        $currencyId = null;
        if (! empty($parsed['currency'])) {
            $db = $this->connectToPerfexDatabase();
            $row = $db->table('tblcurrencies')
                ->whereRaw('LOWER(name) = ?', [strtolower(trim($parsed['currency']))])
                ->first();
            $currencyId = $row->id ?? null;
        }

        $user->scan_limit = max(0, $user->scan_limit - 1);
        $user->save();

        return response()->json([
            'expense_name' => (string) ($parsed['expense_name'] ?? ''),
            'amount' => is_numeric($parsed['amount'] ?? null) ? (float) $parsed['amount'] : null,
            'date' => (string) ($parsed['date'] ?? ''),
            'currency_code' => (string) ($parsed['currency'] ?? ''),
            'currency_id' => $currencyId,
            'reference_no' => (string) ($parsed['reference_no'] ?? ''),
            'note' => (string) ($parsed['note'] ?? ''),
            'new_scan_limit' => $user->scan_limit,
        ]);
    }

    public function create_category(Request $request, $locale)
    {
        return view('expenses.create-category');
    }

    public function store_category(Request $request, $locale)
    {

        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'vat_deductible_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $payload = [
            'name' => $validated['category_name'],
            'description' => $validated['description'],
        ];

        $categoryId = $this->createExpenseCategory($payload);
        if ($categoryId) {
            $this->upsertExpenseCategoryVatRate((int) $categoryId, (float) ($validated['vat_deductible_rate'] ?? 0));
        }

        return redirect()->route('expenses.create', ['locale' => app()->getLocale()]);

    }

    public function index(Request $request, $locale)
    {
        $expenses = $this->retrieveExpenses(20);

        return view('expenses.index', [
            'expenses' => $expenses,

        ]);
    }

    public function edit(Request $request, $locale, int $expense)
    {
        if (Auth::user()->hasEconomic()) {
            return redirect()
                ->route('expenses.index', ['locale' => app()->getLocale()])
                ->with('error', 'E-conomic expenses are read-only in Leap. Edit them directly in e-conomic.');
        }

        if ($this->retrieveExpenseCategoriesCount() == 0) {
            // categories are required
            return redirect()->route('expenses.category.create', ['locale' => app()->getLocale()])
                ->with('error', __('http_messages.expense_atleast_one'));
        }
        $taxes = $this->getExpenseTaxes(0, true);

        $customers = $this->retrieveCustomersFromPerfex(100);
        $currencies = $this->retrieveCurrencies();
        $categories = $this->retrieveExpensesCategories();
        $attachments = $this->getExpenseAttachments($expense);
        $expense = $this->retrieveExpense($expense);
        $payment_modes = $this->getPaymentModes();

        return view('expenses.edit', [
            'taxes' => $taxes,
            'customers' => $customers,
            'currencies' => $currencies,
            'categories' => $categories,
            'expense' => $expense,
            'attachments' => $attachments,
            'payment_modes' => $payment_modes,
        ]);
    }

    public function update(Request $request, $locale, int $expense)
    {
        $currencies = $this->retrieveCurrencies(true);
        $recurringOptions = array_map('strval', range(1, 12));
        $recurringOptions[] = 'custom';
        $slug = Session::get('tenant.slug');
        $categoryOptions = $this->retrieveExpensesCategories(true);
        $taxes = $this->getExpenseTaxes(0, true, true);

        $validated = $request->validate([
            'expense_name' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
            'category' => ['required', 'integer', Rule::in($categoryOptions)],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'customer_id' => ['nullable', 'integer'],
            'currency' => ['required', 'integer', Rule::in($currencies)],
            'tax' => ['nullable', 'integer', Rule::in($taxes)],
            'tax2' => ['nullable', 'integer', 'min:1'],
            'billable' => ['nullable', 'boolean'],
            'paymentmode' => ['nullable', 'string', 'max:255'],
            'reference_no' => ['nullable', 'string', 'max:255'],
            'recurring' => ['nullable', Rule::in($recurringOptions)],
            'repeat_every_custom' => ['required_if:recurring,custom', 'nullable', 'integer', 'min:1'],
            'repeat_type_custom' => ['required_if:recurring,custom', 'nullable', Rule::in(['day', 'week', 'month', 'year'])],

            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],

        ], [
            'attachments.*.max' => __('http_messages.attachment_not_exceed'),
            'attachments.*.mimes' => __('http_messages.attachment_only_images'),

        ]);

        // use addedfrom column to check if the expense has attachments
        $addedfrom = $request->hasFile('attachments') ? 2 : 1;

        $payload = array_filter([
            'expense_name' => $validated['expense_name'] ?? null,
            'note' => $validated['note'] ?? null,
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'date' => $validated['date'],
            'clientid' => $validated['customer_id'] ?? 0,
            'currency' => $validated['currency'],
            'tax' => $validated['tax'] ?? 0,
            'tax2' => $validated['tax2'] ?? 0,
            'addedfrom' => $addedfrom,
            'billable' => $validated['billable'] ?? false,
            'create_invoice_billable' => 0,
            'dateadded' => now(),
            'paymentmode' => $validated['paymentmode'] ?? null,
            'reference_no' => $validated['reference_no'] ?? null,
            'recurring' => $validated['recurring'] ?? null,
            'repeat_every_custom' => $validated['repeat_every_custom'] ?? null,
            'repeat_type_custom' => $validated['repeat_type_custom'] ?? null,
        ], static fn ($value) => $value !== null && $value !== '');

        $this->updateExpense($expense, $payload);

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
                    'uploaded_by' => Auth::user()->id,
                ]);
            }
        }

        if ($request->delete_attachments) {

            ExpenseAttachment::whereIn('id', $request->delete_attachments)
                ->get()
                ->each(function ($file) {

                    Storage::disk($file->disk)->delete($file->file_path);
                    $file->delete();
                });
        }

        return redirect()
            ->route('expenses.index', ['locale' => app()->getLocale()])
            ->with('status', __('http_messages.expense_model_updated'));
    }

    private function crmConfig(): array
    {
        $baseUrl = trim((string) config('services.perfex_crm.base_url'));
        $token = trim((string) config('services.perfex_crm.token'));

        return [
            'base_url' => rtrim($baseUrl, '/'),
            'token' => $token,
            'missing' => $baseUrl === '' || $token === '',
        ];
    }

    public function destroy(Request $request, $locale, int $expense)
    {
        $status = $this->removeExpense($expense);

        if ($status) {
            return redirect()
                ->route('expenses.index', ['locale' => app()->getLocale()])
                ->with('status', value: __('http_messages.expense_model_deleted'));
        }

        return redirect()
            ->route('expenses.index', ['locale' => app()->getLocale()])
            ->with('error', __('http_messages.expense_error'));
    }

    public function downloadEconomicPdf($locale, int $journal, string $year, int $voucher)
    {
        $user = Auth::user();
        if (! $user->hasEconomic()) {
            abort(403);
        }

        $service = EconomicService::fromUser($user);

        // First check attachment metadata to see if a file actually exists
        $metaPath = "journals/{$journal}/vouchers/{$year}-{$voucher}/attachment";
        $metaResponse = $service->get($metaPath);

        if (! $metaResponse->successful()) {
            return redirect()
                ->route('expenses.index', ['locale' => app()->getLocale()])
                ->with('error', 'No attachment exists for this expense in e-conomic.');
        }

        $meta = $metaResponse->json();

        if (empty($meta['pages']) || empty($meta['file'])) {
            return redirect()
                ->route('expenses.index', ['locale' => app()->getLocale()])
                ->with('error', 'This expense has no attachment in e-conomic.');
        }

        // Fetch the actual binary file
        $fileResponse = $service->get("{$metaPath}/file");

        if (! $fileResponse->successful()) {
            return redirect()
                ->route('expenses.index', ['locale' => app()->getLocale()])
                ->with('error', 'Could not download attachment from e-conomic.');
        }

        $contentType = $fileResponse->header('Content-Type') ?: 'application/pdf';
        $extension = str_contains($contentType, 'pdf') ? 'pdf'
                     : (str_contains($contentType, 'png') ? 'png'
                     : (str_contains($contentType, 'jpeg') || str_contains($contentType, 'jpg') ? 'jpg' : 'bin'));

        return response($fileResponse->body(), 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => "inline; filename=\"expense-{$year}-{$voucher}.{$extension}\"",
        ]);
    }

    public function export(Request $request, $locale)
    {
        $locale = app()->getLocale();
        $mil = time();

        return (new ExpensesExport)->download("expenses_{$locale}_{$mil}.xlsx");
    }
}
