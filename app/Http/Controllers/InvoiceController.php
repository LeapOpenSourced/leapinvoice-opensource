<?php

namespace App\Http\Controllers;

use App\Contracts\InvoiceContract;
use App\Contracts\NavContract;
use App\Enums\Itemables;
use App\Enums\RecurringFrequency;
use App\Exports\InvoicesExport;
use App\Helpers\CreditNoteDbHelper;
use App\Helpers\CurrencyRateHelper;
use App\Helpers\CustomerDbHelper;
use App\Helpers\EmailHelper;
use App\Helpers\InvoiceDbHelper;
use App\Helpers\TaxDbHelper;
use App\Models\AnalyticsPageview;
use App\Models\CompanyDetail;
use App\Models\ExpenseAttachmentLink;
use App\Models\InvoiceCredited;
use App\Models\NavInvoice;
use App\Models\PendingInvoiceRequest;
use App\Models\User;
use App\Models\VatReport;
use App\Services\EconomicNormalizer;
use App\Services\EconomicService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Session;

class InvoiceController extends Controller
{
    use CreditNoteDbHelper;
    use CurrencyRateHelper;
    use CustomerDbHelper;
    use EmailHelper;
    use InvoiceDbHelper;
    use TaxDbHelper;

    public NavContract $navService;

    public InvoiceContract $invoiceService;

    public function __construct(NavContract $navContract, InvoiceContract $invoiceContract)
    {
        $this->navService = $navContract;
        $this->invoiceService = $invoiceContract;
    }

    public function index($locale)
    {
        // $crmConfig = $this->crmBaseConfig();
        $invoices = $this->retrieveInvoicesFromPerfex(15);
        $error = null;

        return view('invoices.index', [
            'invoices' => $invoices,
            'error' => $error,
        ]);
    }

    public function create($locale)
    {
        $user = Auth::user();

        if ($user->hasEconomic()) {
            return $this->economicCreate($user);
        }

        if (! $this->hasCustomers()) {
            return redirect()
                ->route('customers.create')
                ->with('info', __('http_messages.please_create_customer'));
        }

        if (! $this->hasPaymentModes()) {
            return redirect()
                ->route('modes.create')
                ->with('info', __('http_messages.please_create_payment_mode'));
        }

        $customers = $this->retrieveCustomersFromPerfex(100);
        $invoiceNumber = $this->getNextInvoiceNumber();
        $taxes = $this->getTaxes(0, true);
        $currencies = $this->retrieveCurrencies();
        $paymentModes = $this->getPaymentModes();

        if (empty($paymentModes)) {
            return redirect()->route('modes.create', ['locale' => app()->getLocale()])
                ->with('error', __('invoice.payment_mode'));
        }

        return view('invoices.create', [
            'customers' => $customers,
            'invoiceNumber' => $invoiceNumber,
            'taxes' => $taxes,
            'currencies' => $currencies,
            'paymentModes' => $paymentModes,
        ]);
    }

    private function economicCreate($user)
    {
        $service = EconomicService::fromUser($user);

        try {
            // Fetch customers from e-conomic (up to 100)
            $customersRaw = $service->getCustomers(0, 100)->json('collection') ?? [];
            $customers = collect($customersRaw)->map(fn ($c) => EconomicNormalizer::customer($c));

            if ($customers->isEmpty()) {
                return redirect()
                    ->route('customers.create', ['locale' => app()->getLocale()])
                    ->with('info', __('http_messages.please_create_customer'));
            }

            // Fetch payment terms from e-conomic
            $termsRaw = $service->getPaymentTermsList()->json('collection') ?? [];
            $paymentModes = collect($termsRaw)->map(fn ($t) => EconomicNormalizer::paymentTerm($t));

            if ($paymentModes->isEmpty()) {
                return back()->withErrors(['crm' => 'No payment terms found in e-conomic. Please configure payment terms first.']);
            }

            // Fetch first available layout
            $layoutNumber = 1;
            $layouts = $service->getLayouts()->json('collection') ?? [];
            if (! empty($layouts)) {
                $layoutNumber = $layouts[0]['layoutNumber'];
            }

            // Fetch all VAT zones (Domestic / EU / Abroad …) for the dropdown
            $vatZones = $service->getVatZones()->json('collection') ?? [];
            $vatZoneNumber = ! empty($vatZones) ? $vatZones[0]['vatZoneNumber'] : 1;

            // Fetch products for per-line dropdown
            $products = $service->getProducts(0, 1000)->json('collection') ?? [];

            // Build currency objects from unique customer currencies for JS
            $currencies = $customers->pluck('default_currency')
                ->unique()
                ->map(fn ($code) => EconomicNormalizer::currency($code))
                ->values();

            return view('invoices.economic-create', [
                'customers' => $customers,
                'paymentModes' => $paymentModes,
                'currencies' => $currencies,
                'layoutNumber' => $layoutNumber,
                'vatZoneNumber' => $vatZoneNumber,
                'vatZones' => $vatZones,
                'products' => $products,
            ]);
        } catch (\Throwable $e) {
            return back()->withErrors(['crm' => 'Could not connect to e-conomic: '.$e->getMessage()]);
        }
    }

