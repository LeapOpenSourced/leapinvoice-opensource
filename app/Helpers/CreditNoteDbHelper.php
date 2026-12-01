<?php

namespace App\Helpers;

use App\Enums\InvoiceStatus;
use App\Enums\Itemables;
use App\Models\CurrencyRate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Session;

trait CreditNoteDbHelper
{
    //
    use DbHelper;

    protected function getCurrencyCredit($currency)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        if ($currency == 0) {
            return $db->table('tblcurrencies')->first();
        }

        return $db->table('tblcurrencies')->where('id', $currency)->first();
    }

    protected function createNewCreditNote(array $payload)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblcreditnotes')
            ->insertGetId($payload);
    }

    protected function getNextCreditNumber()
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $largest = $db->table($slug.'_tblcreditnotes')->select('number')->orderBy('number', 'desc')->first();
        $index = 1;
        if ($largest) {
            $index = ++$largest->number;
        }

        return $index;
    }

    protected function insertItemToCredit(int $invoiceId, array $items)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $success = false;
        if (empty($items)) {
            return $success;
        }

        foreach ($items as $item) {
            $id = $db->table($slug.'_tblitemable')->insertGetId([
                'rel_id' => $invoiceId,
                'rel_type' => Itemables::CREDIT_NOTE->value,
                'description' => $item['description'],
                'long_description' => $item['long_description'] ?? '',
                'qty' => $item['qty'],
                'unit' => $item['unit'] ?? '',
                'rate' => $item['rate'],
                'item_order' => $item['item_order'] ?? 1,
            ]);

            if ($item['tax'] != null) {
                $db->table($slug.'_tblitem_tax')->insert([
                    'rel_id' => $invoiceId,
                    'itemid' => $id,
                    'rel_type' => Itemables::CREDIT_NOTE->value,
                    'taxrate' => $item['tax']->taxrate,
                    'taxname' => $item['tax']->name,
                ]);
            }

            $success = true;
        }

        return $success;

    }

    protected function insertItemToCreditGetId(int $invoiceId, array $item)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $success = false;
        if (empty($item)) {
            return $success;
        }

        $id = $db->table($slug.'_tblitemable')->insertGetId([
            'rel_id' => $invoiceId,
            'rel_type' => Itemables::CREDIT_NOTE->value,
            'description' => $item['description'],
            'long_description' => $item['long_description'] ?? '',
            'qty' => $item['qty'],
            'unit' => $item['unit'] ?? '',
            'rate' => $item['rate'],
            'item_order' => $item['item_order'] ?? 1,
        ]);

        return $id;
    }

    protected function insertToTax(int $invoiceId, $itemId, array $item)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $success = false;
        if (empty($items)) {
            return $success;
        }

        $db->table($slug.'_tblitem_tax')->insert([
            'rel_id' => $invoiceId,
            'itemid' => $itemId,
            'rel_type' => Itemables::CREDIT_NOTE->value,
            'taxrate' => $item['taxrate'],
            'taxname' => $item['taxname'],
        ]);

        return true;
    }

    protected function modifySubTotalNotes(int $invoiceId, array $items)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblcreditnotes')
            ->where('id', $invoiceId)->update($items);
    }

    protected function retrieveCreditNoteFromPerfex(int $invoiceId, $temp_slug = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        if ($temp_slug) {
            $slug = $temp_slug;
        }

        return $db->table($slug.'_tblcreditnotes as c')
            ->join($slug.'_tblclients as co', 'co.userid', '=', 'c.clientid')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'c.currency')
            ->select([
                'c.*',

                // Refund sum
                $db->raw("(
            SELECT COALESCE(SUM(amount),0)
            FROM {$slug}_tblcreditnote_refunds
            WHERE credit_note_id = c.id
        ) as refunded_amount"),

                // Applied credit sum
                $db->raw("(
            SELECT COALESCE(SUM(amount),0)
            FROM {$slug}_tblcredits
            WHERE credit_id = c.id
        ) as credited_amount"),

                'co.company as client_name',
                'cu.name as currency_name',
                'cu.symbol as currency_symbol',

                $db->raw("
            CASE c.status
                WHEN 1 THEN 'open'
                WHEN 2 THEN 'credited'
                WHEN 3 THEN 'void'
                ELSE 'unknown'
            END as status_label
        "),

                $db->raw("
            CASE c.status
                WHEN 1 THEN 'blue'
                WHEN 2 THEN 'green'
                WHEN 3 THEN 'gray'
                ELSE 'gray'
            END as status_color
        "),
            ])
            ->where('c.id', $invoiceId)
            ->first();
    }

    protected function retrieveCreditNotesFromPerfex(int $perPage = 15, ?int $currency = null, $orderBy = 'c.datecreated', $orderDirection = 'desc')
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $user = Auth::user();

        $userCurrency = $this->getCurrencyCredit($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency
        $currencyModel = $this->getCurrencyCredit($currency);
        $targetCurrency = $currencyModel->name ?? $baseCurrency;

        $paginator = $db->table($slug.'_tblcreditnotes as c')
            ->join($slug.'_tblclients as co', 'co.userid', '=', 'c.clientid')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin($slug.'_tblinvoicepaymentrecords as pr', 'pr.invoiceid', '=', 'c.id')
            ->select([
                'c.*',

                // Refund sum
                $db->raw("(
            SELECT COALESCE(SUM(amount),0)
            FROM {$slug}_tblcreditnote_refunds
            WHERE credit_note_id = c.id
        ) as refunded_amount"),

                // Applied credit sum
                $db->raw("(
            SELECT COALESCE(SUM(amount),0)
            FROM {$slug}_tblcredits
            WHERE credit_id = c.id
        ) as credited_amount"),
                $db->raw('COALESCE(SUM(pr.amount), 0) as paid_balance'),
                'co.company as client_name',
                'cu.name as currency_code',
                'cu.symbol as currency_symbol',
                $db->raw("
            CASE c.status
                WHEN 1 THEN 'Open'
                WHEN 2 THEN 'Credited'
                WHEN 3 THEN 'Void '
                ELSE 'unknown'
            END as status_label
        "),
                $db->raw("
            CASE c.status
                WHEN 1 THEN 'blue'
                WHEN 2 THEN 'green'
                WHEN 3 THEN 'gray'
                ELSE 'gray'
            END as status_color
        "),   $db->raw("(
    (
        SELECT COALESCE(SUM(amount),0)
        FROM {$slug}_tblcreditnote_refunds
        WHERE credit_note_id = c.id
    )
    +
    (
        SELECT COALESCE(SUM(amount),0)
        FROM {$slug}_tblcredits
        WHERE credit_id = c.id
    )
) as remaining_balance"),
            ])
            ->groupBy('c.id')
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
            $remaining_balance = (float) $invoice->refunded_amount + $invoice->credited_amount;

            if (
                $from !== $targetCurrency &&
                isset($rates[$from], $rates[$targetCurrency]) &&
                $rates[$from] != 0
            ) {
                // FROM → DKK → TARGET
                $invoice->total =
                   number_format(($amount / $rates[$from]) * $rates[$targetCurrency], 2);
                $invoice->remaining_balance = number_format(($remaining_balance / $rates[$from]) * $rates[$targetCurrency], 2);
            }

            // Override display currency
            $invoice->currency_code = $targetCurrency;

            return $invoice;
        });

        return $paginator;
    }

    protected function getCreditNoteItems(int $credit_note, bool $isArray = false, $temp_slug = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        if ($temp_slug) {
            $slug = $temp_slug;
        }

        if ($isArray) {
            return $db->table($slug.'_tblitemable as ti')
                ->leftJoin($slug.'_tblitem_tax as tb', 'tb.itemid', '=', 'ti.id')
                ->where('ti.rel_id', $credit_note)
                ->where('ti.rel_type', Itemables::CREDIT_NOTE->value)
                ->orderBy('ti.item_order', 'desc')
                ->get()
                ->toArray();

        }

        $items = $db->table($slug.'_tblitemable as ti')
            ->leftJoin($slug.'_tblitem_tax as tb', 'tb.itemid', '=', 'ti.id')
            ->where('ti.rel_id', $credit_note)
            ->where('ti.rel_type', Itemables::CREDIT_NOTE->value)
            ->select([
                'ti.*',
                'tb.taxrate',
                'tb.taxname',
            ])
            ->orderBy('ti.item_order', 'desc')
            ->get();

        return $items;
    }

    protected function getStatusCreditNote(int $creditId)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblcreditnotes as c')
            ->select([
                'c.status',
            ])
            ->where('c.id', $creditId)
            ->first();
    }

    protected function setStatusCreditNote(int $creditId, int $status)
    {
        /**
         * @var mixed
         *            1 = OPEN
         *            2 = CLOSED
         *            3 = VOID
         */
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblcreditnotes')
            ->where('id', $creditId)
            ->update(['status' => $status]);
    }

    protected function setStatusInvoice(int $invoiceId)
    {

        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $status = InvoiceStatus::PARTIALLY_PAID;

        $invoice = $db->table($slug.'_tblinvoices as c')
            ->leftJoin($slug.'_tblinvoicepaymentrecords as pr', 'pr.invoiceid', '=', 'c.id')
            ->leftJoin($slug.'_tblcredits as cr', 'cr.invoice_id', '=', 'c.id')
            ->select([
                'c.*',
                $db->raw('COALESCE(SUM(pr.amount), 0) as payment_records'),
                $db->raw('COALESCE(SUM(cr.amount), 0) as credit_records'),
            ])
            ->where('c.id', $invoiceId)
            ->groupBy('c.id')
            ->first();

        $deducted_amounts = $invoice->total - ($invoice->payment_records + $invoice->credit_records);

        if ($deducted_amounts <= 0) {
            $status = InvoiceStatus::PAID;
        }

        return $db->table($slug.'_tblinvoices')
            ->where('id', $invoiceId)
            ->update(['status' => $status->value]);
    }

    protected function getUnpaidInvoiceCredit(int $customerId)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $invoices = $db->table($slug.'_tblinvoices as c')
            ->leftJoin($slug.'_tblinvoicepaymentrecords as pr', 'pr.invoiceid', '=', 'c.id')
            ->leftJoin($slug.'_tblcredits as cr', 'cr.invoice_id', '=', 'c.id')
            ->select(['c.*',  $db->raw('COALESCE(SUM(pr.amount), 0) as payment_records'),
                $db->raw('COALESCE(SUM(cr.amount), 0) as credit_records'),        $db->raw("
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
                WHEN 3 THEN 'indigo'
                WHEN 4 THEN 'red'
                ELSE 'gray'
            END as status_color
        ")])
            ->where('clientid', $customerId)
            ->whereIn('status', [
                InvoiceStatus::UNPAID->value,
                InvoiceStatus::PARTIALLY_PAID->value,
            ])->groupBy('c.id')
            ->limit(500)->get();

        return $invoices;
    }

    protected function getTargetInvoice(int $invoiceId)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        $invoice = $db->table($slug.'_tblinvoices as c')
            ->leftJoin($slug.'_tblinvoicepaymentrecords as pr', 'pr.invoiceid', '=', 'c.id')
            ->leftJoin($slug.'_tblcredits as cr', 'cr.invoice_id', '=', 'c.id')
            ->select(['c.*',  $db->raw('COALESCE(SUM(pr.amount), 0) as payment_records'),
                $db->raw('COALESCE(SUM(cr.amount), 0) as credit_records'),
            ])
            ->where('c.id', $invoiceId)
            ->groupBy('c.id')
            ->first();

        return $invoice;
    }

    protected function applyCredit(int $creditId, array $payload)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $credit_note = $this->retrieveCreditNoteFromPerfex($creditId);

        $remaining_credits = $credit_note->total - ($credit_note->refunded_amount + $credit_note->credited_amount);

        $target_amount = $payload['amount'];

        if ($remaining_credits < $target_amount ?? 0) {
            // remaining credits is low
            return 2;
        }

        $invoice = $this->getTargetInvoice($payload['selected_invoice']);

        $creditable_amount = $invoice->total - ($invoice->payment_records + $invoice->credit_records);

        $deducted_amounts = $remaining_credits - $target_amount;

        /**
         * If the invoice remaining amount is lesser than the target amount or the input amount
         * set the  target amount equal to the remaining amounts
         */
        if ($target_amount >= $creditable_amount) {
            $target_amount = $creditable_amount;
        }

        $data = [
            'invoice_id' => $payload['selected_invoice'],
            'credit_id' => $creditId,
            'date' => Date::now()->toDate(),
            'date_applied' => Date::now()->toDateTime(),
            'staff_id' => 1,
            'amount' => $target_amount,
        ];

        if ($db->table($slug.'_tblcredits')->insert($data)) {

            if ($deducted_amounts <= 0) {
                $this->setStatusCreditNote($creditId, 2);
            }

            $this->setStatusInvoice($payload['selected_invoice']);

            return 1;
        }

        return 0;
    }

    protected function getCreditedInvoiceRecords(int $creditId)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblcredits as c')
            ->join($slug.'_tblinvoices as in', 'in.id', '=', 'c.invoice_id')
            ->select(['in.*', 'c.amount as credited_amount', 'c.invoice_id'])
            ->where('c.credit_id', $creditId)
            ->paginate(20);
    }

    protected function getRefunds(int $creditId)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblcreditnote_refunds as c')
            ->where('c.credit_note_id', $creditId)
            ->limit(100)->get();
    }

    protected function applyRefund(int $creditId, array $payload)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        $credit_note = $this->retrieveCreditNoteFromPerfex($creditId);
        $remaining_amount = $credit_note->total - ($credit_note->credited_amount + $credit_note->refunded_amount);

        $target_amount = $payload['amount'] ?? 0;

        /**
         * if remaining amount is insufficient return 2
         */
        if ($remaining_amount < $target_amount) {
            return 2;
        }

        $payment_mode = $this->getPaymentMode($payload['mode']);

        $data = [
            'credit_note_id' => $creditId,
            'staff_id' => 1,
            'refunded_on' => Date::now()->toDate(),
            'payment_mode' => $payment_mode->name ?? '-',
            'note' => $payload['note'] ?? '-',
            'amount' => $target_amount,
            'created_at' => Date::now()->toDateTime(),
        ];

        $deducted_amounts = $remaining_amount - $target_amount;

        if ($db->table($slug.'_tblcreditnote_refunds')->insert($data)) {

            if ($deducted_amounts <= 0) {
                $this->setStatusCreditNote($creditId, 2);
            }

            return 1;
        }

        return 0;
    }
}
