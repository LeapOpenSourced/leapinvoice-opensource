<?php

namespace App\Helpers;

use App\Enums\InvoiceStatus;
use App\Enums\Itemables;
use App\Models\CurrencyRate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Support\TenantQuery;

trait InvoiceDbHelper
{
    //
    use DbHelper;

    protected function checkIfHaveInvoiceDue()
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        $user = Auth::user();

        $dueCount = $user->overdue_day_count;

        $hasDue = TenantQuery::table('invoices', $slug)
            ->where('status', 1)
            ->whereDate('duedate', '<=', now()->subDays((int) $dueCount)->toDateString())
            ->exists();

        return $hasDue;
    }

    protected function getCurrencyInvoice($currency)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($currency == 0) {
            return $db->table('currencies')->first();
        }

        return $db->table('currencies')->where('id', $currency)->first();
    }

    protected function retrieveInvoicesFromPerfex(int $perPage = 15, ?int $currency = null, $search = '', $orderBy = 'c.datecreated', $orderDirection = 'desc', $tempSlug = null, $startDate = null, $endDate = null)
    {
        $db = $this->tenantDb();
        $slug = $tempSlug ?? Session::get('tenant.slug');

        $user = Auth::user();

        $userCurrency = $this->getCurrencyInvoice($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyInvoice($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch invoices
        $paginator = TenantQuery::table('invoices', $slug, 'c')
            ->join('clients as co', fn ($j) => $j->on('co.userid', '=', 'c.clientid')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('credit_notes as cr', fn ($j) => $j->on('cr.reference_no', '=', 'c.id')->where('cr.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin('invoice_payment_records as pr', fn ($j) => $j->on('pr.invoiceid', '=', 'c.id')->where('pr.tenant_slug', '=', $slug))
            ->select([
                'cr.reference_no',
                'c.*',
                $db->raw('COALESCE(SUM(pr.amount), 0) as paid_balance'),
                $db->raw("(
            SELECT COALESCE(SUM(amount),0)
            FROM applied_credits
            WHERE invoice_id = c.id AND tenant_slug = c.tenant_slug
        ) as credited_amount"),
                $db->raw("(
    COALESCE(SUM(pr.amount), 0)
    +
    (
        SELECT COALESCE(SUM(amount),0)
        FROM applied_credits
        WHERE invoice_id = c.id AND tenant_slug = c.tenant_slug
    )) as overall_amount"),

                $db->raw('
    CASE
        WHEN (c.duedate < CURRENT_TIMESTAMP AND c.status != 2 ) THEN 1
        ELSE 0
    END AS is_due
'),

                'co.company as client_name',
                'cu.name as currency_code',
                'cu.symbol as currency_symbol',
                $db->raw("
            CASE c.status
                WHEN 1 THEN 'unpaid'
                WHEN 2 THEN 'paid'
                WHEN 3 THEN 'partially paid'
                WHEN 4 THEN 'overdue'
                ELSE 'unknown'
            END as status_label
        "),
                $db->raw("
            CASE c.status
                WHEN 1 THEN 'gray'
                WHEN 2 THEN 'green'
                WHEN 3 THEN 'yellow'
                WHEN 4 THEN 'red'
                ELSE 'gray'
            END as status_color
        "),
            ])->where(function ($query) use ($search) {
                if ($search) {
                    $query
                        ->whereLike('c.formatted_number', "%$search%")
                        ->orWhereLike('co.company', "%$search%");
                }
            })
            ->groupBy('c.id', 'cr.reference_no', 'co.company', 'cu.name', 'cu.symbol')
            ->orderBy($orderBy, $orderDirection)
            ->paginate($perPage);

        // Load rates ONCE
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1.0;

        /**
         * Convert totals AFTER fetching
         */
        $paginator->getCollection()->transform(function ($invoice) use ($rates, $targetCurrency, $baseCurrency) {
            $from = $invoice->currency_code ?: $baseCurrency;
            $amount = (float) $invoice->total;
            $overall_amount = $invoice->overall_amount;

            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                // FROM → DKK → TARGET
                $invoice->total =
                   number_format(($amount / $rates[$from]) * $rates[$targetCurrency], 2);

                $invoice->overall_amount = number_format(($overall_amount / $rates[$from]) * $rates[$targetCurrency], 2);
            }

            // Override display currency
            $invoice->currency_code = $targetCurrency;

            return $invoice;
        });

        return $paginator;
    }

    protected function retrieveInvoicesFromPerfexAI(?int $currency = null, $search = '', $orderBy = 'c.datecreated',
        $orderDirection = 'desc', $tempSlug = null, $dateFrom = null, $dateTo = null)
    {
        $db = $this->tenantDb();
        $slug = $tempSlug ?? Session::get('tenant.slug');

        $user = Auth::user();

        $userCurrency = $this->getCurrencyInvoice($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyInvoice($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch invoices
        $paginator = TenantQuery::table('invoices', $slug, 'c')
            ->join('clients as co', fn ($j) => $j->on('co.userid', '=', 'c.clientid')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('credit_notes as cr', fn ($j) => $j->on('cr.reference_no', '=', 'c.id')->where('cr.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin('invoice_payment_records as pr', fn ($j) => $j->on('pr.invoiceid', '=', 'c.id')->where('pr.tenant_slug', '=', $slug))
            ->select([
                'cr.reference_no',
                'c.*',
                $db->raw('COALESCE(SUM(pr.amount), 0) as paid_balance'),
                $db->raw("(
            SELECT COALESCE(SUM(amount),0)
            FROM applied_credits
            WHERE invoice_id = c.id AND tenant_slug = c.tenant_slug
        ) as credited_amount"),
                $db->raw("(
    COALESCE(SUM(pr.amount), 0)
    +
    (
        SELECT COALESCE(SUM(amount),0)
        FROM applied_credits
        WHERE invoice_id = c.id AND tenant_slug = c.tenant_slug
    )) as overall_amount"),

                $db->raw('
    CASE
        WHEN (c.duedate < CURRENT_TIMESTAMP AND c.status != 2 ) THEN 1
        ELSE 0
    END AS is_due
'),

                'co.company as client_name',
                'cu.name as currency_code',
                'cu.symbol as currency_symbol',
                $db->raw("
            CASE c.status
                WHEN 1 THEN 'unpaid'
                WHEN 2 THEN 'paid'
                WHEN 3 THEN 'partially paid'
                WHEN 4 THEN 'overdue'
                ELSE 'unknown'
            END as status_label
        "),
                $db->raw("
            CASE c.status
                WHEN 1 THEN 'gray'
                WHEN 2 THEN 'green'
                WHEN 3 THEN 'yellow'
                WHEN 4 THEN 'red'
                ELSE 'gray'
            END as status_color
        "),
            ])->where(function ($query) use ($search) {
                if ($search) {
                    $query
                        ->whereLike('c.formatted_number', "%$search%")
                        ->orWhereLike('co.company', "%$search%");
                }
            })
            ->when($dateFrom && $dateTo, function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('c.date', [$dateFrom, $dateTo]);
            })
            ->groupBy('c.id', 'cr.reference_no', 'co.company', 'cu.name', 'cu.symbol')
            ->orderBy($orderBy, $orderDirection)
            ->limit(10)
            ->get();

        // Load rates ONCE
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1.0;

        /**
         * Convert totals AFTER fetching
         */
        $paginator->transform(function ($invoice) use ($rates, $targetCurrency, $baseCurrency) {
            $from = $invoice->currency_code ?: $baseCurrency;
            $amount = (float) $invoice->total;
            $overall_amount = $invoice->overall_amount;

            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                // FROM → DKK → TARGET
                $invoice->total =
                   number_format(($amount / $rates[$from]) * $rates[$targetCurrency], 2);

                $invoice->overall_amount = number_format(($overall_amount / $rates[$from]) * $rates[$targetCurrency], 2);
            }

            // Override display currency
            $invoice->currency_code = $targetCurrency;

            return $invoice;
        });

        return $paginator;
    }

    protected function retrieveInvoicesFromPerfexDue(?int $currency = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        $user = Auth::user();

        $dueCount = $user->overdue_day_count;
        $userCurrency = $this->getCurrencyInvoice($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyInvoice($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch invoices
        $data = TenantQuery::table('invoices', $slug, 'c')
            ->join('clients as co', fn ($j) => $j->on('co.userid', '=', 'c.clientid')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin('invoice_payment_records as pr', fn ($j) => $j->on('pr.invoiceid', '=', 'c.id')->where('pr.tenant_slug', '=', $slug))
            ->select([
                'c.*',
                $db->raw('COALESCE(SUM(pr.amount), 0) as paid_balance'),
                $db->raw("(
            SELECT COALESCE(SUM(amount),0)
            FROM applied_credits
            WHERE invoice_id = c.id AND tenant_slug = c.tenant_slug
        ) as credited_amount"),
                $db->raw("(
    COALESCE(SUM(pr.amount), 0)
    +
    (
        SELECT COALESCE(SUM(amount),0)
        FROM applied_credits
        WHERE invoice_id = c.id AND tenant_slug = c.tenant_slug
    )) as overall_amount"),

                $db->raw('
    CASE
        WHEN (c.duedate < CURRENT_TIMESTAMP AND c.status != 2 ) THEN 1
        ELSE 0
    END AS is_due
'),

                'co.company as client_name',
                'cu.name as currency_code',
                'cu.symbol as currency_symbol',
                $db->raw("
            CASE c.status
                WHEN 1 THEN 'unpaid'
                WHEN 2 THEN 'paid'
                WHEN 3 THEN 'partially paid'
                WHEN 4 THEN 'overdue'
                ELSE 'unknown'
            END as status_label
        "),
                $db->raw("
            CASE c.status
                WHEN 1 THEN 'gray'
                WHEN 2 THEN 'green'
                WHEN 3 THEN 'yellow'
                WHEN 4 THEN 'red'
                ELSE 'gray'
            END as status_color
        "),
            ])->where('status', 1)
            ->whereDate('duedate', '<=', now()->subDays((int) $dueCount)->toDateString())
            ->groupBy('c.id', 'co.company', 'cu.name', 'cu.symbol')->get();

        // Load rates ONCE
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1.0;

        /**
         * Convert totals AFTER fetching
         */
        $data->transform(function ($invoice) use ($rates, $targetCurrency, $baseCurrency) {
            $from = $invoice->currency_code ?: $baseCurrency;
            $amount = (float) $invoice->total;
            $overall_amount = $invoice->overall_amount;

            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                // FROM → DKK → TARGET
                $invoice->total =
                    number_format(($amount / $rates[$from]) * $rates[$targetCurrency], 2);

                $invoice->overall_amount = number_format(($overall_amount / $rates[$from]) * $rates[$targetCurrency], 2);
            }

            // Override display currency
            $invoice->currency_code = $targetCurrency;

            return $invoice;
        });

        return $data;
    }

    protected function retrieveInvoicesFromPerfexPublic(int $perPage = 15, ?int $currency = null, $search = '', $orderBy = 'c.datecreated', $orderDirection = 'desc',
        $tenant_slug = null, $user_currency = null, $user_id = null)
    {
        $db = $this->tenantDb();
        $slug = $tenant_slug;

        $userCurrency = $this->getCurrencyInvoice($user_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyInvoice($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        // Fetch invoices
        $paginator = TenantQuery::table('invoices', $slug, 'c')
            ->join('clients as co', fn ($j) => $j->on('co.userid', '=', 'c.clientid')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin('invoice_payment_records as pr', fn ($j) => $j->on('pr.invoiceid', '=', 'c.id')->where('pr.tenant_slug', '=', $slug))
            ->select([
                'c.*',
                $db->raw('COALESCE(SUM(pr.amount), 0) as paid_balance'),
                $db->raw("(
            SELECT COALESCE(SUM(amount),0)
            FROM applied_credits
            WHERE invoice_id = c.id AND tenant_slug = c.tenant_slug
        ) as credited_amount"),
                $db->raw("(
    COALESCE(SUM(pr.amount), 0)
    +
    (
        SELECT COALESCE(SUM(amount),0)
        FROM applied_credits
        WHERE invoice_id = c.id AND tenant_slug = c.tenant_slug
    )) as overall_amount"),

                $db->raw('
    CASE
        WHEN (c.duedate < CURRENT_TIMESTAMP AND c.status != 2 ) THEN 1
        ELSE 0
    END AS is_due
'),

                'co.company as client_name',
                'cu.name as currency_code',
                'cu.symbol as currency_symbol',
                $db->raw("
            CASE c.status
                WHEN 1 THEN 'unpaid'
                WHEN 2 THEN 'paid'
                WHEN 3 THEN 'partially paid'
                WHEN 4 THEN 'overdue'
                ELSE 'unknown'
            END as status_label
        "),
                $db->raw("
            CASE c.status
                WHEN 1 THEN 'gray'
                WHEN 2 THEN 'green'
                WHEN 3 THEN 'yellow'
                WHEN 4 THEN 'red'
                ELSE 'gray'
            END as status_color
        "),
            ])->where(function ($query) use ($search) {
                if ($search) {
                    $query
                        ->whereLike('c.formatted_number', "%$search%")
                        ->orWhereLike('co.company', "%$search%");
                }
            })
            ->when($user_id, function ($query) use ($user_id) {
                $query->where('co.userid', $user_id);
            })
            ->groupBy('c.id', 'co.userid', 'co.company', 'cu.name', 'cu.symbol')
            ->orderBy($orderBy, $orderDirection)
            ->paginate($perPage);

        // Load rates ONCE
        $rates = CurrencyRate::where('from_currency_code', $baseCurrency)->pluck('rate', 'currency_code')->toArray();
        $rates[$baseCurrency] ??= 1.0;

        /**
         * Convert totals AFTER fetching
         */
        $paginator->getCollection()->transform(function ($invoice) use ($rates, $targetCurrency, $baseCurrency) {
            $from = $invoice->currency_code ?: $baseCurrency;
            $amount = (float) $invoice->total;
            $overall_amount = $invoice->overall_amount;

            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                // FROM → DKK → TARGET
                $invoice->total =
                    number_format(($amount / $rates[$from]) * $rates[$targetCurrency], 2);

                $invoice->overall_amount = number_format(($overall_amount / $rates[$from]) * $rates[$targetCurrency], 2);
            }

            // Override display currency
            $invoice->currency_code = $targetCurrency;

            return $invoice;
        });

        return $paginator;
    }

    protected function retrievePaymentRecords(int $invoiceId)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('invoice_payment_records', $slug, 'pr')
            ->join('payment_modes as pa', fn ($j) => $j->on('pa.id', '=', 'pr.paymentmode')->where('pa.tenant_slug', '=', $slug))
            ->where('invoiceid', $invoiceId)->get();
    }

    protected function retrieveCredits(int $invoiceId)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('applied_credits', $slug, 'pr')
            ->join('credit_notes as pa', fn ($j) => $j->on('pa.id', '=', 'pr.credit_id')->where('pa.tenant_slug', '=', $slug))
            ->select(['pr.amount as credited', 'pr.invoice_id', 'pa.*', 'pr.date_applied as daterecorded'])
            ->where('pr.invoice_id', $invoiceId)->get();
    }

    protected function retrieveInvoiceFromPerfex(int $invoiceId, $temp_slug = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($temp_slug) {
            $slug = $temp_slug;
        }

        return TenantQuery::table('invoices', $slug, 'c')
            ->join('clients as co', fn ($j) => $j->on('co.userid', '=', 'c.clientid')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')

            ->select([
                'c.*',
                'co.company as client_name',
                'cu.name as currency_name',
                'cu.symbol as currency_symbol',
                $db->raw('
               CASE
        WHEN (c.duedate < c.date AND c.status != 2 ) THEN 1
        ELSE 0
    END AS is_due
            '),
                $db->raw("
                CASE c.status
                    WHEN 1 THEN 'unpaid'
                    WHEN 2 THEN 'paid'
                    WHEN 3 THEN 'partially paid'
                    WHEN 4 THEN 'overdue'
                    ELSE 'unknown'
                END as status_label
            "),
                $db->raw("
    CASE c.status
        WHEN 1 THEN 'gray'
        WHEN 2 THEN 'green'
        WHEN 3 THEN 'yellow'
        WHEN 4 THEN 'red'
        ELSE 'gray'
    END as status_color"),
            ])->where('c.id', $invoiceId)->first();
    }

    protected function markInvoiceAsPaidInPerfex(int $invoiceId, array $data, $payment_method = null, $tempslug = null)
    {
        $db = $this->tenantDb();
        $slug = $tempslug ?? Session::get('tenant.slug');
        $status = InvoiceStatus::UNPAID->value;

        $totalPaid = TenantQuery::table('invoice_payment_records', $slug)
            ->where('invoiceid', $invoiceId)
            ->sum('amount') + $data['amount_pay'] ?? 0;

        $remainingAmount = TenantQuery::table('invoices', $slug)
            ->where('id', $invoiceId)
            ->value('total') - $totalPaid;

        if ($remainingAmount <= 0) {
            $status = InvoiceStatus::PAID->value;
        } elseif ($totalPaid > 0) {
            $status = InvoiceStatus::PARTIALLY_PAID->value;
        }

        TenantQuery::table('invoice_payment_records', $slug)
            ->insert([
                'invoiceid' => $invoiceId,
                'date' => date('Y-m-d'),
                'amount' => $data['amount_pay'] ?? 0,
                'paymentmode' => $payment_method,
                'daterecorded' => date('Y-m-d H:i:s'),
                'note' => $data['note'] ?? 'Marked as paid via Invoiceable',
            ]);

        return TenantQuery::table('invoices', $slug)
            ->where('id', $invoiceId)
            ->update(['status' => $status]);
    }

    protected function getInvoiceItems(int $invoiceId, bool $isArray = false, $temp_slug = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        if ($temp_slug) {
            $slug = $temp_slug;
        }

        if ($isArray) {
            return TenantQuery::table('itemables', $slug, 'ti')
                ->leftJoin('item_taxes as tb', fn ($j) => $j->on('tb.itemid', '=', 'ti.id')->where('tb.tenant_slug', '=', $slug))
                ->where('ti.rel_id', $invoiceId)
                ->where('ti.rel_type', Itemables::INVOICE->value)
                ->orderBy('ti.item_order', 'desc')
                ->get()->toArray();

        }

        $items = TenantQuery::table('itemables', $slug, 'ti')
            ->leftJoin('item_taxes as tb', fn ($j) => $j->on('tb.itemid', '=', 'ti.id')->where('tb.tenant_slug', '=', $slug))
            ->where('ti.rel_id', $invoiceId)
            ->where('ti.rel_type', Itemables::INVOICE->value)
            ->orderBy('ti.item_order', 'desc')
            ->get();

        return $items;
    }

    protected function insertItemToInvoice(int $invoiceId, array $items, $slug = null)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');
        $success = false;
        if (empty($items)) {
            return $success;
        }

        foreach ($items as $item) {
            $id = TenantQuery::table('itemables', $slug)->insertGetId([
                'rel_id' => $invoiceId,
                'rel_type' => Itemables::INVOICE->value,
                'description' => $item['description'],
                'long_description' => $item['long_description'] ?? '',
                'qty' => $item['qty'],
                'unit' => $item['unit'] ?? '',
                'rate' => $item['rate'],
                'item_order' => $item['item_order'] ?? 1,
            ]);

            if ($item['tax'] != null) {
                TenantQuery::table('item_taxes', $slug)->insert([
                    'rel_id' => $invoiceId,
                    'itemid' => $id,
                    'rel_type' => Itemables::INVOICE->value,
                    'taxrate' => $item['tax']->taxrate,
                    'taxname' => $item['tax']->name,
                ]);
            }

            $success = true;
        }

        return $success;

    }

    protected function modifySubTotal(int $invoiceId, array $items, $slug = null)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');

        return TenantQuery::table('invoices', $slug)
            ->where('id', $invoiceId)->update($items);
    }

    protected function createNewInvoice(array $payload, $slug = null)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');

        // $number = ++$payload['number'];
        $number = $payload['number'];

        /*  while (
              TenantQuery::table('invoices', $slug)
                  ->where('number', $number)
                  ->exists()
          ) {
              $number++;
              $payload['number'] = $number;
          }*/

        $payload['formatted_number'] = $this->getInvoicePrefixDb($slug).str_pad($number, 6, '0', STR_PAD_LEFT);

        $invoice = TenantQuery::table('invoices', $slug)
            ->insertGetId($payload);

        if ($invoice) {
            TenantQuery::table('tenant_options', $slug)->where('name', 'next_invoice_number')->update(['value' => ++$number]);
        }

        return $invoice;
    }

    protected function getNextInvoiceNumber($slug = null)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');

        $nextNumber = TenantQuery::table('tenant_options', $slug)->where('name', 'next_invoice_number')->select('value')->first()->value ?? 1;

        return $nextNumber;
    }

    protected function setNextInvoiceNumberDb($slug = null, $number = null)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');

        if ($number == null) {
            return null;
        }

        TenantQuery::table('tenant_options', $slug)->where('name', 'next_invoice_number')->update(['value' => $number]);

        return $number;
    }

    protected function getInvoicePrefixDb($slug = null)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');

        return TenantQuery::table('tenant_options', $slug)->where('name', 'invoice_prefix')->select('value')->first()->value ?? 'INV-';

    }

    protected function setInvoicePrefixDb($slug = null, $prefix = null)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');

        if ($prefix == null) {
            return null;
        }

        TenantQuery::table('tenant_options', $slug)->where('name', 'invoice_prefix')->update(['value' => $prefix]);

        return $prefix;
    }

    protected function initInvoiceNumber()
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

    }

    protected function updateInvoice(int $invoiceId, array $items)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('invoices', $slug)
            ->where('id', $invoiceId)->update($items);
    }

    protected function clearItems(int $invoiceId)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');
        $success =
         TenantQuery::table('itemables', $slug)->where('rel_type', Itemables::INVOICE->value)->where('rel_id', $invoiceId)->delete() > 0;
        if ($success) {
            TenantQuery::table('item_taxes', $slug)->where('rel_type', Itemables::INVOICE->value)->where('rel_id', $invoiceId)->delete();
        }

        return $success;

    }

    protected function removeInvoice(int $invoiceId)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        $this->clearItems($invoiceId);

        return TenantQuery::table('invoices', $slug)->where('id', $invoiceId)->delete() > 0;
    }

    protected function addIntervalToInvoice(int $invoiceId, $interval, $type, $slug = null)
    {
        $db = $this->tenantDb();
        $slug = $slug ?? Session::get('tenant.slug');

        return TenantQuery::table('invoices', $slug)->where('id', $invoiceId)->update(['custom_recurring' => 1, 'recurring' => $interval, 'recurring_type' => $type]) > 0;
    }

    protected function clearIntervalToInvoice(int $invoiceId)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('invoices', $slug)->where('id', $invoiceId)->update([
            'custom_recurring' => 0,
            'recurring' => 0,
            'recurring_type' => null,
        ]) > 0;
    }

    protected function getQuarterRange(int $quarter, int $year): array
    {
        return match ($quarter) {
            1 => [$year.'-01-01', $year.'-03-31'],
            2 => [$year.'-04-01', $year.'-06-30'],
            3 => [$year.'-07-01', $year.'-09-30'],
            4 => [$year.'-10-01', $year.'-12-31'],
        };
    }

    protected function totalVatRecurring($quarter, $year, $quarterly = true, $startDate = null, $endDate = null)
    {
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        $query = TenantQuery::table('invoices', $slug)
            ->whereNotNull('is_recurring_from');

        if ($quarterly) {
            [$start, $end] = $this->getQuarterRange($quarter, $year);

            $query->whereBetween('date', [$start, $end]);
        } else {
            $query->whereBetween('date', [$startDate, $endDate]);
        }

        return $query->sum('total_tax');
    }
}