    public function store(Request $request, $locale)
    {
        $user = Auth::user();

        if ($user->hasEconomic()) {
            return $this->economicStore($request, $user);
        }

        $validated = $request->validate([
            'customer_id' => ['required', 'integer'],
            'payment_mode' => ['required', 'integer'],
            'note' => ['nullable', 'string'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:invoice_date'],
            'billing_street' => ['nullable', 'string', 'max:255'],
            'billing_city' => ['nullable', 'string', 'max:255'],
            'billing_state' => ['nullable', 'string', 'max:255'],
            'billing_zip' => ['nullable', 'string', 'max:50'],
            'billing_country' => ['nullable', 'string', 'max:50'],
            'include_shipping' => ['nullable', 'boolean'],
            'recurring' => ['nullable', 'boolean'],
            'recurring_interval' => ['required', 'integer', 'min:1'],
            'recurring_type' => ['required', 'in:daily,weekly,monthly,yearly'],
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
        $invoiceNumber = $this->getNextInvoiceNumber();

        // $currencyId = $this->customerCurrencyId($customer) ?? $crmConfig['currency_id'];
        $currencyId = $customer->default_currency;

        $prefix = $this->invoiceService->getOptions($user)['invoice_prefix'] ?? 'INV-';

        $currencyRates = $this->getCurrencyRates($currencyId, true);

        $payload = [
            'clientid' => $customer->userid,
            'number' => $invoiceNumber,
            'date' => $validated['invoice_date'],
            'currency' => $currencyId,
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'clientnote' => $payment_mode->id,
            'prefix' => $prefix,
            'formatted_number' => $prefix.str_pad($invoiceNumber, 6, '0', STR_PAD_LEFT),
            'datecreated' => now(),
            'number_format' => 1,
            'hash' => md5(
                Str::uuid()->toString().now()->format('YmdHisv')),
            'billing_street' => $validated['billing_street'],
            'addedfrom' => 1,
            'adjustment' => 0.00,
            // use token column for currency rates since its not being used in perfex
            'token' => json_encode($currencyRates),
            'adminnote' => $validated['note'] ?? '',
            'allowed_payment_modes' => 'a:2:{i:0;s:6:"paypal";i:1;s:6:"stripe";}',
            'sale_agent' => config('app.perfex.client_id'),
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

        if (! empty($validated['due_date'])) {
            $payload['duedate'] = $validated['due_date'] ?? $validated['invoice_date'];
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

        $invoice = $this->createNewInvoice($payload);
        $total_tax = 0;

        if (! Auth::user()->tax_on) {
            $payload['tax_on'] = null;
        }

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

            $this->insertItemToInvoice($invoice, $items);
            $total_payload = [
                'subtotal' => $subtotalValue,
                'total' => $totalValue,
                'total_tax' => $total_tax,

            ];
            $this->modifySubTotal($invoice, $total_payload);

            $user = Auth::user(); // or $invoice->user_id if different
            $quarter = ceil(now()->month / 3);
            $year = now()->year;

            $date_reported = Carbon::parse($validated['invoice_date'])->format('Y-m-d');

            $vatReport = VatReport::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'year' => $year,
                    'quarter' => $quarter,
                    'date_reported' => $date_reported,
                ],
                [
                    'currency' => $user->default_currency,
                ]
            );

            $vatReport->vat_collected += $total_tax;
            $vatReport->save();

            $payload['invoice_id'] = $invoice;

            // only works for hungary
            if ($user->country === 100) {
                $this->navService->saveToNav($payload, $items);

            }
            // decrement on success
            if (! $user->is_pro && ! $user->is_admin) {
                $user->decrement('usage_limit');
            }

            if (! empty($validated['recurring'])) {
                switch ($validated['recurring_type']) {
                    case RecurringFrequency::DAILY->value:
                        $result = $this->addIntervalToInvoice($invoice, $validated['recurring_interval'], 'day');
                        break;
                    case RecurringFrequency::WEEKLY->value:
                        $result = $this->addIntervalToInvoice($invoice, $validated['recurring_interval'], 'week');
                        break;
                    case RecurringFrequency::MONTHLY->value:
                        $result = $this->addIntervalToInvoice($invoice, $validated['recurring_interval'], 'month');
                        break;
                    case RecurringFrequency::YEARLY->value:
                        $result = $this->addIntervalToInvoice($invoice, $validated['recurring_interval'], 'year');
                        break;

                    default:
                }
            }

            $userId = Auth::id();
            if (! AnalyticsPageview::where('user_id', $userId)->where('funnel_stage', 'first_action')->exists()) {
                AnalyticsPageview::recordFunnelStage($request, 'first_action', $userId);
            }
        }

        return redirect()
            ->route('invoices.index', ['locale' => app()->getLocale()])
            ->with('status', __('invoice.success_created'));
    }

    private function economicStore(Request $request, $user)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer'],
            'payment_mode' => ['required', 'integer'],
            'note' => ['nullable', 'string', 'max:1000'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:invoice_date'],
            'billing_street' => ['required', 'string', 'max:255'],
            'billing_city' => ['nullable', 'string', 'max:255'],
            'billing_zip' => ['nullable', 'string', 'max:50'],
            'billing_country' => ['nullable', 'string', 'max:50'],
            'layout_number' => ['required', 'integer'],
            'vat_zone_number' => ['required', 'integer'],
            'book_invoice' => ['nullable', 'boolean'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:2500'],
            'items.*.qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
            'items.*.product_number' => ['nullable', 'string', 'max:25'],
        ]);

        $service = EconomicService::fromUser($user);

        // Fetch customer to get currency and name
        $customerResponse = $service->getCustomer((int) $validated['customer_id']);
        if (! $customerResponse->successful()) {
            return back()
                ->withErrors(['customer_id' => 'Customer not found in e-conomic.'])
                ->withInput();
        }
        $customerData = $customerResponse->json();

        // e-conomic requires a product on each line and a unit to normalize amounts.
        // Fetch the first available product + unit; fall back with a helpful error if none exist.
        $unitNumber = null;
        $productNumber = null;

        $unitsResponse = $service->getUnits();
        if ($unitsResponse->successful()) {
            $units = $unitsResponse->json('collection') ?? [];
            if (! empty($units)) {
                $unitNumber = $units[0]['unitNumber'];
            }
        }

        $productsResponse = $service->getProducts(0, 1);
        if ($productsResponse->successful()) {
            $products = $productsResponse->json('collection') ?? [];
            if (! empty($products)) {
                $productNumber = $products[0]['productNumber'];
            }
        }

        if ($productNumber === null) {
            return back()
                ->withErrors(['crm' => 'E-conomic requires at least one product in your catalog before you can create an invoice. Please add a product in e-conomic first.'])
                ->withInput();
        }

        $lines = [];
        foreach ($validated['items'] as $index => $item) {
            // Allow user-picked product per line; fall back to first product
            $lineProduct = ! empty($item['product_number']) ? $item['product_number'] : $productNumber;

            $line = [
                'lineNumber' => $index + 1,
                'sortKey' => $index + 1,
                'description' => $item['description'],
                'quantity' => (float) $item['qty'],
                'unitNetPrice' => (float) $item['rate'],
                'product' => ['productNumber' => (string) $lineProduct],
            ];
            if ($unitNumber !== null) {
                $line['unit'] = ['unitNumber' => $unitNumber];
            }
            $lines[] = $line;
        }

        // VAT zone comes from the form (user-selected); fall back to customer's, then form default
        $vatZone = (int) $validated['vat_zone_number'];
        $customerPaymentTerm = $customerData['paymentTerms']['paymentTermsNumber'] ?? (int) $validated['payment_mode'];
        $customerLayout = $customerData['layout']['layoutNumber'] ?? (int) $validated['layout_number'];

        $payload = [
            'date' => $validated['invoice_date'],
            'currency' => $customerData['currency'] ?? 'DKK',
            'customer' => ['customerNumber' => (int) $validated['customer_id']],
            'paymentTerms' => ['paymentTermsNumber' => $customerPaymentTerm],
            'recipient' => array_filter([
                'name' => $customerData['name'],
                'address' => $validated['billing_street'],
                'city' => $validated['billing_city'] ?? null,
                'zip' => $validated['billing_zip'] ?? null,
                'country' => $validated['billing_country'] ?? null,
                'vatZone' => ['vatZoneNumber' => $vatZone],
            ], fn ($v) => $v !== null && $v !== ''),
            'layout' => ['layoutNumber' => $customerLayout],
            'lines' => $lines,
        ];

        if (! empty($validated['due_date'])) {
            $payload['dueDate'] = $validated['due_date'];
        }

        if (! empty($validated['note'])) {
            $payload['notes'] = ['textLine1' => $validated['note']];
        }

        $draftResponse = $service->createDraftInvoice($payload);

        if (! $draftResponse->successful()) {
            // Log full payload + response so we can see what e-conomic rejects
            \Log::warning('E-conomic draft invoice rejected', [
                'status' => $draftResponse->status(),
                'response' => $draftResponse->json() ?? $draftResponse->body(),
                'payload' => $payload,
            ]);

            return back()
                ->withErrors(['crm' => $this->formatEconomicErrors($draftResponse->json())])
                ->withInput();
        }

        $draft = $draftResponse->json();

        // Book the invoice if requested
        if (! empty($validated['book_invoice'])) {
            $bookResponse = $service->bookInvoice($draft['draftInvoiceNumber']);
            if (! $bookResponse->successful()) {
                return redirect()
                    ->route('invoices.index', ['locale' => app()->getLocale()])
                    ->with('status', 'Draft invoice created in e-conomic (booking failed: '.($bookResponse->json('message') ?? $bookResponse->status()).').');
            }
        }

        if (! $user->is_pro && ! $user->is_admin) {
            $user->decrement('usage_limit');
        }

        return redirect()
            ->route('invoices.index', ['locale' => app()->getLocale()])
            ->with('status', __('invoice.success_created'));
    }

    /**
     * Expand an e-conomic API error response into a human-readable string
     * listing each field-level validation problem.
     */
    private function formatEconomicErrors($json): string
    {
        if (! is_array($json)) {
            return 'E-conomic returned an unexpected response.';
        }

        $top = $json['message'] ?? 'Validation failed.';
        $messages = [];

        // E-conomic returns: { errors: { fieldName: { errors: [{message, developerHint}] } } }
        $errors = $json['errors'] ?? [];
        if (is_array($errors)) {
            $this->collectEconomicFieldErrors($errors, $messages);
        }

        if (empty($messages)) {
            return 'E-conomic: '.$top;
        }

        return 'E-conomic: '.$top.' — '.implode('; ', $messages);
    }

    private function collectEconomicFieldErrors(array $node, array &$messages, string $path = ''): void
    {
        foreach ($node as $key => $value) {
            $currentPath = $path === '' ? (string) $key : "{$path}.{$key}";

            if (! is_array($value)) {
                continue;
            }

            // Direct error leaf: { errors: [ { errorMessage|message, ... } ] }
            if (isset($value['errors']) && is_array($value['errors'])) {
                foreach ($value['errors'] as $err) {
                    if (! is_array($err)) {
                        continue;
                    }
                    $msg = $err['errorMessage'] ?? $err['message'] ?? $err['developerHint'] ?? 'invalid';
                    // Skip e-conomic's internal serialization-limit noise
                    if (str_contains($msg, 'Over 9 levels deep')) {
                        continue;
                    }
                    $messages[] = "{$currentPath}: {$msg}";
                }
            }

            // Array items leaf: { items: [ { arrayIndex, fieldA: {errors:[]}, ... } ] }
            if (isset($value['items']) && is_array($value['items'])) {
                foreach ($value['items'] as $item) {
                    if (! is_array($item)) {
                        continue;
                    }
                    $idx = $item['arrayIndex'] ?? '?';
                    $itemPath = "{$currentPath}[{$idx}]";
                    foreach ($item as $fieldKey => $fieldValue) {
                        if ($fieldKey === 'arrayIndex' || ! is_array($fieldValue)) {
                            continue;
                        }
                        $this->collectEconomicFieldErrors([$fieldKey => $fieldValue], $messages, $itemPath);
                    }
                }
            }

            // Recurse into anything else that might contain errors
            foreach ($value as $k => $v) {
                if ($k === 'errors' || $k === 'items' || ! is_array($v)) {
                    continue;
                }
                $this->collectEconomicFieldErrors([$k => $v], $messages, $currentPath);
            }
        }
    }

    public function markPaid(Request $request, $locale, int $invoiceId)
    {

        $validated = $request->validate([
            'paid_date' => 'required|date',
            'amount_pay' => 'required|numeric|min:0',
            'payment_method' => 'nullable|integer',
            'note' => 'nullable|string',

        ]);
        $slug = session()->get('tenant.slug');

        $this->markInvoiceAsPaidInPerfex($invoiceId, $validated, $request->payment_method);
        $invoice = $this->retrieveInvoiceFromPerfex($invoiceId);
        $clientId = $invoice->clientid;

        $client = CompanyDetail::where('tenant_id', '=', $clientId)->where('slug', '=', $slug)->first();
        if (! $client) {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('status', __('invoice.mark_as_paid'));
        }
        $encryptedSlug = Crypt::encryptString(session()->get('tenant.slug'));

        $fields = [
            'invoice_amount_with_currency' => $invoice->total.' '.$invoice->currency_symbol,
            'invoice_number' => $invoice->formatted_number,
            'invoice_date' => Carbon::parse($invoice->datecreated)->format('d/m-Y'),
            'invoice_due_date' => Carbon::parse($invoice->duedate)->format('d/m-Y'),
            'invoice_link' => URL::temporarySignedRoute(
                'invoices.customer.pdf', // your route name
                now()->addDays(30),       // expiration date/time
                [
                    'invoice' => $invoiceId,
                    'owner' => Auth::user()->id,
                    'slug' => $encryptedSlug,
                    'locale' => app()->getLocale(),
                ]
            ),
        ];

        $result = $this->triggerEmailPaid(
            $fields,
            $invoice->client_name ?? 'Valued Customer',
            $client->email,
            $invoiceId
        );

        if (! isset($result['id'])) {
            $responseError = $result['message'] ?? 'Failed to email invoice.';

            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('error-email', $responseError);

        }

        session()->flash('status', __('invoice.mark_as_paid_email'));

        return redirect()
            ->route('invoices.index', ['locale' => app()->getLocale()])
            ->with('status', __('invoice.mark_as_paid'));
    }

    public function downloadEconomicPdf($locale, int $number)
    {
        $user = Auth::user();

        if (! $user->hasEconomic()) {
            abort(403);
        }

        $service = EconomicService::fromUser($user);
        $response = $service->get("/invoices/booked/{$number}/pdf");

        if (! $response->successful()) {
            abort(404, 'PDF not found in e-conomic.');
        }

        return response($response->body(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"invoice-{$number}.pdf\"",
        ]);
    }

    public function downloadPdf($locale, int $invoiceId)
    {
        $data = $this->retrieveInvoiceFromPerfex($invoiceId);
        $owner = Auth::user();
        $customer = $this->retrieveCustomerFromPerfex($data->clientid);
        $owner_country = $this->retrieveCountry($owner->country);

          $logo = null;

        if ($owner->company_logo) {
            $logoPath = storage_path('app/public/'.$owner->company_logo);

            if (file_exists($logoPath)) {
                $mime = mime_content_type($logoPath);
                $logo = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($logoPath));
            }
        }

        $seller = [
            'name' => $owner->business_name,
            'address' => (string) ($owner->business_address ?? ''),
            'custom_fields' => [
                'vat' => (string) ($owner->identification ?? ''),
                'city' => (string) ($owner->business_city ?? ''),
                'zip' => (string) ($owner->business_postal_code ?? ''),
                'country' => (string) ($owner_country->long_name ?? $owner->business_country ?? ''),
                'phone' => (string) ($owner->business_phone ?? ''),
            ],
            'logo' => $logo,
        ];

        $buyer = [
            'name' => (string) ($customer->company ?? data_get($data, 'deleted_customer_name', 'Customer')),
            'address' => (string) ($customer->address ?? data_get($data, 'billing_street', '')),
            'custom_fields' => [
                'vat' => (string) ($customer->vat ?? ''),
                'city' => (string) ($customer->city ?? ''),
                'zip' => (string) ($customer->zip ?? ''),
                'country' => (string) ($customer->country_name ?? ''),
            ],
        ];

        $items = [];
        foreach ($this->getInvoiceItems($invoiceId) as $item) {
            $items[] = [
                'name' => (string) data_get($item, 'description', 'Item'),
                'description' => (string) data_get($item, 'long_description', ''),
                'quantity' => (float) data_get($item, 'qty', 1),
                'pricePerUnit' => (float) data_get($item, 'rate', 0),
                'total' => ((float) data_get($item, 'qty', 1)) * ((float) data_get($item, 'rate', 0)),
                'taxrate' => (float) data_get($item, 'taxrate', 0),
                'units' => data_get($item, 'unit', null),
            ];
        }

        $date = Carbon::parse((string) data_get($data, 'date', now()->toDateString()));
        $dueDate = data_get($data, 'duedate');
        $payUntilDays = $dueDate ? $date->diffInDays(Carbon::parse((string) $dueDate), false) : 0;
        $payUntilDays = max(0, (int) $payUntilDays);

        $statusLabel = $this->invoiceStatusLabel((string) data_get($data, 'status', ''));

        $subtotal = collect($items)->sum(fn ($i) => $i['total']);
        $taxTotal = collect($items)->sum(fn ($i) => $i['total'] * $i['taxrate'] / 100);
        $total = $subtotal + $taxTotal;
        $paymentMode = $this->getPaymentMode($data->clientnote) ?? null;
        $pdf = Pdf::loadView('pdf', [
            'invoiceId' => $invoiceId,
            'invoice' => (object) [
                'series' => (string) data_get($data, 'prefix', 'INV-'),
                'sequence' => (int) data_get($data, 'number', 1),
                'date' => $date,
                'payUntilDays' => $payUntilDays,
                'status' => $statusLabel,
                'currencySymbol' => (string) data_get($data, 'currency_symbol', '$'),
                'currencyCode' => (string) data_get($data, 'currency_name', 'USD'),
                'items' => $items,
                'subtotal' => $subtotal,
                'tax' => $taxTotal,
                'total' => $total,
                'notes' => data_get($data, 'notes', null),
                'seller' => $seller,
                'buyer' => $buyer,
                'is_due' => $data->is_due,
                'logo' => $seller['logo'],
            ],
            'buyer' => $buyer,
            'seller' => $seller,
            'seller_vat' => $owner->identification,
            'buyer_vat' => $customer->vat,
            'currencySymbol' => (string) data_get($data, 'currency_symbol', '$'),
            'currencyCode' => (string) data_get($data, 'currency_name', 'USD'),
            'paymentMode' => $paymentMode,

        ]);

        // 8. Stream the PDF
        return $pdf->stream("invoice-{$invoiceId}.pdf");
    }

