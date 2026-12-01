<?php

namespace App\Helpers;

use App\Models\BankStatementExpense;
use App\Models\CurrencyRate;
use App\Models\ExpenseAttachment;
use App\Models\ExpenseCategorySetting;
use App\Services\EconomicService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

trait ExpenseDbHelper
{
    //
    use DbHelper;

    protected function getExpenseTaxes($perPage = 15, $noPage = false, $toArray = false)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        if ($toArray) {
            return $db->table($slug.'_tbltaxes')->pluck('id')->toArray();
        }

        if ($noPage) {
            return $db->table($slug.'_tbltaxes')->get();
        }

        return $db->table($slug.'_tbltaxes')->paginate($perPage);
    }

    protected function getExpenseTax(int $taxId)
    {
        if (! $taxId) {
            return null;
        }
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tbltaxes')->where('id', $taxId)->first();
    }

    private function getCurrencyExpense($currency)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        if ($currency == 0) {
            return $db->table('tblcurrencies')->first();
        }

        return $db->table('tblcurrencies')->where('id', $currency)->first();
    }

    protected function getAllExpenses()
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $expenses = $db->table($slug.'_tblexpenses as c')
            ->paginate(10);

        return $expenses;
    }

    protected function retrieveExpenses(int $perPage = 15, ?int $currency = null, $search = '', $orderBy = 'c.dateadded', $orderDirection = 'desc', ?string $startDate = null, ?string $endDate = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch expenses
        $paginator = $db->table($slug.'_tblexpenses as c')
            ->leftJoin($slug.'_tblexpenses_categories as co', 'co.id', '=', 'c.category')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin($slug.'_tblclients as cl', 'cl.userid', '=', 'c.clientid')
            ->leftJoin($slug.'_tblpayment_modes as pm', 'pm.id', '=', 'c.paymentmode')
            ->select([
                'c.*',
                'co.name as category_name',
                'co.description as category_description',
                'cu.name as currency_code',
                'cu.id as currency_id',
                'cu.symbol as currency_symbol',
                'cl.company as client_name',
                'pm.name as payment_mode',
            ])
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('c.note', 'like', "%$search%")
                        ->orWhere('c.expense_name', 'like', "%$search%")
                        ->orWhere('cl.company', 'like', "%$search%");
                }
            })
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('c.date', [$startDate, $endDate]))
            ->orderBy($orderBy, $orderDirection)
            ->paginate($perPage);

        // Load currency rates ONCE
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1.0;

        $categoryIds = $paginator->getCollection()
            ->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $categoryRates = $this->getExpenseCategoryVatRates($categoryIds);

        /**
         * Convert expense amounts AFTER fetch
         */
        $paginator->getCollection()->transform(function ($expense) use ($rates, $targetCurrency, $baseCurrency, $categoryRates) {
            $from = $expense->currency_code ?: $baseCurrency;
            $amount = (float) $expense->amount;
            $amountValue = $amount;

            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                // FROM → DKK → TARGET
                $amountValue = ($amount / $rates[$from]) * $rates[$targetCurrency];
            }

            // Override display currency
            $expense->currency_code = $targetCurrency;
            $expense->amount = number_format($amountValue, 2);

            $categoryRate = (float) ($categoryRates[$expense->category] ?? 0);
            $vatDeductible = $amountValue * ($categoryRate / 100);
            $expense->vat_deductible_rate = $categoryRate;
            $expense->vat_deductible_amount = number_format($vatDeductible, 2);

            return $expense;
        });

        return $paginator;
    }

    protected function retrieveExpensesAI(int $limit = 10, ?int $currency = null, $search = '', $orderBy = 'c.dateadded', $orderDirection = 'desc', ?string $startDate = null, ?string $endDate = null, $slug = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = $slug ?? Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch expenses
        $paginator = $db->table($slug.'_tblexpenses as c')
            ->leftJoin($slug.'_tblexpenses_categories as co', 'co.id', '=', 'c.category')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin($slug.'_tblclients as cl', 'cl.userid', '=', 'c.clientid')
            ->leftJoin($slug.'_tblpayment_modes as pm', 'pm.id', '=', 'c.paymentmode')
            ->select([
                'c.*',
                'co.name as category_name',
                'co.description as category_description',
                'cu.name as currency_code',
                'cu.id as currency_id',
                'cu.symbol as currency_symbol',
                'cl.company as client_name',
                'pm.name as payment_mode',
            ])
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('c.note', 'like', "%$search%")
                        ->orWhere('c.expense_name', 'like', "%$search%")
                        ->orWhere('cl.company', 'like', "%$search%");
                }
            })
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('c.date', [$startDate, $endDate]))
            ->orderBy($orderBy, $orderDirection)
            ->limit($limit)
            ->get();

        // Load currency rates ONCE
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1.0;

        $categoryIds = $paginator
            ->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $categoryRates = $this->getExpenseCategoryVatRates($categoryIds);

        /**
         * Convert expense amounts AFTER fetch
         */
        $paginator->transform(function ($expense) use ($rates, $targetCurrency, $baseCurrency, $categoryRates) {
            $from = $expense->currency_code ?: $baseCurrency;
            $amount = (float) $expense->amount;
            $amountValue = $amount;

            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                // FROM → DKK → TARGET
                $amountValue = ($amount / $rates[$from]) * $rates[$targetCurrency];
            }

            // Override display currency
            $expense->currency_code = $targetCurrency;
            $expense->amount = number_format($amountValue, 2);

            $categoryRate = (float) ($categoryRates[$expense->category] ?? 0);
            $vatDeductible = $amountValue * ($categoryRate / 100);
            $expense->vat_deductible_rate = $categoryRate;
            $expense->vat_deductible_amount = number_format($vatDeductible, 2);

            return $expense;
        });

        return $paginator->map(
            fn ($expense) => collect($expense)->only([
                'vat_deductible_rate',
                'vat_deductible_amount',
                'amount',
                'currency_code',
                'expense_name',
                'note',
                'date',
                'payment_mode',
                'client_name',
            ])->all()
        );
    }

    protected function retrieveExpensesRate(?int $currency, BankStatementExpense $bankStatementExpense)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch expenses
        $expenses = $db->table($slug.'_tblexpenses as c')
            ->leftJoin($slug.'_tblexpenses_categories as co', 'co.id', '=', 'c.category')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin($slug.'_tblclients as cl', 'cl.userid', '=', 'c.clientid')
            ->leftJoin($slug.'_tblpayment_modes as pm', 'pm.id', '=', 'c.paymentmode')
            ->select([
                'c.*',
                'co.name as category_name',
                'co.description as category_description',
                'cu.name as currency_code',
                'cu.id as currency_id',
                'cu.symbol as currency_symbol',
                'cl.company as client_name',
                'pm.name as payment_mode',
            ])
            ->where(function ($query) use ($bankStatementExpense) {
                $query->whereLike('co.name', $bankStatementExpense->counterparty)
                    ->orWhereLike('co.description', $bankStatementExpense->description)
                    ->orWhereLike('c.note', $bankStatementExpense->description)
                    ->orWhereLike('c.expense_name', $bankStatementExpense->counterparty);

            })

            ->limit(5)
            ->get();

        // Load currency rates ONCE
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1.0;

        $categoryIds = $expenses
            ->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $categoryRates = $this->getExpenseCategoryVatRates($categoryIds);

        $expenses->transform(function ($expense) use ($rates, $targetCurrency, $baseCurrency, $categoryRates, $bankStatementExpense) {
            $percentage = 0;

            // Name
            if (
                ! empty($expense->expense_name) &&
                strcasecmp(
                    trim($expense->expense_name),
                    trim($bankStatementExpense->counterparty)
                ) === 0
            ) {
                $percentage += 50;
            }

            // Amount
            if (
                (float) $expense->amount ==
                (float) $bankStatementExpense->amount
            ) {
                $percentage += 10;
            }

            // Date
            if (
                ! empty($expense->date) &&
                ! empty($bankStatementExpense->transaction_date) &&
                Carbon::parse($expense->date)->isSameDay(
                    Carbon::parse($bankStatementExpense->transaction_date)
                )
            ) {
                $percentage += 40;
            }

            $expense->percentage = min($percentage, 100);

            $from = $expense->currency_code ?: $baseCurrency;
            $amount = (float) $expense->amount;
            $amountValue = $amount;

            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                // FROM → DKK → TARGET
                $amountValue = ($amount / $rates[$from]) * $rates[$targetCurrency];
            }

            // Override display currency
            $expense->currency_code = $targetCurrency;
            $expense->amount = number_format($amountValue, 2);

            $categoryRate = (float) ($categoryRates[$expense->category] ?? 0);
            $vatDeductible = $amountValue * ($categoryRate / 100);
            $expense->vat_deductible_rate = $categoryRate;
            $expense->vat_deductible_amount = number_format($vatDeductible, 2);

            return $expense;
        });

        return $expenses;
    }

    protected function retrieveExpense(int $expense)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblexpenses as c')
            ->leftJoin($slug.'_tblexpenses_categories as co', 'co.id', '=', 'c.category')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin($slug.'_tblclients as cl', 'cl.userid', '=', 'c.clientid')

            ->select([
                'c.*',
                'co.name as category_name',
                'co.description as category_description',
                'cu.name as currency',
                'cu.id as currency_id',
                'cu.symbol as symbol',
                'cl.company as client_name',
            ])
            ->where('c.id', $expense)
            ->first();
    }

    protected function retrieveExpenseCategoriesCount()
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblexpenses_categories')->count('id');
    }

    protected function retrieveExpensesCategories($toArray = false, $perPage = 0)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        if ($toArray) {
            return $db
                ->table($slug.'_tblexpenses_categories')
                ->limit(100)
                ->pluck('id')
                ->toArray();
        }

        if ($perPage > 0) {
            $categories = $db->table($slug.'_tblexpenses_categories')->paginate($perPage);
            $categoryIds = $categories->getCollection()->pluck('id')->all();
            $categoryRates = $this->getExpenseCategoryVatRates($categoryIds);

            $categories->getCollection()->transform(function ($category) use ($categoryRates) {
                $category->vat_deductible_rate = (float) ($categoryRates[$category->id] ?? 0);

                return $category;
            });

            return $categories;
        }

        $categories = $db->table($slug.'_tblexpenses_categories')->limit(100)->get();
        $categoryIds = $categories->pluck('id')->all();
        $categoryRates = $this->getExpenseCategoryVatRates($categoryIds);

        return $categories->map(function ($category) use ($categoryRates) {
            $category->vat_deductible_rate = (float) ($categoryRates[$category->id] ?? 0);

            return $category;
        });
    }

    protected function createExpense(array $payload, ?string $temp_slug = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = $temp_slug ?? Session::get('tenant.slug');

        return $db->table($slug.'_tblexpenses')->insertGetId($payload);
    }

    protected function createExpenseCategory(array $payload)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblexpenses_categories')->insertGetId($payload);
    }

    protected function expenseCategoryNameExists(string $name): bool
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblexpenses_categories')
            ->where('name', $name)
            ->exists();
    }

    protected function updateExpense(int $expense, array $data)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $db->table($slug.'_tblexpenses')
            ->where('id', $expense)
            ->update($data);

        return $db->table($slug.'_tblexpenses')
            ->where('id', $expense)
            ->first();
    }

    protected function updateExpenseCategory(int $expense, $category)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $db->table($slug.'_tblexpenses')
            ->where('id', $expense)
            ->update(['category' => $category]);

        return $db->table($slug.'_tblexpenses')
            ->where('id', $expense)
            ->first();
    }

    protected function removeExpense(int $expense)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblexpenses')
            ->where('id', $expense)
            ->delete() > 0;

    }

    protected function removeExpensesOverride(int $project_id)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblexpenses')
            ->where('project_id', $project_id)
            ->delete() > 0;

    }

    protected function createPaymentMode(array $payload, $slug = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = $slug ?? Session::get('tenant.slug');
        $count = $db->table($slug.'_tblpayment_modes')->count();

        if ($count == 0) {
            $payload['selected_by_default'] = 1;
        }

        if ($payload['selected_by_default'] == 1) {
            $db->table($slug.'_tblpayment_modes')->update(['selected_by_default' => 0]);

            return $db->table($slug.'_tblpayment_modes')->insert($payload) > 0;
        }

        return $db->table($slug.'_tblpayment_modes')->insert($payload) > 0;
    }

    protected function createPaymentModeOverride(array $payload)
    {
        // this is for Bank Statement only
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $bank_statement = $db->table($slug.'_tblpayment_modes')->whereLike('name', 'Bank Statement')->first();

        if ($bank_statement) {
            return $bank_statement->id;
        }

        return $db->table($slug.'_tblpayment_modes')->insertGetId($payload);
    }

    protected function removeMode(int $mode)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $count = $db->table($slug.'_tblexpenses')
            ->where('paymentmode', $mode)
            ->count();

        if ($count > 0) {
            return 2;
        }

        $result = $db->table($slug.'_tblpayment_modes')->where('id', $mode)->delete() > 0;

        return $result;
    }

    /**
     * Sync expense categories from e-conomic as master.
     * Deletes all local categories with no expenses attached, then imports
     * every debit P&L account from e-conomic as a category with the account
     * number pre-mapped so expenses sync automatically.
     * Returns the count of categories created/updated.
     */
    protected function syncExpenseCategoriesFromEconomic(EconomicService $service): int
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        // 1. Build VAT rate lookup
        $vatRates = [];
        $vatResp = $service->getVatAccounts();
        if ($vatResp->successful()) {
            foreach ($vatResp->json('collection') ?? [] as $va) {
                if (isset($va['vatCode'], $va['ratePercentage'])) {
                    $vatRates[$va['vatCode']] = (float) $va['ratePercentage'];
                }
            }
        }

        // 2. Fetch e-conomic expense accounts (debit P&L)
        $accountResp = $service->getAccounts();
        if (! $accountResp->successful()) {
            return 0;
        }
        $expenseAccounts = array_filter(
            $accountResp->json('collection') ?? [],
            fn ($a) => ($a['accountType'] ?? '') === 'profitAndLoss' && ($a['debitCredit'] ?? '') === 'debit'
        );

        // Build set of e-conomic account numbers
        $ecoAccountNumbers = array_map(fn ($a) => (int) $a['accountNumber'], array_values($expenseAccounts));

        // 3. Delete local categories that have no expenses and no e-conomic mapping
        //    (or whose mapping is not in the current e-conomic list)
        $allLocal = $db->table($slug.'_tblexpenses_categories')->get();
        foreach ($allLocal as $cat) {
            $hasExpenses = $db->table($slug.'_tblexpenses')->where('category', $cat->id)->exists();
            if ($hasExpenses) {
                continue;
            }
            $mappedAccount = $this->getExpenseCategoryEconomicAccount($cat->id);
            // Delete if unmapped (local-only) or if mapped to an account no longer in e-conomic
            if ($mappedAccount === null || ! in_array($mappedAccount, $ecoAccountNumbers)) {
                $this->deleteExpenseCategoryVatRate($cat->id);
                $db->table($slug.'_tblexpenses_categories')->where('id', $cat->id)->delete();
            }
        }

        // 4. Create or update from e-conomic
        $synced = 0;
        foreach ($expenseAccounts as $account) {
            $accountNumber = (int) ($account['accountNumber'] ?? 0);
            $name = $account['name'] ?? null;
            if (! $name || ! $accountNumber) {
                continue;
            }
            $vatCode = $account['vatAccount']['vatCode'] ?? null;
            $vatRate = $vatCode ? ($vatRates[$vatCode] ?? 0.0) : 0.0;

            // Find existing category by account number mapping
            $existing = ExpenseCategorySetting::where('tenant_slug', $slug)
                ->where('economic_account_number', $accountNumber)
                ->first();

            if ($existing) {
                // Update name in Perfex table
                $db->table($slug.'_tblexpenses_categories')
                    ->where('id', $existing->category_id)
                    ->update(['name' => $name]);
                if ($vatRate > 0) {
                    $this->upsertExpenseCategoryVatRate($existing->category_id, $vatRate);
                }
            } else {
                // Create new
                $id = $db->table($slug.'_tblexpenses_categories')->insertGetId([
                    'name' => $name,
                    'description' => 'Account #'.$accountNumber,
                ]);
                if ($id) {
                    $this->upsertExpenseCategoryEconomicAccount($id, $accountNumber);
                    if ($vatRate > 0) {
                        $this->upsertExpenseCategoryVatRate($id, $vatRate);
                    }
                }
            }
            $synced++;
        }

        return $synced;
    }

    protected function removeCategory(int $category)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $count = $db->table($slug.'_tblexpenses')
            ->where('category', $category)
            ->count();

        if ($count > 0) {
            return 2;
        }

        $result = $db->table($slug.'_tblexpenses_categories')->where('id', $category)->delete() > 0;

        return $result;
    }

    protected function updateCategory(int $category, array $payload)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblexpenses_categories')
            ->where('id', $category)
            ->update($payload) > 0;

    }

    protected function updatePaymentMode(int $mode, array $payload)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        if ($payload['selected_by_default'] == 1) {
            $db->table($slug.'_tblpayment_modes')->update(['selected_by_default' => 0]);

            return $db->table($slug.'_tblpayment_modes')->where('id', $mode)->update($payload) > 0;
        }

        return $db->table($slug.'_tblpayment_modes')->where('id', $mode)->update($payload) > 0;
    }

    protected function getExpenseCategory(int $category)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $categoryData = $db->table($slug.'_tblexpenses_categories')
            ->where('id', $category)
            ->first();

        if (! $categoryData) {
            return null;
        }

        $categoryData->vat_deductible_rate = $this->getExpenseCategoryVatRate($category);
        $categoryData->economic_account_number = $this->getExpenseCategoryEconomicAccount($category);

        return $categoryData;
    }

    protected function upsertExpenseCategoryVatRate(int $categoryId, ?float $rate): void
    {
        $slug = Session::get('tenant.slug');
        if (! $slug) {
            return;
        }

        ExpenseCategorySetting::updateOrCreate(
            ['tenant_slug' => $slug, 'category_id' => $categoryId],
            ['vat_deductible_rate' => $rate ?? 0]
        );
    }

    protected function deleteExpenseCategoryVatRate(int $categoryId): void
    {
        $slug = Session::get('tenant.slug');
        if (! $slug) {
            return;
        }

        ExpenseCategorySetting::where('tenant_slug', $slug)
            ->where('category_id', $categoryId)
            ->delete();
    }

    protected function getExpenseCategoryByName(string $name)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblexpenses_categories')->where('name', $name)->first();
    }

    protected function upsertExpenseCategoryEconomicAccount(int $categoryId, ?int $accountNumber): void
    {
        $slug = Session::get('tenant.slug');
        if (! $slug) {
            return;
        }

        ExpenseCategorySetting::updateOrCreate(
            ['tenant_slug' => $slug, 'category_id' => $categoryId],
            ['economic_account_number' => $accountNumber]
        );
    }

    protected function getExpenseCategoryEconomicAccount(int $categoryId): ?int
    {
        $slug = Session::get('tenant.slug');
        if (! $slug) {
            return null;
        }

        $val = ExpenseCategorySetting::where('tenant_slug', $slug)
            ->where('category_id', $categoryId)
            ->value('economic_account_number');

        return $val !== null ? (int) $val : null;
    }

    protected function getExpenseCategoryVatRate(int $categoryId): float
    {
        $slug = Session::get('tenant.slug');
        if (! $slug) {
            return 0;
        }

        return (float) (ExpenseCategorySetting::where('tenant_slug', $slug)
            ->where('category_id', $categoryId)
            ->value('vat_deductible_rate') ?? 0);
    }

    protected function getExpenseCategoryVatRates(array $categoryIds): array
    {
        $slug = Session::get('tenant.slug');
        if (! $slug || $categoryIds === []) {
            return [];
        }

        return ExpenseCategorySetting::where('tenant_slug', $slug)
            ->whereIn('category_id', $categoryIds)
            ->pluck('vat_deductible_rate', 'category_id')
            ->map(fn ($rate) => (float) $rate)
            ->toArray();
    }

    protected function getTotalVatReclaimable(int $currency, ?string $startDate = null, ?string $endDate = null): string
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        $expenses = $db->table($slug.'_tblexpenses as e')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'e.currency')
            ->select([
                'e.amount',
                'e.category',
                'cu.name as currency_code',
            ])
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('e.date', [$startDate, $endDate]))
            ->get();

        if ($expenses->isEmpty()) {
            return number_format(0, 2);
        }

        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $categoryIds = $expenses->pluck('category')->filter()->unique()->values()->all();
        $categoryRates = $this->getExpenseCategoryVatRates($categoryIds);

        $total = 0.0;

        foreach ($expenses as $expense) {
            $from = $expense->currency_code ?? $baseCurrency;
            $amount = (float) $expense->amount;

            if ($amount <= 0) {
                continue;
            }

            $amountValue = $amount;
            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                $amountValue = ($amount / $rates[$from]) * $rates[$targetCurrency];
            }

            $categoryRate = (float) ($categoryRates[$expense->category] ?? 0);
            $total += $amountValue * ($categoryRate / 100);
        }

        return number_format($total, 2);
    }

    protected function getTotalVatPaidForPeriod(int $year, int $quarter, int $currency,
        $startDateSelect = null, $endDateSelect = null): float
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;
        $startMonth = ($quarter - 1) * 3 + 1;
        $startDate = $startDateSelect ?? Carbon::create($year, $startMonth, 1)->startOfDay()->toDateString();
        $endDate = $endDateSelect ?? Carbon::create($year, $startMonth, 1)->addMonths(3)->subDay()->endOfDay()->toDateString();

        $expenses = $db->table($slug.'_tblexpenses as e')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'e.currency')
            ->select([
                'e.amount',
                'e.category',
                'cu.name as currency_code',
                'e.date',
            ])
            ->whereBetween('e.date', [$startDate, $endDate])
            ->get();

        if ($expenses->isEmpty()) {
            return 0.0;
        }

        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $categoryIds = $expenses->pluck('category')->filter()->unique()->values()->all();
        $categoryRates = $this->getExpenseCategoryVatRates($categoryIds);

        $total = 0.0;

        foreach ($expenses as $expense) {
            $from = $expense->currency_code ?? $baseCurrency;
            $amount = (float) $expense->amount;

            if ($amount <= 0) {
                continue;
            }

            $amountValue = $amount;
            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                $amountValue = ($amount / $rates[$from]) * $rates[$targetCurrency];
            }

            $categoryRate = (float) ($categoryRates[$expense->category] ?? 0);
            $total += $amountValue * ($categoryRate / 100);
        }

        return $total;
    }

    protected function getTotalVatPaidForPeriodBreakdown(int $year, int $quarter, int $currency,
        $startDateSelect = null, $endDateSelect = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;
        $startMonth = ($quarter - 1) * 3 + 1;
        $startDate = $startDateSelect ?? Carbon::create($year, $startMonth, 1)->startOfDay()->toDateString();
        $endDate = $endDateSelect ?? Carbon::create($year, $startMonth, 1)->addMonths(3)->subDay()->endOfDay()->toDateString();

        $expenses = $db->table($slug.'_tblexpenses as e')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'e.currency')
            ->select([
                'e.amount',
                'e.category',
                'cu.name as currency_code',
                'e.date',
                'e.expense_name',
                'e.id',
            ])
            ->whereBetween('e.date', [$startDate, $endDate])
            ->get();

        if ($expenses->isEmpty()) {
            return 0.0;
        }

        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $categoryIds = $expenses->pluck('category')->filter()->unique()->values()->all();
        $categoryRates = $this->getExpenseCategoryVatRates($categoryIds);

        $total = 0.0;

        foreach ($expenses as $expense) {
            $from = $expense->currency_code ?? $baseCurrency;
            $amount = (float) $expense->amount;

            if ($amount <= 0) {
                continue;
            }

            $amountValue = $amount;
            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                $amountValue = ($amount / $rates[$from]) * $rates[$targetCurrency];
            }

            $categoryRate = (float) ($categoryRates[$expense->category] ?? 0);
            $expense->amount = $amountValue * ($categoryRate / 100);
            $expense->is_expense = true;
            $expense->currency_code = $targetCurrency ?? $expense->currency_code;
        }

        return $expenses;
    }

    protected function getExpenseAttachments(int $expenseId)
    {
        $slug = Session::get('tenant.slug');

        return ExpenseAttachment::where('expense_id', $expenseId)->limit(50)->get();
    }
}
