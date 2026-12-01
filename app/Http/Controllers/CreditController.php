<?php

namespace App\Http\Controllers;

use App\Helpers\CreditNoteDbHelper;
use App\Helpers\CustomerDbHelper;
use App\Helpers\EmailHelper;
use App\Helpers\InvoiceDbHelper;
use App\Helpers\TaxDbHelper;
use App\Models\CompanyDetail;
use App\Models\InvoiceCredited;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CreditController extends Controller
{
    //
    use CreditNoteDbHelper;
    use CustomerDbHelper;
    use EmailHelper;
    use InvoiceDbHelper;
    use TaxDbHelper;

    public function index(Request $request, $locale)
    {
        return view('credits.index');
    }

    public function view_credit(Request $request, $invoice, $credit, $locale)
    {
        return view('credits.view');
    }

    public function show(Request $request, $locale, $credit)
    {
        $slug = Session::get('tenant.slug');

        $invoice_credit = InvoiceCredited::where('tenant_slug', $slug)->where('credit_note_id', $credit)->first();
        if (
            ! $invoice_credit
        ) {
            abort(404);
        }

        $credit_note = $this->retrieveCreditNoteFromPerfex($credit);

        if (! $credit_note) {
            abort(404);
        }

        $invoice = $this->retrieveInvoiceFromPerfex($invoice_credit->invoice_id);

        $customer = $this->retrieveCustomerFromPerfex($credit_note->clientid);
        $seller = Auth::user();
        $country_seller = $this->retrieveCountry($seller->country);
        $country_customer = $this->retrieveCountry($customer->country);

        $company_detail_customer = CompanyDetail::where('tenant_id', '=', $customer->userid)
            ->where('slug', '=', $slug)->first();

        $items = $this->getCreditNoteItems($credit_note->id);
        $currency = $this->getCurrencyCredit($credit_note->currency);

        $invoices = $this->getUnpaidInvoiceCredit($credit_note->clientid);
        $credits = $this->getCreditedInvoiceRecords($credit);

        $refunds = $this->getRefunds($credit);

        $remaining_credits = $credit_note->total - ($credit_note->refunded_amount + $credit_note->credited_amount);
        $paymentModes = $this->getPaymentModes();

        return view('credits.view', compact(['credit_note', 'customer', 'seller', 'country_customer',
            'country_seller', 'company_detail_customer', 'items', 'currency', 'invoices', 'remaining_credits', 'credits', 'paymentModes', 'refunds', 'invoice']));
    }

    public function store(Request $request, $locale)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer'],
            'payment_mode' => ['required', 'integer'],

            'date' => ['required', 'date'],
            'billing_street' => ['required', 'string', 'max:255'],
            'billing_city' => ['nullable', 'string', 'max:255'],
            'billing_state' => ['nullable', 'string', 'max:255'],
            'billing_zip' => ['nullable', 'string', 'max:50'],
            'billing_country' => ['nullable', 'string', 'max:50'],
            'include_shipping' => ['nullable', 'boolean'],
            'shipping_street' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['nullable', 'string', 'max:255'],
            'shipping_state' => ['nullable', 'string', 'max:255'],
            'shipping_zip' => ['nullable', 'string', 'max:50'],
            'shipping_country' => ['nullable', 'string', 'max:50'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.tax_id' => ['nullable', 'integer'],
        ]);

        $customer = $this->retrieveCustomerFromPerfex($validated['customer_id']);
        if (! $customer) {
            return back()
                ->withErrors(['customer_id' => __('invoice.costumer_not_found')])
                ->withInput();
        }

        $payment_mode = $this->getPaymentMode($validated['payment_mode']);
        if (! $payment_mode) {
            return back()
                ->withErrors(['payment_mode' => __('invoice.payment_not_valid')])
                ->withInput();
        }

        $items = [];
        $subtotalValue = 0.0;
        $totalValue = 0.0;

        $subtotal = number_format($subtotalValue, 2, '.', '');
        // $invoiceNumber = $this->nextInvoiceNumber($crmConfig);
        $creditNumber = $this->getNextCreditNumber();

        // $currencyId = $this->customerCurrencyId($customer) ?? $crmConfig['currency_id'];
        $currencyId = $customer->default_currency;

        $payload = [
            'clientid' => $customer->userid,
            'number' => $creditNumber,
            'date' => $validated['date'],
            'currency' => $currencyId,
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'clientnote' => $payment_mode->id,
            'prefix' => 'CN-',
            'formatted_number' => 'CN-'.str_pad($creditNumber, 6, '0', STR_PAD_LEFT),
            'datecreated' => now(),
            'number_format' => 1,

            'billing_street' => $validated['billing_street'],
            'addedfrom' => 1,
            'adjustment' => 0.00,
            'adminnote' => '',
        ];

        if (! empty($validated['billing_city'])) {
            $payload['billing_city'] = $validated['billing_city'];
        }

        if (! empty($validated['billing_state'])) {
            $payload['billing_state'] = $validated['billing_state'];
        }

        if (! empty($validated['billing_zip'])) {
            $payload['billing_zip'] = $validated['billing_zip'];
        }

        if (! empty($validated['billing_country'])) {
            $payload['billing_country'] = $validated['billing_country'];
        }

        if (! empty($validated['include_shipping'])) {
            $payload['include_shipping'] = true;
            $payload['show_shipping_on_invoice'] = true;

            if (! empty($validated['shipping_street'])) {
                $payload['shipping_street'] = $validated['shipping_street'];
            }
            if (! empty($validated['shipping_city'])) {
                $payload['shipping_city'] = $validated['shipping_city'];
            }
            if (! empty($validated['shipping_state'])) {
                $payload['shipping_state'] = $validated['shipping_state'];
            }
            if (! empty($validated['shipping_zip'])) {
                $payload['shipping_zip'] = $validated['shipping_zip'];
            }
            if (! empty($validated['shipping_country'])) {
                $payload['shipping_country'] = $validated['shipping_country'];
            }
        }

        $invoice = $this->createNewCreditNote($payload);
        $total_tax = 0;
        if ($invoice) {
            $index = 1;

            foreach ($validated['items'] as $item) {
                $qty = (float) $item['qty'];
                $rate = (float) $item['rate'];
                $tax = $this->getTax((int) ($item['tax_id'] ?? 0));
                $final = $rate;
                if ($tax) {
                    $final = $rate + ($rate * ($tax->taxrate / 100));
                    $total_tax += ($rate * ($tax->taxrate / 100) * $qty);
                }

                $subtotalValue += $qty * $rate;
                $totalValue += $qty * $final;
                $items[] = [
                    'description' => $item['description'],
                    'long_description' => $item['description'],
                    'qty' => number_format($qty, 2, '.', ''),
                    'rate' => number_format($rate, 2, '.', ''),
                    'rel_type' => 'invoice',
                    'rel_id' => $invoice,
                    'item_order' => $index++,
                    'tax' => $tax,
                ];
            }

            $this->insertItemToCredit($invoice, $items);
            $total_payload = [
                'subtotal' => $subtotalValue,
                'total' => $totalValue,
                'total_tax' => $total_tax,

            ];
            $this->modifySubTotalNotes($invoice, $total_payload);

            $this->applyRefund($invoice, [
                'amount' => $totalValue,
                'mode' => $payment_mode->id,
                'note' => 'Refund for credit note #'.$creditNumber,
            ]);
        }

        return redirect()
            ->route('credits.index', ['locale' => app()->getLocale()])
            ->with('status', __('credits.credits_created'));
    }

    public function update(Request $request, $locale, $credit)
    {
        $slug = Session::get('tenant.slug');

        $validated = $request->validate([
            'amount' => ['required', 'numeric'],
            'selected_invoice' => ['nullable', 'integer'],

        ]);
        $status = $this->applyCredit($credit, $validated);

        if ($status == 0) {
            return redirect()->route('credits.show', ['local' => app()->getLocale(), 'credit' => $credit])
                ->with('error', __('http_messages.unable_to_credit_note'));
        }

        if ($status == 2) {
            return redirect()->route('credits.show', ['local' => app()->getLocale(), 'credit' => $credit])
                ->with('error', __('http_messages.unsufficient_amount'));
        }

        return redirect()->route('credits.show', ['local' => app()->getLocale(), 'credit' => $credit])
            ->with('success', __('http_messages.credit_note_credited'));

    }

    public function refund(Request $request, $locale, $credit)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric'],
            'mode' => ['required', 'integer'],
            'note' => ['nullable', 'string'],
        ]);

        $status = $this->applyRefund($credit, $validated);

        if ($status == 0) {
            return redirect()->route('credits.show', ['local' => app()->getLocale(), 'credit' => $credit])
                ->with('error', __('http_messages.refund_failed'));
        }

        if ($status == 2) {
            return redirect()->route('credits.show', ['local' => app()->getLocale(), 'credit' => $credit])
                ->with('error', __('http_messages.refund_unsufficient_funds'));
        }

        return redirect()->route('credits.show', ['local' => app()->getLocale(), 'credit' => $credit])
            ->with('success', __('http_messages.refund_success'));
    }

    public function create(Request $request, $locale)
    {
        $customers = $this->retrieveCustomersFromPerfex(100);
        $creditNumber = $this->getNextCreditNumber();
        $taxes = $this->getTaxes(0, true);
        $currencies = $this->retrieveCurrencies();
        $paymentModes = $this->getPaymentModes();

        if (empty($paymentModes)) {
            return redirect()->route('modes.create', ['locale' => app()->getLocale()])
                ->with('error', __('invoice.payment_mode'));
        }

        return view('credits.create', [
            'customers' => $customers,
            'creditNumber' => $creditNumber,
            'taxes' => $taxes,
            'currencies' => $currencies,
            'paymentModes' => $paymentModes,
        ]);
    }

    public function redirect_to_credit(Request $request, $locale, $invoice)
    {
        $slug = Session::get('tenant.slug');

        $credit = InvoiceCredited::where('tenant_slug', $slug)->where('invoice_id', $invoice)->first();

        return redirect()->route('credits.show', ['local' => app()->getLocale(), 'credit' => $credit->credit_note_id]);
    }

    public function show_pdf(Request $request, $locale, $credit)
    {
        $slug = Session::get('tenant.slug');

        $invoice_credit = InvoiceCredited::where('tenant_slug', $slug)->where('credit_note_id', $credit)->first();
        if (
            ! $invoice_credit
        ) {
            abort(404);
        }

        $credit_note = $this->retrieveCreditNoteFromPerfex($credit);

        if (! $credit_note) {
            abort(404);
        }

        $invoice = $this->retrieveInvoiceFromPerfex($invoice_credit->invoice_id);

        $customer = $this->retrieveCustomerFromPerfex($credit_note->clientid);
        $seller = Auth::user();
        $country_seller = $this->retrieveCountry($seller->country);
        $country_customer = $this->retrieveCountry($customer->country);

        $company_detail_customer = CompanyDetail::where('tenant_id', '=', $customer->userid)
            ->where('slug', '=', $slug)->first();

        $items = $this->getCreditNoteItems($credit_note->id);
        $currency = $this->getCurrencyCredit($credit_note->currency);

        $invoices = $this->getUnpaidInvoiceCredit($credit_note->clientid);
        $credits = $this->getCreditedInvoiceRecords($credit);

        $refunds = $this->getRefunds($credit);

        $remaining_credits = $credit_note->total - ($credit_note->refunded_amount + $credit_note->credited_amount);
        $paymentModes = $this->getPaymentModes();

        $pdf = Pdf::loadView('credit-pdf', compact(['credit_note', 'customer', 'seller', 'country_customer',
            'country_seller', 'company_detail_customer', 'items', 'currency', 'invoices', 'remaining_credits', 'credits', 'paymentModes', 'refunds', 'invoice']));

        // 8. Stream the PDF
        return $pdf->stream("credit_note-{$credit_note->id}.pdf");
    }
}