    public function downloadPdfCustomer($locale, int $invoiceId, User $owner, string $slug)
    {

        $slug = Crypt::decryptString($slug);

        $data = $this->retrieveInvoiceFromPerfex($invoiceId, temp_slug: $slug);
        $customer = $this->retrieveCustomerFromPerfex($data->clientid, temp_slug: $slug);
        $owner_country = $this->retrieveCountry($owner->country);

        $logo = null;

        if ($owner->company_logo) {
            $logoPath = storage_path('app/public/'.$owner->company_logo);

            if (file_exists($logoPath)) {
                $mime = mime_content_type($logoPath);
                $logo = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($logoPath));
            }
        }

        $seller = [
            'name' => $owner->business_name,
            'address' => (string) ($owner->business_address ?? ''),
            'custom_fields' => [
                'vat' => (string) ($owner->identification ?? ''),
                'city' => (string) ($owner->business_city ?? ''),
                'zip' => (string) ($owner->business_postal_code ?? ''),
                'country' => (string) ($owner_country->long_name ?? $owner->business_country ?? ''),
                'phone' => (string) ($owner->business_phone ?? ''),
            ],
            'logo' => $logo
        ];

        $buyer = [
            'name' => (string) ($customer->company ?? data_get($data, 'deleted_customer_name', 'Customer')),
            'address' => (string) ($customer->address ?? data_get($data, 'billing_street', '')),
            'custom_fields' => [
                'vat' => (string) ($customer->vat ?? ''),
                'city' => (string) ($customer->city ?? ''),
                'zip' => (string) ($customer->zip ?? ''),
                'country' => (string) ($customer->country_name ?? ''),
            ],
        ];

