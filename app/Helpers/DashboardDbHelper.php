<?php

namespace App\Helpers;

use App\Enums\InvoiceStatus;
use App\Models\CurrencyRate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Session;
use App\Support\TenantQuery;

trait DashboardDbHelper
{
    use CurrencyRateHelper;

    //
    use DbHelper;

    protected function getTotalExpense($currency, $search = '', ?string $startDate = null, ?string $endDate = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();
        $userCurrency = $this->getCurrency($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency (what the user wants to see)
        $currencyModel = $this->getCurrency($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch expenses (single query)

        $expenses = TenantQuery::table('expenses', $slug, 'i')->leftJoin('currencies as c', 'i.currency', '=', 'c.id')

            ->select([
                'i.amount',
                'c.name as currency_code',
            ])
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('i.date', [$startDate, $endDate]))
            ->get();

        if ($expenses->isEmpty()) {
            return number_format(0, 2);
        }

        /**
         * Load all rates ONCE
         * Assumption:
         * - rates are stored as: 1 DKK = rate currency
         * - DKK must exist with rate = 1
         */
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $total = 0.0;

        foreach ($expenses as $expense) {
            $from = $expense->currency_code ?? $baseCurrency;
            $amount = (float) $expense->amount;

            if ($amount <= 0) {
                continue;
            }

            // Same currency → no conversion
            if ($from === $targetCurrency) {
                $total += $amount;

                continue;
            }

            // Safety check
            if (! isset($rates[$from], $rates[$targetCurrency])) {
                continue; // or throw exception
            }

            // FROM → DKK → TARGET
            $amountInTarget = ($amount / $rates[$from]) * $rates[$targetCurrency];
            $total += $amountInTarget;
        }

        return number_format($total, 2);
    }

    protected function getCurrency($currency)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($currency == 0) {
            return $db->table('currencies')->first();
        }

        return $db->table('currencies')->where('id', $currency)->first();
    }

    protected function getCurrencies($toArray = false)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($toArray) {
            return $db->table('currencies')
                ->pluck('id')
                ->toArray();
        }

