<?php

namespace App\Http\Controllers\Services;

use App\Contracts\InvoiceContract;
use App\Contracts\NavContract;
use App\Enums\RecurringFrequency;
use App\Helpers\CustomerDbHelper;
use App\Helpers\DbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Helpers\InvoiceDbHelper;
use App\Helpers\TaxDbHelper;
use App\Models\User;
use App\Models\VatReport;
use App\Services\EconomicService;
use Cache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Str;

class InvoiceService implements InvoiceContract
{
    //
    use CustomerDbHelper,DbHelper,ExpenseDbHelper,InvoiceDbHelper,TaxDbHelper;

    public function store(array $inputs, User $user, NavContract $navService, $isApi = false)
    {
        if ($isApi) {
            $customer = $this->retrieveCustomerFromPerfexName($inputs['company_name'] ?? null, $inputs['vat'] ?? null, $user->slug);

            if (! $customer) {
                return ['success' => false, 'message' => 'Customer Not Found'];
            }

            $payment_mode = $this->getPaymentModeName($inputs['payment_mode'], $user->slug);

            if (! $payment_mode) {
                $this->createPaymentMode([
                    'name' => $inputs['payment_mode'],
                    'description' => $inputs['payment_mode'] ?? '',
                    'selected_by_default' => $validated['is_default'] ?? 0,
                ], $user->slug);

                $payment_mode = $this->getPaymentModeName($inputs['payment_mode'], $user->slug);

            }

        } else {
            $customer = $this->retrieveCustomerFromPerfex($inputs['customer_id']);
            if (! $customer) {
                return ['success' => false, 'message' => __('invoice.costumer_not_found'), 'header' => 'customer_id'];
            }

            $payment_mode = $this->getPaymentMode($inputs['payment_mode']);
            if (! $payment_mode) {

                return ['success' => false, 'message' => __('invoice.payment_not_valid'), 'header' => 'payment_mode'];

            }
        }

        $items = [];
        $subtotalValue = 0.0;
        $totalValue = 0.0;

        $subtotal = number_format($subtotalValue, 2, '.', '');
        // $invoiceNumber = $this->nextInvoiceNumber($crmConfig);
        $invoiceNumber = $this->getNextInvoiceNumber($user->slug);

        // $currencyId = $this->customerCurrencyId($customer) ?? $crmConfig['currency_id'];
        $currencyId = $customer->default_currency;

        $payload = [
            'clientid' => $customer->userid,
            'number' => $invoiceNumber,
            'date' => $inputs['invoice_date'],
            'currency' => $currencyId,
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'clientnote' => $payment_mode->id,
            'prefix' => 'INV-',
            'formatted_number' => 'INV-'.str_pad($invoiceNumber, 6, '0', STR_PAD_LEFT),
            'datecreated' => now(),
            'number_format' => 1,
            'hash' => md5(
                Str::uuid()->toString().now()->format('YmdHisv')),
            'billing_street' => $inputs['billing_street'],
            'addedfrom' => 1,
            'adjustment' => 0.00,
            'adminnote' => $inputs['note'] ?? '',
            'allowed_payment_modes' => 'a:2:{i:0;s:6:"paypal";i:1;s:6:"stripe";}',
            'sale_agent' => config('app.perfex.client_id'),
        ];

        if (! empty($inputs['billing_city'])) {
            $payload['billing_city'] = $inputs['billing_city'];
        }

        if (! empty($inputs['billing_state'])) {
            $payload['billing_state'] = $inputs['billing_state'];
        }

        if (! empty($inputs['billing_zip'])) {
            $payload['billing_zip'] = $inputs['billing_zip'];
        }

        if (! empty($inputs['billing_country'])) {
            $payload['billing_country'] = $inputs['billing_country'];
        }

        if (! empty($inputs['due_date'])) {
            $payload['duedate'] = $inputs['due_date'] ?? $inputs['invoice_date'];
        }

        if (! empty($inputs['include_shipping'])) {
            $payload['include_shipping'] = true;
            $payload['show_shipping_on_invoice'] = true;

            if (! empty($inputs['shipping_street'])) {
                $payload['shipping_street'] = $inputs['shipping_street'];
            }
            if (! empty($inputs['shipping_city'])) {
                $payload['shipping_city'] = $inputs['shipping_city'];
            }
            if (! empty($inputs['shipping_state'])) {
                $payload['shipping_state'] = $inputs['shipping_state'];
            }
            if (! empty($inputs['shipping_zip'])) {
                $payload['shipping_zip'] = $inputs['shipping_zip'];
            }
            if (! empty($inputs['shipping_country'])) {
                $payload['shipping_country'] = $inputs['shipping_country'];
            }
        }

        $invoice = $this->createNewInvoice($payload, $user->slug);
        $total_tax = 0;

        if (! $user->tax_on) {
            $payload['tax_on'] = null;
        }

        if ($invoice) {
            $index = 1;

            foreach ($inputs['items'] as $item) {
                $qty = (float) $item['qty'];
                $rate = (float) $item['rate'];
                $tax = $this->getTax((int) ($item['tax_id'] ?? 0), $user->slug);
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

            $this->insertItemToInvoice($invoice, $items, $user->slug);
            $total_payload = [
                'subtotal' => $subtotalValue,
                'total' => $totalValue,
                'total_tax' => $total_tax,

            ];
            $this->modifySubTotal($invoice, $total_payload, $user->slug);

            $quarter = ceil(now()->month / 3);
            $year = now()->year;

            $date_reported = Carbon::parse($inputs['invoice_date'])->format('Y-m-d');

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
                $navService->saveToNav($payload, $items);

            }
            // decrement on success
            if (! $user->is_pro && ! $user->is_admin) {
                $user->decrement('usage_limit');
            }

            if (! empty($inputs['recurring'])) {
                switch ($inputs['recurring_type']) {
                    case RecurringFrequency::DAILY->value:
                        $result = $this->addIntervalToInvoice($invoice, $inputs['recurring_interval'], 'day', $user->slug);
                        break;
                    case RecurringFrequency::WEEKLY->value:
                        $result = $this->addIntervalToInvoice($invoice, $inputs['recurring_interval'], 'week', $user->slug);
                        break;
                    case RecurringFrequency::MONTHLY->value:
                        $result = $this->addIntervalToInvoice($invoice, $inputs['recurring_interval'], 'month', $user->slug);
                        break;
                    case RecurringFrequency::YEARLY->value:
                        $result = $this->addIntervalToInvoice($invoice, $inputs['recurring_interval'], 'year', $user->slug);
                        break;

                    default:
                }
            }

            return ['success' => true, 'message' => '', 'invoiceId' => $invoice];

        }

    }