        $items = [];
        foreach ($this->getInvoiceItems($invoiceId, temp_slug: $slug) as $item) {
            $items[] = [
                'name' => (string) data_get($item, 'description', 'Item'),
                'description' => (string) data_get($item, 'long_description', ''),
                'quantity' => (float) data_get($item, 'qty', 1),
                'pricePerUnit' => (float) data_get($item, 'rate', 0),
                'total' => ((float) data_get($item, 'qty', 1)) * ((float) data_get($item, 'rate', 0)),
                'taxrate' => (float) data_get($item, 'taxrate', 0),
                'units' => data_get($item, 'unit', null),
            ];
        }

        $date = Carbon::parse((string) data_get($data, 'date', now()->toDateString()));
        $dueDate = data_get($data, 'duedate');
        $payUntilDays = $dueDate ? $date->diffInDays(Carbon::parse((string) $dueDate), false) : 0;
        $payUntilDays = max(0, (int) $payUntilDays);

        $statusLabel = $this->invoiceStatusLabel((string) data_get($data, 'status', ''));

        $subtotal = collect($items)->sum(fn ($i) => $i['total']);
        $taxTotal = collect($items)->sum(fn ($i) => $i['total'] * $i['taxrate'] / 100);
        $total = $subtotal + $taxTotal;
        $paymentMode = $this->getPaymentMode($data->clientnote, temp_slug: $slug) ?? null;
        $pdf = Pdf::loadView('pdf', [
            'invoiceId' => $invoiceId,
            'invoice' => (object) [
                'series' => (string) data_get($data, 'prefix', 'INV-'),
                'sequence' => (int) data_get($data, 'number', 1),
                'date' => $date,
                'payUntilDays' => $payUntilDays,
                'status' => $statusLabel,
                'currencySymbol' => (string) data_get($data, 'currency_symbol', '$'),
                'currencyCode' => (string) data_get($data, 'currency_name', 'USD'),
                'items' => $items,
                'subtotal' => $subtotal,
                'tax' => $taxTotal,
                'total' => $total,
                'notes' => data_get($data, 'notes', null),
                'seller' => $seller,
                'buyer' => $buyer,
                'is_due' => $data->is_due,
                'logo' => $seller['logo'],
            ],
            'buyer' => $buyer,
            'seller' => $seller,
            'seller_vat' => $owner->identification,
            'buyer_vat' => $customer->vat,
            'currencySymbol' => (string) data_get($data, 'currency_symbol', '$'),
            'currencyCode' => (string) data_get($data, 'currency_name', 'USD'),
            'paymentMode' => $paymentMode,

        ]);