        return $db->table('currencies')
            ->orderBy('name', 'asc')
            ->get();
    }

    protected function getTotalInvoice($currency, $temp_slug = null, $default_currency = null, $user_id = null, $number = false, ?string $startDate = null, ?string $endDate = null)
    {
        $db = $this->tenantDb();
        $slug = $temp_slug ?? Session::get('tenant.slug');

        $user = Auth::user();
        $userCurrency = $this->getCurrency($default_currency ?? $user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        $currencyModel = $this->getCurrency($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        $invoices = TenantQuery::table('invoices', $slug, 'i')
            ->leftJoin('credit_notes as cr', fn ($j) => $j->on('cr.reference_no', '=', 'i.id')->where('cr.tenant_slug', '=', $slug))
            ->leftJoin('currencies as c', 'i.currency', '=', 'c.id')
            ->select([
                'i.total',
                'c.name as currency_code',
            ])
            ->whereNull('cr.reference_no')
            ->when($user_id, function ($query) use ($user_id) {
                $query->where('i.clientid', $user_id);
            })
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('i.date', [$startDate, $endDate]))
            ->get();

        if ($invoices->isEmpty()) {
            return number_format(0, 2);
        }
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $total = 0.0;

        foreach ($invoices as $invoice) {
            $from = $invoice->currency_code ?? $baseCurrency;
            $amount = (float) $invoice->total;

            if ($amount <= 0) {
                continue;
            }

            // Same currency → no conversion
            if ($from === $targetCurrency) {
                $total += $amount;

                continue;
            }

            // Safety check
            if (! isset($rates[$from], $rates[$targetCurrency])) {
                continue; // or throw exception
            }

            // FROM → DKK → TARGET
            $amountInTarget = ($amount / $rates[$from]) * $rates[$targetCurrency];
            $total += $amountInTarget;
        }

        if ($number) {
            return $total;
        }

        return number_format($total, 2);
    }

    protected function getTotalCredit($currency, $temp_slug = null, $default_currency = null, $user_id = null)
    {
        $db = $this->tenantDb();
        $slug = $temp_slug ?? Session::get('tenant.slug');

        $user = Auth::user();
        $userCurrency = $this->getCurrency($default_currency ?? $user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        $currencyModel = $this->getCurrency($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        $credits = TenantQuery::table('credit_notes', $slug, 'i')
            ->leftJoin('currencies as c', 'i.currency', '=', 'c.id')
            ->select([
                'i.total',
                'c.name as currency_code',
            ])
            ->when($user_id, function ($query) use ($user_id) {
                $query->where('i.clientid', $user_id);
            })
            ->get();

        if ($credits->isEmpty()) {
            return number_format(0, 2);
        }
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $total = 0.0;

        foreach ($credits as $credit) {
            $from = $credit->currency_code ?? $baseCurrency;
            $amount = (float) $credit->total;

            if ($amount <= 0) {
                continue;
            }

            // Same currency → no conversion
            if ($from === $targetCurrency) {
                $total += $amount;

                continue;
            }

            // Safety check
            if (! isset($rates[$from], $rates[$targetCurrency])) {
                continue; // or throw exception
            }

            // FROM → DKK → TARGET
            $amountInTarget = ($amount / $rates[$from]) * $rates[$targetCurrency];
            $total += $amountInTarget;
        }

        return $total;
    }

    protected function getTotalInvoiceVat(string $currency, ?string $temp_slug = null, ?int $year = null)
    {

        $totalVat = FacadesAuth::user()
            ->vats()
            ->where('year', $year ?? now()->year)
            ->get()
            ->sum(fn ($v) => max(0, $v->vat_collected - $v->vat_paid));

        $user = Auth::user();
        $userCurrency = $this->getCurrency($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency (what the user wants to see)
        $currencyModel = $this->getCurrency($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        /**
         * Load all rates ONCE
         * Assumption:
         * - rates are stored as: 1 DKK = rate currency
         * - DKK must exist with rate = 1
         */
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $totalTax = 0.0;

        $from = $invoice->currency_code ?? $baseCurrency;
        $amount = (float) $totalVat;

        if ($amount <= 0) {
        }

        // Same currency → no conversion
        if ($from === $targetCurrency) {
            return number_format($amount, 2);

        }

        // Safety check
        if (! isset($rates[$from], $rates[$targetCurrency])) {
            return number_format($totalTax, 2);

        }

        // FROM → DKK → TARGET
        $amountInTarget = ($amount / $rates[$from]) * $rates[$targetCurrency];
        $totalTax += $amountInTarget;

        return number_format($totalTax, 2);
    }

    protected function getTotalVatPaid(string $currency)
    {

        $totalVat = FacadesAuth::user()
            ->vats()
            ->where('year', now()->year)
            ->get()
            ->sum('vat_paid');

        $user = Auth::user();
        $userCurrency = $this->getCurrency($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency (what the user wants to see)
        $currencyModel = $this->getCurrency($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        /**
         * Load all rates ONCE
         * Assumption:
         * - rates are stored as: 1 DKK = rate currency
         * - DKK must exist with rate = 1
         */
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $totalTax = 0.0;

        $from = $invoice->currency_code ?? $baseCurrency;
        $amount = (float) $totalVat;

        if ($amount <= 0) {
        }

        // Same currency → no conversion
        if ($from === $targetCurrency) {
            return number_format($amount, 2);

        }

        // Safety check
        if (! isset($rates[$from], $rates[$targetCurrency])) {
            return number_format($totalTax, 2);

        }

        // FROM → DKK → TARGET
        $amountInTarget = ($amount / $rates[$from]) * $rates[$targetCurrency];
        $totalTax += $amountInTarget;

        return number_format($totalTax, 2);

    }

    protected function getPaidInvoice($currency, $temp_slug = null, $default_currency = null, $user_id = null, ?string $startDate = null, ?string $endDate = null)
    {

        $db = $this->tenantDb();
        $slug = $temp_slug ?? Session::get('tenant.slug');

        $user = Auth::user();
        $userCurrency = $this->getCurrency($default_currency ?? $user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        // Target currency (what the user wants to see)
        $currencyModel = $this->getCurrency($currency);
        $targetCurrency = $currencyModel->name ?? 'DKK';

        $invoices = TenantQuery::table('invoices', $slug, 'i')->where('i.status', InvoiceStatus::PAID->value)
            ->leftJoin('credit_notes as cr', fn ($j) => $j->on('cr.reference_no', '=', 'i.id')->where('cr.tenant_slug', '=', $slug))
            ->leftJoin('currencies as c', 'i.currency', '=', 'c.id')
            ->select([
                'i.total',
                'c.name as currency_code',
            ])
            ->whereNull('cr.reference_no')
            ->when($user_id, function ($query) use ($user_id) {
                $query->where('i.clientid', $user_id);
            })
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('i.date', [$startDate, $endDate]))
            ->get();

        if ($invoices->isEmpty()) {
            return number_format(0, 2);
        }

        /**
         * Load all rates ONCE
         * Assumption:
         * - rates are stored as: 1 DKK = rate currency
         * - DKK must exist with rate = 1
         */
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $total = 0.0;

        foreach ($invoices as $invoice) {
            $from = $invoice->currency_code ?? $baseCurrency;
            $amount = (float) $invoice->total;

            if ($amount <= 0) {
                continue;
            }

            // Same currency → no conversion
            if ($from === $targetCurrency) {
                $total += $amount;

                continue;
            }

            // Safety check
            if (! isset($rates[$from], $rates[$targetCurrency])) {
                continue; // or throw exception
            }

            // FROM → DKK → TARGET
            $amountInTarget = ($amount / $rates[$from]) * $rates[$targetCurrency];
            $total += $amountInTarget;
        }

        return number_format($total, 2);
    }

    protected function getRecentTransaction($currency)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        $user = Auth::user();
        $userCurrency = $this->getCurrency($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $currencyModel = $this->getCurrency($currency);
        $targetCurrency = $currencyModel->name ?? 'DKK';

        $invoices = TenantQuery::table('invoices', $slug, 'i')
            ->leftJoin('currencies as c', 'i.currency', '=', 'c.id')
            ->leftJoin('credit_notes as cr', fn ($j) => $j->on('cr.reference_no', '=', 'i.id')->where('cr.tenant_slug', '=', $slug))

            ->select([
                'i.*',
                'c.name as currency_code',
                'cr.reference_no',
            ])
            ->where('i.status', InvoiceStatus::PAID->value)
            ->orderByDesc('datecreated')
            ->limit(5)
            ->get()
            ->map(function ($invoice) use ($targetCurrency, $rates) {
                $from = $invoice->currency_code ?? 'DKK';
                $amount = (float) $invoice->total ?? 0;
                // Safety check
                if (isset($rates[$from], $rates[$targetCurrency])) {
                    $amount = ($amount / $rates[$from]) * $rates[$targetCurrency];
                }

                return [
                    'id' => $invoice->id,
                    'amount' => $amount ?? 0,
                    'name' => $invoice->formatted_number ?? 'Invoice',
                    'dateadded' => $invoice->datecreated,
                    'type' => $invoice->reference_no ? 'credit' : 'invoice',
                ];
            });

        // Map expenses
        $expenses = TenantQuery::table('expenses', $slug, 'e')
            ->leftJoin('currencies as c', 'e.currency', '=', 'c.id')

            ->select([
                'e.*',
                'c.name as currency_code',
            ])
            ->orderByDesc('dateadded')
            ->limit(5)
            ->get()
            ->map(function ($expense) use ($targetCurrency, $rates) {
                $from = $expense->currency_code ?? 'DKK';
                $amount = (float) $expense->amount ?? 0;
                // Safety check
                if (isset($rates[$from], $rates[$targetCurrency])) {
                    $amount = ($amount / $rates[$from]) * $rates[$targetCurrency];
                }

                return [
                    'id' => $expense->id,
                    'amount' => $amount ?? 0,
                    'name' => $expense->expense_name ?? 'Expense',
                    'dateadded' => $expense->dateadded,
                    'type' => 'expense',
                ];
            });

        $transactions = $invoices->merge($expenses)
            ->sortByDesc('dateadded')
            ->take(5)
            ->values();

        return $transactions;

    }

    protected function getPendingInvoices($currency, ?string $startDate = null, ?string $endDate = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('invoices', $slug)
            ->whereIn('status', [InvoiceStatus::UNPAID->value, InvoiceStatus::OVERDUE->value])
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('date', [$startDate, $endDate]))
            ->count('total');
    }

    protected function getUnpaidInvoiceAmount($currency, ?string $startDate = null, ?string $endDate = null): string
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        $user = Auth::user();
        $userCurrency = $this->getCurrency($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';

        $currencyModel = $this->getCurrency($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        $invoices = TenantQuery::table('invoices', $slug, 'i')
            ->leftJoin('credit_notes as cr', fn ($j) => $j->on('cr.reference_no', '=', 'i.id')->where('cr.tenant_slug', '=', $slug))
            ->leftJoin('currencies as c', 'i.currency', '=', 'c.id')
            ->leftJoin('invoice_payment_records as pr', fn ($j) => $j->on('pr.invoiceid', '=', 'i.id')->where('pr.tenant_slug', '=', $slug))
            ->select([
                'i.id',
                'i.total',
                'c.name as currency_code',
                $db->raw('COALESCE(SUM(pr.amount), 0) as paid_balance'),
            ])
            ->whereIn('i.status', [InvoiceStatus::UNPAID->value, InvoiceStatus::OVERDUE->value, InvoiceStatus::PARTIALLY_PAID->value])
            ->whereNull('cr.reference_no')
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('i.date', [$startDate, $endDate]))
            ->groupBy('i.id', 'i.total', 'c.name')
            ->get();

        if ($invoices->isEmpty()) {
            return number_format(0, 2);
        }

        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1;

        $total = 0.0;
        foreach ($invoices as $invoice) {
            $from = $invoice->currency_code ?? $baseCurrency;
            $outstanding = max(0.0, (float) $invoice->total - (float) $invoice->paid_balance);

            if ($outstanding <= 0) {
                continue;
            }

            if ($from === $targetCurrency) {
                $total += $outstanding;

                continue;
            }
            if (! isset($rates[$from], $rates[$targetCurrency]) || $rates[$from] == 0) {
                continue;
            }
            $total += ($outstanding / $rates[$from]) * $rates[$targetCurrency];
        }

        return number_format($total, 2);
    }

    protected function getOverdueInvoices($currency)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('invoices', $slug)
            ->where('status', InvoiceStatus::OVERDUE->value)
            ->count('total');
    }

    protected function getInvoicesCount($currency, $temp_slug = null, $user_id = null, ?string $startDate = null, ?string $endDate = null)
    {
        $db = $this->tenantDb();
        $slug = $temp_slug ?? Session::get('tenant.slug');

        $query = TenantQuery::table('invoices', $slug);

        if ($user_id) {
            $query->where('clientid', $user_id);
        }

        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate, $endDate]);
        }

        return $query->count('total');
    }

    protected function getMonthExpenses($currency)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        $now = now();

        return TenantQuery::table('expenses', $slug)
            ->where('currency', $currency)
            ->whereYear('date', $now->year)
            ->whereMonth('date', $now->month)
            ->count('amount');
    }

    protected function getTotalExpenseCount(int $currency, ?string $startDate = null, ?string $endDate = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('expenses', $slug)
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('date', [$startDate, $endDate]))
            ->count('amount');
    }

    protected function showModalForTemplate()
    {
        $db = $this->tenantDb();

        $result = null;

        $slug = Session::get('tenant.slug');
        TenantQuery::table('payment_modes', $slug)->count() == 0 ?
          $result[] = ['name' => 'Payment Modes', 'redirect' => route('modes.create', ['locale' => app()->getLocale()])] : [];

        TenantQuery::table('taxes', $slug)->count() == 0 ?
          $result[] = ['name' => 'Tax Rates', 'redirect' => route('tax.create', ['locale' => app()->getLocale()])] : [];

        TenantQuery::table('clients', $slug)->count() == 0 ?
         ['name' => 'Customers', 'redirect' => route('customers.create', ['locale' => app()->getLocale()])] : [];

        return $result;
    }
}
