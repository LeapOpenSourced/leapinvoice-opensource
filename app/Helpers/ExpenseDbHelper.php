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
use App\Support\TenantQuery;

trait ExpenseDbHelper
{
    //
    use DbHelper;

    protected function getExpenseTaxes($perPage = 15, $noPage = false, $toArray = false)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($toArray) {
            return TenantQuery::table('taxes', $slug)->pluck('id')->toArray();
        }

        if ($noPage) {
            return TenantQuery::table('taxes', $slug)->get();
        }

        return TenantQuery::table('taxes', $slug)->paginate($perPage);
    }

    protected function getExpenseTax(int $taxId)
    {
        if (! $taxId) {
            return null;
        }
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('taxes', $slug)->where('id', $taxId)->first();
    }

    private function getCurrencyExpense($currency)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($currency == 0) {
            return $db->table('currencies')->first();
        }

        return $db->table('currencies')->where('id', $currency)->first();
    }

    protected function getAllExpenses()
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        $expenses = TenantQuery::table('expenses', $slug, 'c')
            ->paginate(10);

        return $expenses;
    }

    protected function retrieveExpenses(int $perPage = 15, ?int $currency = null, $search = '', $orderBy = 'c.dateadded', $orderDirection = 'desc', ?string $startDate = null, ?string $endDate = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch expenses
        $paginator = TenantQuery::table('expenses', $slug, 'c')
            ->leftJoin('expense_categories as co', fn ($j) => $j->on('co.id', '=', 'c.category')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin('clients as cl', fn ($j) => $j->on('cl.userid', '=', 'c.clientid')->where('cl.tenant_slug', '=', $slug))
            ->leftJoin('payment_modes as pm', fn ($j) => $j->on('pm.id', '=', 'c.paymentmode')->where('pm.tenant_slug', '=', $slug))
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
                    $query->whereLike('c.note', "%$search%")
                        ->orWhereLike('c.expense_name', "%$search%")
                        ->orWhereLike('cl.company', "%$search%");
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
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch expenses
        $paginator = TenantQuery::table('expenses', $slug, 'c')
            ->leftJoin('expense_categories as co', fn ($j) => $j->on('co.id', '=', 'c.category')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin('clients as cl', fn ($j) => $j->on('cl.userid', '=', 'c.clientid')->where('cl.tenant_slug', '=', $slug))
            ->leftJoin('payment_modes as pm', fn ($j) => $j->on('pm.id', '=', 'c.paymentmode')->where('pm.tenant_slug', '=', $slug))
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
                    $query->whereLike('c.note', "%$search%")
                        ->orWhereLike('c.expense_name', "%$search%")
                        ->orWhereLike('cl.company', "%$search%");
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
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch expenses
        $expenses = TenantQuery::table('expenses', $slug, 'c')
            ->leftJoin('expense_categories as co', fn ($j) => $j->on('co.id', '=', 'c.category')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin('clients as cl', fn ($j) => $j->on('cl.userid', '=', 'c.clientid')->where('cl.tenant_slug', '=', $slug))
            ->leftJoin('payment_modes as pm', fn ($j) => $j->on('pm.id', '=', 'c.paymentmode')->where('pm.tenant_slug', '=', $slug))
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
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('expenses', $slug, 'c')
            ->leftJoin('expense_categories as co', fn ($j) => $j->on('co.id', '=', 'c.category')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin('clients as cl', fn ($j) => $j->on('cl.userid', '=', 'c.clientid')->where('cl.tenant_slug', '=', $slug))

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
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('expense_categories', $slug)->count('id');
    }

    protected function retrieveExpensesCategories($toArray = false, $perPage = 0)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($toArray) {
            return TenantQuery::table('expense_categories', $slug)
                ->limit(100)
                ->pluck('id')
                ->toArray();
        }

        if ($perPage > 0) {
            $categories = TenantQuery::table('expense_categories', $slug)->paginate($perPage);
            $categoryIds = $categories->getCollection()->pluck('id')->all();
            $categoryRates = $this->getExpenseCategoryVatRates($categoryIds);

            $categories->getCollection()->transform(function ($category) use ($categoryRates) {
                $category->vat_deductible_rate = (float) ($categoryRates[$category->id] ?? 0);

                return $category;
            });

            return $categories;
        }

        $categories = TenantQuery::table('expense_categories', $slug)->limit(100)->get();
        $categoryIds = $categories->pluck('id')->all();
        $categoryRates = $this->getExpenseCategoryVatRates($categoryIds);

        return $categories->map(function ($category) use ($categoryRates) {
            $category->vat_deductible_rate = (float) ($categoryRates[$category->id] ?? 0);

            return $category;
        });
    }

    protected function createExpense(array $payload, ?string $temp_slug = null)
    {
        $db = $this->tenantDb();
        $slug = $temp_slug ?? Session::get('tenant.slug');

        return TenantQuery::table('expenses', $slug)->insertGetId($payload);
    }

    protected function createExpenseCategory(array $payload)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('expense_categories', $slug)->insertGetId($payload);
    }

    protected function expenseCategoryNameExists(string $name): bool
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('expense_categories', $slug)
            ->where('name', $name)
            ->exists();
    }

    protected function updateExpense(int $expense, array $data)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        TenantQuery::table('expenses', $slug)
            ->where('id', $expense)
            ->update($data);

        return TenantQuery::table('expenses', $slug)
            ->where('id', $expense)
            ->first();
    }

    protected function updateExpenseCategory(int $expense, $category)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        TenantQuery::table('expenses', $slug)
            ->where('id', $expense)
            ->update(['category' => $category]);

        return TenantQuery::table('expenses', $slug)
            ->where('id', $expense)
            ->first();
    }

    protected function removeExpense(int $expense)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('expenses', $slug)
            ->where('id', $expense)
            ->delete() > 0;

    }

    protected function removeExpensesOverride(int $project_id)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('expenses', $slug)
            ->where('project_id', $project_id)
            ->delete() > 0;

    }

    protected function createPaymentMode(array $payload, $slug = null)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');
        $count = TenantQuery::table('payment_modes', $slug)->count();

        if ($count == 0) {
            $payload['selected_by_default'] = 1;
        }

        if ($payload['selected_by_default'] == 1) {
            TenantQuery::table('payment_modes', $slug)->update(['selected_by_default' => 0]);

            return TenantQuery::table('payment_modes', $slug)->insert($payload) > 0;
        }

        return TenantQuery::table('payment_modes', $slug)->insert($payload) > 0;
    }

    protected function createPaymentModeOverride(array $payload)
    {
        // this is for Bank Statement only
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        $bank_statement = TenantQuery::table('payment_modes', $slug)->whereLike('name', 'Bank Statement')->first();

        if ($bank_statement) {
            return $bank_statement->id;
        }

        return TenantQuery::table('payment_modes', $slug)->insertGetId($payload);
    }

    protected function removeMode(int $mode)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        $count = TenantQuery::table('expenses', $slug)
            ->where('paymentmode', $mode)
            ->count();

        if ($count > 0) {
            return 2;
        }

        $result = TenantQuery::table('payment_modes', $slug)->where('id', $mode)->delete() > 0;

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
        $db = $this->tenantDb();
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
        $allLocal = TenantQuery::table('expense_categories', $slug)->get();
        foreach ($allLocal as $cat) {
            $hasExpenses = TenantQuery::table('expenses', $slug)->where('category', $cat->id)->exists();
            if ($hasExpenses) {
                continue;
            }
            $mappedAccount = $this->getExpenseCategoryEconomicAccount($cat->id);
            // Delete if unmapped (local-only) or if mapped to an account no longer in e-conomic
            if ($mappedAccount === null || ! in_array($mappedAccount, $ecoAccountNumbers)) {
                $this->deleteExpenseCategoryVatRate($cat->id);
                TenantQuery::table('expense_categories', $slug)->where('id', $cat->id)->delete();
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
                TenantQuery::table('expense_categories', $slug)
                    ->where('id', $existing->category_id)
                    ->update(['name' => $name]);
                if ($vatRate > 0) {
                    $this->upsertExpenseCategoryVatRate($existing->category_id, $vatRate);
                }
            } else {
                // Create new
                $id = TenantQuery::table('expense_categories', $slug)->insertGetId([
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
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        $count = TenantQuery::table('expenses', $slug)
            ->where('category', $category)
            ->count();

        if ($count > 0) {
            return 2;
        }

        $result = TenantQuery::table('expense_categories', $slug)->where('id', $category)->delete() > 0;

        return $result;
    }

    protected function updateCategory(int $category, array $payload)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('expense_categories', $slug)
            ->where('id', $category)
            ->update($payload) > 0;

    }

    protected function updatePaymentMode(int $mode, array $payload)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($payload['selected_by_default'] == 1) {
            TenantQuery::table('payment_modes', $slug)->update(['selected_by_default' => 0]);

            return TenantQuery::table('payment_modes', $slug)->where('id', $mode)->update($payload) > 0;
        }

        return TenantQuery::table('payment_modes', $slug)->where('id', $mode)->update($payload) > 0;
    }

    protected function getExpenseCategory(int $category)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        $categoryData = TenantQuery::table('expense_categories', $slug)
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
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('expense_categories', $slug)->where('name', $name)->first();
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
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        $expenses = TenantQuery::table('expenses', $slug, 'e')
            ->leftJoin('currencies as cu', 'cu.id', '=', 'e.currency')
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
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;
        $startMonth = ($quarter - 1) * 3 + 1;
        $startDate = $startDateSelect ?? Carbon::create($year, $startMonth, 1)->startOfDay()->toDateString();
        $endDate = $endDateSelect ?? Carbon::create($year, $startMonth, 1)->addMonths(3)->subDay()->endOfDay()->toDateString();

        $expenses = TenantQuery::table('expenses', $slug, 'e')
            ->leftJoin('currencies as cu', 'cu.id', '=', 'e.currency')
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
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrencyExpense($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        $currencyModel = $this->getCurrencyExpense($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;
        $startMonth = ($quarter - 1) * 3 + 1;
        $startDate = $startDateSelect ?? Carbon::create($year, $startMonth, 1)->startOfDay()->toDateString();
        $endDate = $endDateSelect ?? Carbon::create($year, $startMonth, 1)->addMonths(3)->subDay()->endOfDay()->toDateString();

        $expenses = TenantQuery::table('expenses', $slug, 'e')
            ->leftJoin('currencies as cu', 'cu.id', '=', 'e.currency')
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