        // 8. Stream the PDF
        return $pdf->stream("invoice-{$invoiceId}.pdf");
    }

    public function downloadPdfCustomerView($locale, int $expense)
    {

        $slug = Session::get('tenant.slug');
        $expenseAttachhed = ExpenseAttachmentLink::where('expense_id', $expense)->where('slug', $slug)->first();
        $owner = User::find($expenseAttachhed->owner_id);
        $invoiceId = $expenseAttachhed->invoice_id;
        $data = $this->retrieveInvoiceFromPerfex($invoiceId, temp_slug: $expenseAttachhed->sender_slug);
        $customer = $this->retrieveCustomerFromPerfex($data->clientid, temp_slug: $expenseAttachhed->sender_slug);
        $owner_country = $this->retrieveCountry($owner->country);

        $seller = [
            'name' => $owner->business_name,
            'address' => (string) ($owner->business_address ?? ''),
            'custom_fields' => [
                'vat' => (string) ($owner->identification ?? ''),
                'city' => (string) ($owner->business_city ?? ''),
                'zip' => (string) ($owner->business_postal_code ?? ''),
                'country' => (string) ($owner_country->long_name ?? $owner->business_country ?? ''),
                'phone' => (string) ($owner->business_phone ?? ''),
            ],
            'logo' => $owner->company_logo
                ? storage_path('app/public/'.$owner->company_logo)
                : null,
        ];

        $buyer = [
            'name' => (string) ($customer->company ?? data_get($data, 'deleted_customer_name', 'Customer')),
            'address' => (string) ($customer->address ?? data_get($data, 'billing_street', '')),
            'custom_fields' => [
                'vat' => (string) ($customer->vat ?? ''),
                'city' => (string) ($customer->city ?? ''),
                'zip' => (string) ($customer->zip ?? ''),
                'country' => (string) ($customer->country_name ?? ''),
            ],
        ];

        $items = [];
        foreach ($this->getInvoiceItems($invoiceId, temp_slug: $expenseAttachhed->sender_slug) as $item) {
            $items[] = [
                'name' => (string) data_get($item, 'description', 'Item'),
                'description' => (string) data_get($item, 'long_description', ''),
                'quantity' => (float) data_get($item, 'qty', 1),
                'pricePerUnit' => (float) data_get($item, 'rate', 0),
                'total' => ((float) data_get($item, 'qty', 1)) * ((float) data_get($item, 'rate', 0)),
                'taxrate' => (float) data_get($item, 'taxrate', 0),
                'units' => data_get($item, 'unit', null),
            ];
        }

        $date = Carbon::parse((string) data_get($data, 'date', now()->toDateString()));
        $dueDate = data_get($data, 'duedate');
        $payUntilDays = $dueDate ? $date->diffInDays(Carbon::parse((string) $dueDate), false) : 0;
        $payUntilDays = max(0, (int) $payUntilDays);

        $statusLabel = $this->invoiceStatusLabel((string) data_get($data, 'status', ''));

        $subtotal = collect($items)->sum(fn ($i) => $i['total']);
        $taxTotal = collect($items)->sum(fn ($i) => $i['total'] * $i['taxrate'] / 100);
        $total = $subtotal + $taxTotal;
        $paymentMode = $this->getPaymentMode($data->clientnote, temp_slug: $expenseAttachhed->sender_slug) ?? null;
        $pdf = Pdf::loadView('pdf', [
            'invoiceId' => $invoiceId,
            'invoice' => (object) [
                'series' => (string) data_get($data, 'prefix', 'INV-'),
                'sequence' => (int) data_get($data, 'number', 1),
                'date' => $date,
                'payUntilDays' => $payUntilDays,
                'status' => $statusLabel,
                'currencySymbol' => (string) data_get($data, 'currency_symbol', '$'),
                'currencyCode' => (string) data_get($data, 'currency_name', 'USD'),
                'items' => $items,
                'subtotal' => $subtotal,
                'tax' => $taxTotal,
                'total' => $total,
                'notes' => data_get($data, 'notes', null),
                'seller' => $seller,
                'buyer' => $buyer,
                'is_due' => $data->is_due,
                'logo' => $seller['logo'],
            ],
            'buyer' => $buyer,
            'seller' => $seller,
            'seller_vat' => $owner->identification,
            'buyer_vat' => $customer->vat,
            'currencySymbol' => (string) data_get($data, 'currency_symbol', '$'),
            'currencyCode' => (string) data_get($data, 'currency_name', 'USD'),
            'paymentMode' => $paymentMode,

        ]);

        // 8. Stream the PDF
        return $pdf->stream("invoice-{$invoiceId}.pdf");
    }

    private function invoiceStatusLabel(string $status): string
    {
        return match ($status) {
            '1' => 'Unpaid',
            '2' => 'Paid',
            '3' => 'Partially Paid',
            '4' => 'Overdue',
            '5' => 'Cancelled',
            '6' => 'Draft',
            default => $status !== '' ? $status : 'Unknown',
        };
    }

    public function view_invoice(Request $request, $locale, int $invoice)
    {
        $invoice_data = $this->retrieveInvoiceFromPerfex($invoice);
        $items = $this->getInvoiceItems($invoice);
        $taxes = $this->getTaxes(0, true);
        $currencies = $this->retrieveCurrencies();
        $currency = $this->getCurrencyInvoice($invoice_data->currency);

        $paymentModes = $this->getPaymentModes();
        $paymentRecords = $this->retrievePaymentRecords($invoice);

        $creditNotes = $this->retrieveCredits($invoice);
        if (empty($paymentModes)) {
            return redirect()->route('modes.create', ['locale' => app()->getLocale()])
                ->with('error', __('invoice.payment_mode'));
        }

        $paymentMode = $this->getPaymentMode($invoice_data->clientnote);

        return view('invoices.view', ['invoice' => $invoice_data,
            'items' => $items,
            'taxes' => $taxes,
            'currency' => $currency,
            'paymentRecords' => $paymentRecords,
            'creditNotes' => $creditNotes,
            'currencies' => $currencies,
            'paymentMode' => $paymentMode,
            'paymentModes' => $paymentModes]);
    }

    public function delete_invoice(Request $request, $locale, int $invoice)
    {
        // disable removal
        /*
        $status = $this->removeInvoice($invoice);

        if ($status) {

            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('status', 'Invoice Successfully removed.');
        }

        return redirect()
            ->route('invoices.index', ['locale' => app()->getLocale()])
            ->with('error', 'Error removing the invoice');*/
    }

    public function update(Request $request, $locale, int $invoice)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer'],
            'payment_mode' => ['required', 'integer'],
            'note' => ['nullable', 'string'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:invoice_date'],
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
        $invoiceNumber = $this->getNextInvoiceNumber();

        // $currencyId = $this->customerCurrencyId($customer) ?? $crmConfig['currency_id'];
        $currencyId = $customer->default_currency;

        $payload = [
            'clientid' => $customer->userid,
            'number' => $invoiceNumber,
            'date' => $validated['invoice_date'],
            'currency' => $currencyId,
            'subtotal' => $subtotal,
            'clientnote' => $payment_mode->id,
            'total' => $subtotal,
            'prefix' => 'INV-',
            'formatted_number' => 'INV-'.str_pad($invoiceNumber, 6, '0', STR_PAD_LEFT),
            'datecreated' => now(),
            'number_format' => 1,
            'hash' => md5(
                Str::uuid()->toString().now()->format('YmdHisv')),
            'billing_street' => $validated['billing_street'],
            'addedfrom' => 1,
            'adjustment' => 0.00,
            'adminnote' => $validated['note'] ?? '',
            'allowed_payment_modes' => 'a:2:{i:0;s:6:"paypal";i:1;s:6:"stripe";}',
            'sale_agent' => config('app.perfex.client_id'),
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

        if (! empty($validated['due_date'])) {
            $payload['duedate'] = $validated['due_date'] ?? $validated['invoice_date'];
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

        $invoice_data = $this->retrieveInvoiceFromPerfex($invoice);
        $old_total_tax = $invoice_data->total_tax ?? 0;

        if ($invoice) {
            $this->updateInvoice($invoice, $payload);

            // clear items first before inserting again
            $success = $this->clearItems($invoice);
            if (! $success) {
                return redirect()
                    ->route('invoices.index', ['locale' => app()->getLocale()])
                    ->with('error', __('invoice.payment_not_valid'));
            }
            $total_tax = 0;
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

            $this->insertItemToInvoice($invoice, $items);
            $total_payload = [
                'subtotal' => $subtotalValue,
                'total' => $totalValue,
                'total_tax' => $total_tax,

            ];
            $this->modifySubTotal($invoice, $total_payload);

            $invoiceDate = Carbon::parse($invoice_data->date); // convert string to Carbon instance

            $year = $invoiceDate->year;                          // e.g., 2026
            $quarter = ceil($invoiceDate->month / 3);            // 1–4
            $user = Auth::user(); // or auth()->user()

            $date_reported = $invoiceDate->format('Y-m-d');

            $vatReport = VatReport::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'year' => $year,
                    'quarter' => $quarter,
                    'date_reported' => $date_reported,
                ],
                [
                    'currency' => $user->default_currency,
                ]
            );

            // Remove old VAT first
            $vatReport->vat_collected -= $old_total_tax;

            // Add new VAT
            $vatReport->vat_collected += $total_tax;

            // Save
            $vatReport->save();

        }

        return redirect()
            ->route('invoices.index', ['locale' => app()->getLocale()])
            ->with('status', 'Invoice Successfully updated.');
    }

    public function export(Request $request, $locale)
    {
        $locale = app()->getLocale();
        $mil = time();

        return (new InvoicesExport)->download("invoices_{$locale}_{$mil}.xlsx");
    }

    public function to_credit_notes(Request $request, $locale, int $invoice)
    {
        $result = $this->creditInvoice($invoice);

        if (isset($result['error'])) {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('error', $result['error']);
        }

        return redirect()
            ->route('credits.index', ['locale' => app()->getLocale()])
            ->with('status', __('credits.credits_created'));
    }

    private function creditInvoice(int $invoice): array
    {
        $slug = Session::get('tenant.slug');
        $invoice_credited = InvoiceCredited::where('invoice_id', $invoice)->where('tenant_slug', $slug)->first();

        if ($invoice_credited) {
            return ['error' => __('credits.already_credited')];
        }

        $invoice_model = $this->retrieveInvoiceFromPerfex($invoice);
        $invoice_items = $this->getInvoiceItems($invoice);

        $subtotal = number_format($invoice_model->subtotal, 2, '.', '');
        $creditNumber = $this->getNextCreditNumber();

        $currencyId = $invoice_model->currency;
        $user = Auth::user();

        if ($user->country == 100) {
            $nav_invoice = NavInvoice::where('invoice_id', $invoice)->where('tenant_slug', $slug)->first();
            if (! $nav_invoice) {
                return ['error' => __('credits.invoice_need_nav')];
            }
        }

        $payload = [
            'clientid' => $invoice_model->clientid,
            'number' => $creditNumber,
            'date' => $invoice_model->date,
            'currency' => $currencyId,
            'subtotal' => $subtotal,
            'total' => $invoice_model->total,
            'clientnote' => $invoice_model->clientnote,
            'prefix' => 'CN-',
            'formatted_number' => 'CN-'.str_pad($creditNumber, 6, '0', STR_PAD_LEFT),
            'datecreated' => now(),
            'number_format' => 1,

            'billing_street' => $invoice_model->billing_street,
            'addedfrom' => 1,
            'adjustment' => 0.00,
            'adminnote' => '',

            'billing_city' => $invoice_model->billing_city,
            'billing_state' => $invoice_model->billing_state,
            'billing_zip' => $invoice_model->billing_zip,
            'billing_country' => $invoice_model->billing_country,
            'include_shipping' => $invoice_model->include_shipping,
            'show_shipping_on_credit_note' => $invoice_model->show_shipping_on_invoice,
            'shipping_street' => $invoice_model->shipping_street,
            'shipping_city' => $invoice_model->shipping_city,
            'shipping_state' => $invoice_model->shipping_state,
            'shipping_zip' => $invoice_model->shipping_zip,
            'shipping_country' => $invoice_model->shipping_country,
            'total_tax' => $invoice_model->total_tax,
            'reference_no' => $invoice_model->id,
        ];

        $credit_note_id = $this->createNewCreditNote($payload);

        if ($credit_note_id) {
            foreach ($invoice_items as $item) {

                $payload = [
                    'description' => $item->description,
                    'long_description' => $item->description,
                    'qty' => $item->qty,
                    'rate' => $item->rate,
                    'rel_type' => 'credit_note',
                    'rel_id' => $item->rel_id,
                    'item_order' => $item->item_order,
                    'tax' => null,
                ];

                $id = $this->insertItemToCreditGetId($credit_note_id, $payload);

                if ($item->itemid !== null) {
                    $tax = [
                        'taxrate' => $item->taxrate,
                        'taxname' => $item->taxname,
                    ];
                    $this->insertToTax($credit_note_id, $id, $tax);
                }
            }
            $this->applyCredit($credit_note_id, [
                'amount' => $invoice_model->total,
                'selected_invoice' => $invoice,
            ]);

            InvoiceCredited::create(['invoice_id' => $invoice, 'credit_note_id' => $credit_note_id, 'tenant_slug' => $slug])->save();

            if ($user->country === 100) {
                $credit_note = (array) $this->retrieveCreditNoteFromPerfex($credit_note_id);

                $this->navService->saveToNav((array) $credit_note, (array) $invoice_items, false, Itemables::CREDIT_NOTE, credit_id: $credit_note_id);

            }

            $user = Auth::user(); // or $invoice->user_id if different
            $quarter = ceil(now()->month / 3);
            $year = now()->year;

            $date_reported = Carbon::parse($invoice_model->date)->format('Y-m-d');

            $vatReport = VatReport::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'year' => $year,
                    'quarter' => $quarter,
                    'date_reported' => $date_reported,
                ],
                [
                    'currency' => $user->default_currency,
                ]
            );

            $vatReport->vat_collected -= $invoice_model->total_tax;
            $vatReport->save();

        }

        return ['success' => true];
    }

    public function bulk_credit(Request $request, $locale)
    {
        $ids = collect($request->input('invoice_ids', []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('error', __('invoice.bulk_no_selection'));
        }

        $success = 0;
        $failed = 0;

        foreach ($ids as $id) {
            $result = $this->creditInvoice($id);
            if (isset($result['success'])) {
                $success++;
            } else {
                $failed++;
            }
        }

        $message = __('invoice.bulk_credit_result', ['success' => $success, 'failed' => $failed]);

        return redirect()
            ->route($success > 0 ? 'credits.index' : 'invoices.index', ['locale' => app()->getLocale()])
            ->with($failed > 0 && $success === 0 ? 'error' : 'status', $message);
    }

    public function email_user(Request $request, $locale, int $invoice)
    {
        $result = $this->emailInvoiceOnce($invoice, $request->input('due'));

        if (isset($result['error'])) {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('error-email', $result['error']);
        }

        return redirect()
            ->route('invoices.index', ['locale' => app()->getLocale()])
            ->with('status', __('http_messages.invoice_emailed_success'));
    }

    public function bulk_email(Request $request, $locale)
    {
        $ids = collect($request->input('invoice_ids', []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('error', __('invoice.bulk_no_selection'));
        }

        $success = 0;
        $failed = 0;

        foreach ($ids as $id) {
            $invoiceRow = $this->retrieveInvoiceFromPerfex($id);
            $isDue = ($invoiceRow->is_due ?? 0) ? 1 : 0;
            $result = $this->emailInvoiceOnce($id, $isDue);
            if (isset($result['success'])) {
                $success++;
            } else {
                $failed++;
            }
        }

        $message = __('invoice.bulk_email_result', ['success' => $success, 'failed' => $failed]);

        return redirect()
            ->route('invoices.index', ['locale' => app()->getLocale()])
            ->with($failed > 0 && $success === 0 ? 'error-email' : 'status', $message);
    }

    private function emailInvoiceOnce(int $invoiceId, $is_due): array
    {
        $slug = Session::get('tenant.slug');

        $invoice = $this->retrieveInvoiceFromPerfex($invoiceId);
        $clientId = $invoice->clientid;

        $client = CompanyDetail::where('tenant_id', '=', $clientId)->where('slug', '=', $slug)->first();
        if (! $client) {
            return ['error' => __('http_messages.client_email_not_found')];
        }
        $encryptedSlug = Crypt::encryptString(session()->get('tenant.slug'));

        $fields = [
            'invoice_amount_with_currency' => $invoice->total.' '.$invoice->currency_symbol,
            'invoice_number' => $invoice->formatted_number,
            'invoice_date' => Carbon::parse($invoice->datecreated)->format('d/m-Y'),
            'invoice_due_date' => Carbon::parse($invoice->duedate)->format('d/m-Y'),
            'invoice_link' => URL::temporarySignedRoute(
                'invoices.customer.pdf', // your route name
                now()->addDays(30),       // expiration date/time
                [
                    'invoice' => $invoiceId,
                    'owner' => Auth::user()->id,
                    'slug' => $encryptedSlug,
                    'locale' => app()->getLocale(),
                ]
            ),
        ];

        $client_model = $this->retrieveCustomerFromPerfex($clientId);

        $normalize = fn ($value) => strtolower(
            preg_replace('/[^a-z0-9]/i', '', trim($value))
        );

        $company = $normalize($client_model->company);

        $users = User::where('business_postal_code', $client_model->zip)->whereNot('id', Auth::id())
            ->where('is_partner', '=', 0)
            ->orWhere('identification', $client_model->vat)
            ->limit(20)
            ->get()
            ->filter(function ($user) use ($company, $normalize) {

                $businessName = $normalize($user->business_name);
                similar_text($businessName, $company, $percent);
                $distance = levenshtein($businessName, $company);

                return $percent >= 80 || $distance <= 3;
            });

        if ($is_due === 1) {
            $result = $this->triggerEmailOverdue(
                $fields,
                $invoice->client_name ?? 'Valued Customer',
                $client->email,
                $invoiceId
            );
        } else {
            $result = $this->triggerEmail(
                $fields,
                $invoice->client_name ?? 'Valued Customer',
                $client->email,
                $invoiceId
            );
        }

        if (! isset($result['id'])) {
            return ['error' => $result['message'] ?? 'Failed to email invoice.'];
        }

        foreach ($users as $user) {
            $user_slug = $user->slug ?? null;
            $email = null;
            if ($user_slug != null) {
                $email = CompanyDetail::where('tenant_id', '=', $user->tenant_id)->pluck('email')->first();
                if ($email != $client->email && $email != null) {
                    if ($is_due === 1) {
                        $result = $this->triggerEmailOverdue(
                            $fields,
                            $invoice->client_name ?? 'Valued Customer',
                            $email,
                            $invoiceId
                        );
                    } else {
                        $result = $this->triggerEmail(
                            $fields,
                            $invoice->client_name ?? 'Valued Customer',
                            $email,
                            $invoiceId
                        );
                    }
                }

                PendingInvoiceRequest::updateOrCreate(
                    [
                        'from_user_id' => Auth::id(),
                        'invoice_id' => $invoiceId,
                        'slug' => $user_slug,

                    ],
                    [
                        'user_email' => $client->email,
                        'company_name' => $invoice->client_name ?? 'Valued Customer',
                        'note' => $invoice->adminnote ?? '',
                        'currency_name' => $invoice->currency_name ?? '',
                        'total' => $invoice->total ?? 0,
                        'total_tax' => $invoice->total_tax ?? 0,
                        'meta_data' => [
                            'is_due' => $is_due ? 'YES' : 'NO',
                            'invoice_link' => $fields['invoice_link'] ?? '',
                            'invoice_number' => $invoice->formatted_number ?? '',
                        ],
                        'is_approved' => false, // reset approval status on new request
                        'invoice_link' => $fields['invoice_link'] ?? '',
                        'is_due' => $is_due ? true : false,
                        'tenant_id' => $user->tenant_id,

                    ]
                );

            }

        }

        return ['success' => true];
    }

    public function sync_nav(Request $request, $locale, int $invoice)
    {
        $id = $invoice;
        $invoice = (array) $this->retrieveInvoiceFromPerfex($id);

        $invoice_items = $this->getInvoiceItems($id)->map(function ($item) use ($id) {
            return [
                'description' => $item->description,
                'long_description' => $item->long_description,
                'qty' => $item->qty,
                'rate' => $item->rate,
                'rel_type' => 'invoice',
                'rel_id' => $id,
                'item_order' => $item->item_order,
                'tax' => $item->taxrate ?? null,
            ];
        })->toArray();

        $status = $this->navService->saveToNav($invoice, $invoice_items);

        if ($status) {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('status', __('http_messages.success'));
        } else {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('error', __('http_messages.failed'));
        }
    }

    public function payment_reminders(Request $request, $locale)
    {

        $invoices = $this->retrieveInvoicesFromPerfexDue();

        // TODO
        return redirect()
            ->route('invoices.index', ['locale' => app()->getLocale()]);
    }

    public function duplicate(Request $request, $locale, int $invoice)
    {
        $validated = $request->validate([
            'due_date' => [
                'required',
                'date',
                'after_or_equal:'.now()->toDateString(),
            ],
        ]);
        $user = Auth::user();
        $invoice_model = $this->retrieveInvoiceFromPerfex($invoice);
        $invoice_items = $this->getInvoiceItems($invoice);
        $subtotal = number_format($invoice_model->subtotal, 2, '.', '');

        if (! $invoice_model) {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('error', __('http_messages.invoice_not_found'));
        }

        $currencyId = $invoice_model->currency;
        $user = Auth::user();

        $invoiceNumber = $this->getNextInvoiceNumber();

        $dateDiff = $invoice_model->date ? Carbon::parse($invoice_model->date)->diffInDays(Carbon::now()) : 0;
        $newDate = Carbon::now();
        $payload = [
            'clientid' => $invoice_model->clientid,
            'number' => $invoiceNumber,
            'date' => $newDate->format('Y-m-d'),
            'currency' => $currencyId,
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'clientnote' => $invoice_model->clientnote,
            'prefix' => 'INV-',
            'formatted_number' => 'INV-'.str_pad($invoiceNumber, 6, '0', STR_PAD_LEFT),
            'datecreated' => $newDate->format('Y-m-d'),
            'number_format' => 1,
            'hash' => md5(
                Str::uuid()->toString().now()->format('YmdHisv')
            ),
            'duedate' => $validated['due_date'] ?? $newDate->addDays($dateDiff)->format('Y-m-d'),
            'billing_street' => $invoice_model->billing_street,
            'addedfrom' => 1,
            'adjustment' => 0.00,
            'adminnote' => $invoice_model->adminnote,
            'allowed_payment_modes' => 'a:2:{i:0;s:6:"paypal";i:1;s:6:"stripe";}',
            'sale_agent' => config('app.perfex.client_id'),
        ];

        $newInvoice = $this->createNewInvoice($payload);
        $subtotalValue = 0.0;
        $totalValue = 0.0;
        $total_tax = 0.0;
        if ($newInvoice) {
            $index = 1;

            foreach ($invoice_items as $item) {
                $qty = (float) $item->qty;
                $rate = (float) $item->rate;
                $tax = $this->getTax((int) ($item->tax_id ?? 0));
                $final = $rate;
                if ($tax) {
                    $final = $rate + ($rate * ($tax->taxrate / 100));
                    $total_tax += ($rate * ($tax->taxrate / 100) * $qty);
                }

                $subtotalValue += $qty * $rate;
                $totalValue += $qty * $final;
                $items[] = [
                    'description' => $item->description,
                    'long_description' => $item->description,
                    'qty' => number_format($qty, 2, '.', ''),
                    'rate' => number_format($rate, 2, '.', ''),
                    'rel_type' => 'invoice',
                    'rel_id' => $newInvoice,
                    'item_order' => $index++,
                    'tax' => $tax,
                ];
            }

            $this->insertItemToInvoice($newInvoice, $items);
            $total_payload = [
                'subtotal' => $subtotalValue,
                'total' => $totalValue,
                'total_tax' => $total_tax,

            ];
            $this->modifySubTotal($newInvoice, $total_payload);

            $user = Auth::user(); // or $invoice->user_id if different
            $quarter = ceil(now()->month / 3);
            $year = now()->year;

            $date_reported = Carbon::parse(now())->format('Y-m-d');

            $vatReport = VatReport::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'year' => $year,
                    'quarter' => $quarter,
                    'date_reported' => $date_reported,
                ],
                [
                    'currency' => $user->default_currency,
                ]
            );

            $vatReport->vat_collected += $total_tax;
            $vatReport->save();

            $payload['invoice_id'] = $newInvoice;

            // only works for hungary
            if ($user->country === 100) {
                $this->navService->saveToNav($payload, $items);

            }
            // decrement on success
            if (! $user->is_pro && ! $user->is_admin) {
                $user->decrement('usage_limit');
            }

        }

        if ($newInvoice) {
            // decrement on success
            if (! $user->is_pro && ! $user->is_admin) {
                $user->decrement('usage_limit');
            }

            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('status', __('http_messages.invoice_duplicated_success'));
        } else {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('error', __('http_messages.invoice_duplicated_failed'));
        }

    }

    public function recurring(Request $request, $locale, int $invoice)
    {
        $validated = $request->validate([
            'recurring_interval' => ['required', 'integer', 'min:1'],
            'recurring_type' => ['required', 'in:daily,weekly,monthly,yearly'],
        ]);
        $invoice_model = $this->retrieveInvoiceFromPerfex($invoice);
        if (! $invoice_model) {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('error', __('http_messages.invoice_not_found'));
        }

        $result = 0;
        switch ($validated['recurring_type']) {
            case RecurringFrequency::DAILY->value:
                $result = $this->addIntervalToInvoice($invoice, $validated['recurring_interval'], 'day');
                break;
            case RecurringFrequency::WEEKLY->value:
                $result = $this->addIntervalToInvoice($invoice, $validated['recurring_interval'], 'week');
                break;
            case RecurringFrequency::MONTHLY->value:
                $result = $this->addIntervalToInvoice($invoice, $validated['recurring_interval'], 'month');
                break;
            case RecurringFrequency::YEARLY->value:
                $result = $this->addIntervalToInvoice($invoice, $validated['recurring_interval'], 'year');
                break;

            default:
        }

        return redirect()
            ->route('invoices.index', ['locale' => app()->getLocale()])
            ->with('status', __('http_messages.recurring_save'));

    }

    public function clear_recur(Request $request, $locale, int $invoice)
    {
        $invoice_model = $this->retrieveInvoiceFromPerfex($invoice);
        if (! $invoice_model) {
            return redirect()
                ->route('invoices.index', ['locale' => app()->getLocale()])
                ->with('error', __('http_messages.invoice_not_found'));
        }

        $this->clearIntervalToInvoice($invoice);

        return redirect()
            ->route('invoices.index', ['locale' => app()->getLocale()])
            ->with('status', __('http_messages.recurring_cleared'));
    }

    public function public_create(Request $request, $locale)
    {
        return view('public.create-invoice');
    }

    public function public_store(Request $request)
    {
        $validated = $request->validate([
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],

            'sender_details' => ['nullable', 'string', 'max:1000'],
            'billing_address' => ['nullable', 'string', 'max:1000'],

            'payment_mode' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:500'],
            'invoice_date' => ['nullable', 'date'],
            'invoice_number' => ['nullable', 'string', 'max:255'],
            'due_date' => ['nullable', 'date', 'after_or_equal:invoice_date'],

            'include_shipping' => ['nullable', 'boolean'],

            'recurring' => ['nullable', 'boolean'],
            'recurring_interval' => ['nullable', 'integer', 'min:1'],
            'recurring_type' => ['nullable', 'in:daily,weekly,monthly,yearly'],

            'shipping_address' => ['nullable', 'string', 'max:1000'],

            'currency' => ['nullable', 'string', 'max:3'],

            'items' => ['nullable', 'array', 'min:1'],
            'items.*.description' => ['nullable', 'string', 'max:500'],
            'items.*.qty' => ['nullable', 'numeric', 'min:0.01'],
            'items.*.rate' => ['nullable', 'numeric', 'min:0'],
            'items.*.tax_rate' => ['nullable', 'numeric', 'min:0'],
        ]);

        // Handle logo upload
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('invoices/logos', 'public');
        }

        // Parse seller and buyer details from text areas
        $seller = $validated['sender_details'] ?? null;
        $buyer = $validated['billing_address'] ?? null;

        // Calculate totals from items
        $subtotal = 0;
        $taxTotal = 0;
        $total = 0;

        if (! empty($validated['items']) && is_array($validated['items'])) {
            foreach ($validated['items'] as $item) {
                $qty = (float) ($item['qty'] ?? 0);
                $rate = (float) ($item['rate'] ?? 0);
                $taxRate = (float) ($item['tax_rate'] ?? 0);

                // Calculate line total before tax
                $lineTotal = $qty * $rate;
                $subtotal += $lineTotal;

                // Calculate tax for this item
                $itemTax = $lineTotal * ($taxRate / 100);
                $taxTotal += $itemTax;
            }
        }

        // Calculate final total
        $total = $subtotal + $taxTotal;

        // Prepare shipping address if included
        $shippingAddress = null;
        if ($validated['include_shipping'] ?? false) {
            $shippingAddress = $validated['shipping_address'] ?? null;
        }

        // Set default dates
        $invoiceDate = $validated['invoice_date'] ? Carbon::parse($validated['invoice_date']) : now();
        $dueDate = $validated['due_date'] ? Carbon::parse($validated['due_date']) : $invoiceDate->copy()->addDays(30);

        // Determine status based on due date
        $status = 'pending';
        if ($dueDate->isPast()) {
            $status = 'overdue';
        }

        // Prepare invoice data
        $invoiceData = (object) [
            'date' => $invoiceDate->format('Y-m-d'),
            'due_date' => $dueDate->format('Y-m-d'),
            'invoice_number' => $validated['invoice_number'] ?? '#'.uniqid(),
            'status' => $status,
            'currency' => $validated['currency'] ?? 'USD',
            'items' => $validated['items'] ?? [],
            'subtotal' => round($subtotal, 2),
            'tax' => round($taxTotal, 2),
            'total' => round($total, 2),
            'notes' => $validated['note'] ?? null,
            'seller' => $seller,
            'buyer' => $buyer,
            'payment_method' => $validated['payment_mode'] ?? null,
            'shipping_address' => $shippingAddress,
            'logo_path' => $logoPath,
            'is_recurring' => $validated['recurring'] ?? false,
            'recurring_type' => $validated['recurring_type'] ?? null,
            'recurring_interval' => $validated['recurring_interval'] ?? null,
        ];

        try {
            // Generate PDF
            $pdf = Pdf::loadView('public.pdf', [
                'invoiceNumber' => $invoiceData->invoice_number,
                'invoice' => $invoiceData,
                'buyer' => $buyer,
                'seller' => $seller,
                'shipping_address' => $shippingAddress,
            ]);

            // Generate PDF content
            $pdfContent = $pdf->output();

            // Delete logo file after PDF generation
            if ($logoPath && \Storage::disk('public')->exists($logoPath)) {
                \Storage::disk('public')->delete($logoPath);
            }

            // Return PDF as download
            return response()->streamDownload(
                fn () => print ($pdfContent),
                'Leapinvoice-'.$invoiceData->invoice_number.'.pdf',
                ['Content-Type' => 'application/pdf']
            );

        } catch (\Exception $e) {
            // Clean up logo if something goes wrong
            if ($logoPath && \Storage::disk('public')->exists($logoPath)) {
                \Storage::disk('public')->delete($logoPath);
            }

            return back()->withErrors(['error' => 'Failed to generate invoice: '.$e->getMessage()]);
        }
    }
}