    public function setInvoiceNumber(User $user, $number)
    {
        return $this->setNextInvoiceNumberDb($user->slug, $number);
    }

    public function setInvoicePrefix(User $user, $prefix)
    {
        return $this->setInvoicePrefixDb($user->slug, $prefix);
    }

    public function getOptions(User $user)
    {
        $invoiceNumber = $this->getNextInvoiceNumber($user->slug);
        $invoicePrefix = $this->getInvoicePrefixDb($user->slug);

        return ['invoice_number' => $invoiceNumber, 'invoice_prefix' => $invoicePrefix];
    }

    public function economicStore($validated, $user)
    {

        $service = EconomicService::fromUser($user);

        // Fetch customer to get currency and name
        $customerResponse = $service->getCustomer((int) $validated['customer_id']);
        if (! $customerResponse->successful()) {
            return ['success' => 0, 'msg' => 'Customer not found in e-conomic.'];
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
            return ['success' => 0, 'msg' => 'E-conomic requires at least one product in your catalog before you can create an invoice. Please add a product in e-conomic first.'];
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

            return ['success' => 0, 'msg' => $this->formatEconomicErrors($draftResponse->json())];
        }

        $draft = $draftResponse->json();

        // Book the invoice if requested
        if (! empty($validated['book_invoice'])) {
            $bookResponse = $service->bookInvoice($draft['draftInvoiceNumber']);
            if (! $bookResponse->successful()) {
                return ['success' => 0,
                    'msg' => 'Draft invoice created in e-conomic (booking failed: '.($bookResponse->json('message') ?? $bookResponse->status()).').'];
            }
        }

        if (! $user->is_pro && ! $user->is_admin) {
            $user->decrement('usage_limit');
        }

        return ['success' => 1, 'msg' => __('invoice.success_created')];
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

    private function yearDateRange(User $user): array
    {
        $options = $this->initYearOptions($user);
        $yearRanges = $options['yearRanges'];
        $year = $options['year'];

        if (isset($yearRanges['year'])) {
            return $yearRanges['year'];
        }
        $y = (int) ($year ?: now()->year);

        return ["{$y}-01-01", "{$y}-12-31"];
    }

    private function initYearOptions(User $user): array
    {
        $yearOptions = [];
        $yearRanges = [];
        $year = '';

        if ($user->hasEconomic()) {
            $service = EconomicService::fromUser(Auth::user());
            if ($service) {
                $years = $service->listAccountingYears();
                foreach ($years as $y) {
                    $yearOptions[] = $y['year'];
                    $yearRanges[$y['year']] = [$y['fromDate'], $y['toDate']];
                }
                $current = $service->getCurrentAccountingYear();
                $year = $current['year'] ?? ($yearOptions[0] ?? (string) now()->year);

                return ['yearOptions' => $yearOptions, 'yearRanges' => $yearRanges, 'year' => $year];
            }
        }

        $currentYear = (int) now()->year;
        for ($y = $currentYear; $y >= $currentYear - 4; $y--) {
            $yearOptions[] = (string) $y;
            $yearRanges[(string) $y] = ["{$y}-01-01", "{$y}-12-31"];
        }
        $year = (string) $currentYear;

        return ['yearOptions' => $yearOptions, 'yearRanges' => $yearRanges, 'year' => $year];

    }

    public function fetchAllEconomicInvoices($type, $year, User $user, $pageSize = 10): array
    {
        $service = EconomicService::fromUser($user);

        if (! $service) {
            return [];
        }

        $cacheKey = 'eco_invoices_'.$user->id.'_'.$type.'_'.$year;

        // Return cached result if available (5 min TTL)
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $endpoint = match ($type) {
            'unpaid' => '/invoices/unpaid',
            'drafts' => '/invoices/drafts',
            default => '/invoices/booked',
        };
        [$start, $end] = $this->yearDateRange($user);
        $all = [];
        $skipPages = 0;

        try {
            do {
                $response = $service->get($endpoint, [
                    'skippages' => $skipPages,
                    'pagesize' => $pageSize,
                    'filter' => "date\$gte:{$start}\$and:date\$lte:{$end}",
                ]);

                if (! $response->successful()) {
                    $economicError = 'E-conomic API error: '.$response->status();
                    break;
                }

                $data = $response->json();
                $collection = $data['collection'] ?? [];
                $all = array_merge($all, $collection);
                $skipPages++;
                $hasMore = ! empty($data['pagination']['nextPage']) && count($collection) === $pageSize;
            } while ($hasMore);

            // Separate credit notes (negative netAmount) from invoices (positive)
            $creditNotes = array_filter($all, fn ($inv) => ($inv['netAmount'] ?? 0) < 0);
            $invoices = array_filter($all, fn ($inv) => ($inv['netAmount'] ?? 0) > 0);

            // Index positive invoices by number for matching
            $invoicesByNumber = [];
            foreach ($invoices as $inv) {
                $invoicesByNumber[(int) ($inv['bookedInvoiceNumber'] ?? 0)] = $inv;
            }

            // e-conomic credit notes don't carry an explicit back-reference, so we
            // infer the link: for each credit note find the highest-numbered positive
            // invoice that (a) has the same customer, (b) has the same absolute net
            // amount, and (c) has not already been matched to another credit note.
            $creditedInvoiceNumbers = [];
            foreach ($creditNotes as $cn) {
                $cnNum = (int) ($cn['bookedInvoiceNumber'] ?? 0);
                $custNum = $cn['customer']['customerNumber'] ?? 0;
                $absNet = round(abs((float) ($cn['netAmount'] ?? 0)), 2);

                $bestMatch = null;
                foreach ($invoicesByNumber as $num => $inv) {
                    if ($num >= $cnNum) {
                        continue;
                    }
                    if (($inv['customer']['customerNumber'] ?? 0) != $custNum) {
                        continue;
                    }
                    if (round((float) ($inv['netAmount'] ?? 0), 2) != $absNet) {
                        continue;
                    }
                    if (isset($creditedInvoiceNumbers[$num])) {
                        continue;
                    }
                    if ($bestMatch === null || $num > $bestMatch) {
                        $bestMatch = $num;
                    }
                }

                if ($bestMatch !== null) {
                    $creditedInvoiceNumbers[$bestMatch] = true;
                }
            }

            // Annotate each invoice with status
            $invoices = array_map(function ($inv) use ($creditedInvoiceNumbers) {
                $invoiceNumber = (int) ($inv['bookedInvoiceNumber'] ?? 0);
                $remainder = (float) ($inv['remainder'] ?? -1);
                $isCredited = isset($creditedInvoiceNumbers[$invoiceNumber]);

                $inv['_status'] = $isCredited ? 'credited' : ($remainder === 0.0 ? 'paid' : 'open');

                return $inv;
            }, $invoices);

            $result = array_values($invoices);
            Cache::put($cacheKey, $result, 300); // cache 5 minutes

            return $result;

        } catch (\Throwable) {

            return [];
        }
    }
}
