<?php

namespace App\Livewire;

use App\Contracts\NavContract;
use App\Helpers\CurrencyRateHelper;
use App\Helpers\CustomerDbHelper;
use App\Helpers\DashboardDbHelper;
use App\Helpers\EmailHelper;
use App\Helpers\ExpenseDbHelper;
use App\Helpers\InvoiceDbHelper;
use App\Livewire\Concerns\HasMonthYearFilter;
use App\Models\CompanyDetail;
use App\Models\InvoiceCredited;
use App\Models\InvoiceEmail;
use App\Models\NavInvoice;
use App\Models\PendingInvoiceRequest;
use App\Services\EconomicService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceLivewire extends Component
{
    use CurrencyRateHelper;
    use CustomerDbHelper;
    use DashboardDbHelper;
    use EmailHelper;
    use ExpenseDbHelper;
    use HasMonthYearFilter;
    use InvoiceDbHelper;
    use WithPagination;

    public $currencies;

    public $currency = 1;

    public bool $vatEnabled = false;

    public $totalInvoice = 0;

    public $totalInvoiceCount = 0;

    public $totalPaidInvoice = 0;

    public $totalVatCollected = 0;

    public $currency_model;

    public $payment_modes;

    public array $emailedInvoices = [];

    public $slug;

    public $defaultCurrency;

    public $requiredNav = false;

    public $navSet = false;

    protected NavContract $navService;

    public $search = '';

    public $withDues = false;

    public bool $showShareInvoices = false;

    public function openShareInvoices()
    {
        $this->showShareInvoices = true;
    }

    public function closeShareInvoices()
    {
        $this->showShareInvoices = false;
    }

    public function isEmailed($id): bool
    {
        return isset($this->emailedInvoices[$id]);
    }

    public function mount(NavContract $navContract)
    {
        $this->slug = session()->get('tenant.slug');
        $user = Auth::user();

        $this->navService = $navContract;

        // require nav invoice if from hungary, hungary is id 100
        if ($user->country == 100) {
            $this->requiredNav = true;
        }

        $this->defaultCurrency = $this->getCurrency($user->default_currency);

        $this->currency_model = $this->getCurrency($user->default_currency);
        $this->currency = $this->currency_model->id ?? 1;
        $this->payment_modes = $this->getPaymentModes();
        $this->emailedInvoices = InvoiceEmail::where('slug', $this->slug)->pluck('invoice_id')->flip()->toArray();

        $this->navSet = $user->nav != null ? true : false;
        $this->hasEconomic = $user->hasEconomic();
        $this->vatEnabled = (bool) $user->tax_on;

        $this->initYearOptions();

        if ($this->hasEconomic) {
            $this->source = 'economic';
            $this->economicTab = 'booked';
            $this->totalInvoiceCount = 0;
            $this->totalInvoice = '0.00';
            $this->totalVatCollected = '0.00';
            $this->totalPaidInvoice = '0.00';
        } else {
            [$start, $end] = $this->yearDateRange();
            $this->totalInvoiceCount = $this->getInvoicesCount($this->currency, null, null, $start, $end);
            $this->totalInvoice = $this->getTotalInvoice($this->currency, null, null, null, false, $start, $end);
            $this->totalVatCollected = $this->getTotalInvoiceVat($this->currency, null, (int) $this->year);
            $this->totalPaidInvoice = $this->getPaidInvoice($this->currency, null, null, null, $start, $end);
        }

        $userCurrencies = $user->currencies ?? [];

        $this->currencies = collect($this->getCurrencies())
            ->filter(
                fn ($c) => (int)
                in_array($c->name, $userCurrencies, true)
            )
            ->unique('id')
            ->values()
            ->all();
    }

    public function emailInvoice(int $invoiceId, $is_due)
    {
        $invoice = $this->retrieveInvoiceFromPerfex($invoiceId);
        $clientId = $invoice->clientid;

        $client = CompanyDetail::where('tenant_id', '=', $clientId)->where('slug', '=', $this->slug)->first();
        if (! $client) {
            session()->flash('error', __('http_messages.email_not_found'));

            return;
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

        if ($result['id'] === null) {
            $responseError = $result['message'] ?? 'Failed to email invoice.';
            session()->flash('status', $responseError);
        } else {
            PendingInvoiceRequest::updateOrCreate(
                [
                    'from_user_id' => Auth::id(),
                    'user_email' => $client->email,
                    'invoice_id' => $invoiceId,
                ],
                ['company_name' => $invoice->client_name ?? 'Valued Customer',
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
                    'slug' => $this->slug,
                ]
            );

            if (isset($result['success']) && $result['success']) {
                session()->flash('status', __('http_messages.invoice_emailed_success'));
            } else {
                // session()->flash('error', 'Failed to email invoice.'); TODO
                session()->flash('status', __('http_messages.invoice_emailed_success'));
            }
        }

    }

    public function emailInvoicePaid(int $invoiceId)
    {
        $invoice = $this->retrieveInvoiceFromPerfex($invoiceId);
        $clientId = $invoice->clientid;

        $client = CompanyDetail::where('tenant_id', '=', $clientId)->where('slug', '=', $this->slug)->first();
        if (! $client) {
            session()->flash('error', __('http_messages.email_not_found'));

            return;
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

        if (isset($result['success']) && $result['success']) {
            session()->flash('status', __('http_messages.marked_as_paid'));
        } else {
            // session()->flash('error', 'Failed to email invoice.'); TODO
            session()->flash('status', __('http_messages.marked_as_paid'));
        }

    }

    public function emailInvoiceReminder(int $invoiceId)
    {
        $invoice = $this->retrieveInvoiceFromPerfex($invoiceId);
        $clientId = $invoice->clientid;

        $client = CompanyDetail::where('tenant_id', '=', $clientId)->where('slug', '=', $this->slug)->first();
        if (! $client) {
            session()->flash('error', __('http_messages.email_not_found'));

            return;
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

        if (isset($result['success']) && $result['success']) {
            session()->flash('status', __('http_messages.marked_as_paid'));
        } else {
            // session()->flash('error', 'Failed to email invoice.'); TODO
            session()->flash('status', __('http_messages.marked_as_paid'));
        }

    }

    public function render(NavContract $navContract)
    {
        $this->navService = $navContract;

        if ($this->source === 'economic') {
            return $this->renderEconomic();
        }

        $this->withDues = $this->checkIfHaveInvoiceDue();

        [$start, $end] = $this->yearDateRange();
        $invoices = $this->retrieveInvoicesFromPerfex(15, $this->currency, $this->search, orderBy: $this->sortField, orderDirection: $this->sortDirection, startDate: $start, endDate: $end);

        $invoiceIds = $invoices->getCollection()->pluck('id')->toArray();

        $existingInvoiceIds = NavInvoice::whereIn('invoice_id', $invoiceIds)
            ->where('synced', true)
            ->where('tenant_slug', $this->slug)
            ->pluck('invoice_id')
            ->toArray();

        $creditedInvoices = InvoiceCredited::whereIn('invoice_id', $invoiceIds)
            ->where('tenant_slug', $this->slug)
            ->pluck('invoice_id')
            ->toArray();

        return view('livewire.invoice-livewire', [
            'nav_invoices' => $existingInvoiceIds,
            'credited_invoices' => $creditedInvoices,
            'invoices' => $invoices,
            'economicInvoices' => null,
            'totalPaidInvoice' => $this->totalPaidInvoice,
            'totalInvoice' => $this->totalInvoice,
            'totalVatCollected' => $this->totalVatCollected,
            'payment_modes' => $this->getPaymentModes(),
        ]);
    }

    private function renderEconomic()
    {
        $allInvoices = $this->fetchAllEconomicInvoices();

        // Sort latest first by invoice number descending
        $numKey = $this->economicTab === 'drafts' ? 'draftInvoiceNumber' : 'bookedInvoiceNumber';
        usort($allInvoices, fn ($a, $b) => ($b[$numKey] ?? 0) - ($a[$numKey] ?? 0));

        // Compute stats from ALL fetched invoices
        $totalGross = array_sum(array_column($allInvoices, 'grossAmount'));
        $totalVat = array_sum(array_column($allInvoices, 'vatAmount'));
        $totalCount = count($allInvoices);

        // Dominant currency for symbol display
        $currencyCodes = array_filter(array_column($allInvoices, 'currency'));
        if (! empty($currencyCodes)) {
            $freq = array_count_values($currencyCodes);
            arsort($freq);
            $dominantCurrency = array_key_first($freq);
        } else {
            $dominantCurrency = 'DKK';
        }

        $symbol = match ($dominantCurrency) {
            'DKK', 'SEK', 'NOK' => 'kr.',
            'EUR' => '€',
            'USD' => '$',
            'GBP' => '£',
            default => $dominantCurrency.' ',
        };

        $this->currency_model = (object) ['symbol' => $symbol, 'name' => $dominantCurrency, 'id' => 0];
        $this->totalInvoice = number_format($totalGross, 2, '.', ',');
        $this->totalVatCollected = number_format($totalVat, 2, '.', ',');
        $this->totalInvoiceCount = $totalCount;
        $this->totalPaidInvoice = $this->fetchEconomicPaidTotal($dominantCurrency);

        // Client-side pagination
        $lastPage = max(1, (int) ceil($totalCount / $this->economicPerPage));
        $this->economicPage = max(1, min($this->economicPage, $lastPage));
        $offset = ($this->economicPage - 1) * $this->economicPerPage;
        $pageSlice = array_slice($allInvoices, $offset, $this->economicPerPage);

        return view('livewire.invoice-livewire', [
            'nav_invoices' => [],
            'credited_invoices' => [],
            'invoices' => null,
            'economicInvoices' => $pageSlice,
            'economicTotal' => $totalCount,
            'economicLastPage' => $lastPage,
            'economicCurrentPage' => $this->economicPage,
            'totalPaidInvoice' => $this->totalPaidInvoice,
            'totalInvoice' => $this->totalInvoice,
            'totalVatCollected' => $this->totalVatCollected,
            'payment_modes' => [],
        ]);
    }

    private function fetchAllEconomicInvoices(): array
    {
        $this->economicError = null;
        $service = EconomicService::fromUser(Auth::user());

        if (! $service) {
            return [];
        }

        $cacheKey = 'eco_invoices_'.Auth::id().'_'.$this->economicTab.'_'.$this->year.'_'.$this->month;

        // Return cached result if available (5 min TTL)
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $endpoint = match ($this->economicTab) {
            'unpaid' => '/invoices/unpaid',
            'drafts' => '/invoices/drafts',
            default => '/invoices/booked',
        };
        [$start, $end] = $this->yearDateRange();
        $all = [];
        $skipPages = 0;
        $pageSize = 1000;

        try {
            do {
                $response = $service->get($endpoint, [
                    'skippages' => $skipPages,
                    'pagesize' => $pageSize,
                    'filter' => "date\$gte:{$start}\$and:date\$lte:{$end}",
                ]);

                if (! $response->successful()) {
                    $this->economicError = 'E-conomic API error: '.$response->status();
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
            $this->economicError = 'Failed to connect to e-conomic.';

            return [];
        }
    }

    private function fetchEconomicPaidTotal(string $currency): string
    {
        $cacheKey = 'eco_paid_'.Auth::id().'_'.$currency.'_'.$this->year.'_'.$this->month;
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $service = EconomicService::fromUser(Auth::user());
            if (! $service) {
                return '0.00';
            }

            [$start, $end] = $this->yearDateRange();
            $all = [];
            $skipPages = 0;

            do {
                $response = $service->get('/invoices/paid', [
                    'skippages' => $skipPages,
                    'pagesize' => 100,
                    'filter' => "date\$gte:{$start}\$and:date\$lte:{$end}",
                ]);
                if (! $response->successful()) {
                    break;
                }
                $data = $response->json();
                $collection = $data['collection'] ?? [];
                $all = array_merge($all, $collection);
                $skipPages++;
                $hasMore = ! empty($data['pagination']['nextPage']) && count($collection) === 100;
            } while ($hasMore);

            // Sum positive invoices in the same currency
            $total = array_sum(array_map(
                fn ($inv) => ($inv['currency'] ?? '') === $currency && ($inv['netAmount'] ?? 0) > 0
                    ? (float) ($inv['grossAmount'] ?? 0)
                    : 0.0,
                $all
            ));

            $result = number_format($total, 2, '.', ',');
            Cache::put($cacheKey, $result, 300);

            return $result;

        } catch (\Throwable) {
            return '0.00';
        }
    }

    public $sortField = 'datecreated';

    public $sortDirection = 'desc';

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatedCurrency($value)
    {
        $this->currency_model = $this->getCurrency($value);
        [$start, $end] = $this->yearDateRange();
        $this->totalVatCollected = $this->getTotalInvoiceVat($value, null, (int) $this->year);
        $this->totalPaidInvoice = $this->getPaidInvoice($value, null, null, null, $start, $end);

        $this->totalInvoiceCount = $this->getInvoicesCount($value, null, null, $start, $end);
        $this->totalInvoice = $this->getTotalInvoice($value, null, null, null, false, $start, $end);
        $this->resetPage();
    }

    // E-conomic
    public string $source = 'local';

    public string $economicTab = 'booked';

    public bool $hasEconomic = false;

    public $economicError = null;

    public int $economicPage = 1;

    private int $economicPerPage = 20;

    // Financial year filter
    public string $year = '';

    public array $yearOptions = [];

    public array $yearRanges = [];

    private function initYearOptions(): void
    {
        $this->yearOptions = [];
        $this->yearRanges = [];

        if ($this->hasEconomic) {
            $service = EconomicService::fromUser(Auth::user());
            if ($service) {
                $years = $service->listAccountingYears();
                foreach ($years as $y) {
                    $this->yearOptions[] = $y['year'];
                    $this->yearRanges[$y['year']] = [$y['fromDate'], $y['toDate']];
                }
                $current = $service->getCurrentAccountingYear();
                $this->year = $current['year'] ?? ($this->yearOptions[0] ?? (string) now()->year);

                return;
            }
        }

        $currentYear = (int) now()->year;
        for ($y = $currentYear; $y >= $currentYear - 4; $y--) {
            $this->yearOptions[] = (string) $y;
            $this->yearRanges[(string) $y] = ["{$y}-01-01", "{$y}-12-31"];
        }
        $this->year = (string) $currentYear;
    }

    private function yearDateRange(): array
    {
        return $this->monthYearDateRange($this->year, $this->yearRanges ?: null);
    }

    public function updatedYear(): void
    {
        $this->refreshDateFilteredTotals();
    }

    public function updatedMonth(): void
    {
        $this->refreshDateFilteredTotals();
    }

    private function refreshDateFilteredTotals(): void
    {
        $this->economicPage = 1;
        $this->resetPage();

        if (! $this->hasEconomic) {
            [$start, $end] = $this->yearDateRange();
            $this->totalInvoiceCount = $this->getInvoicesCount($this->currency, null, null, $start, $end);
            $this->totalInvoice = $this->getTotalInvoice($this->currency, null, null, null, false, $start, $end);
            $this->totalVatCollected = $this->getTotalInvoiceVat($this->currency, null, (int) $this->year);
            $this->totalPaidInvoice = $this->getPaidInvoice($this->currency, null, null, null, $start, $end);
        }
    }

    public function economicNextPage(): void
    {
        $this->economicPage++;
    }

    public function economicPrevPage(): void
    {
        if ($this->economicPage > 1) {
            $this->economicPage--;
        }
    }

    public function updatedEconomicTab(): void
    {
        $this->economicPage = 1;
    }

    public $syncStatus = []; // Livewire property to track per-invoice status

    public function syncToNav($id, NavContract $navContract)
    {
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

        $status = $navContract->saveToNav($invoice, $invoice_items);
        if ($status) {
            $this->syncStatus[$id] = __('http_messages.success');
        } else {
            $this->syncStatus[$id] = __('http_messages.failed');

        }

    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
}
