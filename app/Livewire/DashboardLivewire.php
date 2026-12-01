<?php

namespace App\Livewire;

use App\Helpers\DashboardDbHelper;
use App\Livewire\Concerns\HasMonthYearFilter;
use App\Services\EconomicService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class DashboardLivewire extends Component
{
    use DashboardDbHelper;
    use HasMonthYearFilter;

    public string $year = '';

    public array $yearOptions = [];

    // Currencies
    public $currencies;

    public $totalExpenses = 0;

    public $currency = 1;

    public $currency_model;

    // /

    public $totalInvoice = 0;

    public $totalPaidInvoice = 0;

    public $transactions = [];

    public $pendingInvoice = 0;

    public $unpaidInvoiceAmount = '0.00';

    public $overdueInvoice = 0;

    public $monthExpenses = 0;

    public $totalVatCollected = 0;

    public $defaultCurrency;

    public $totalVatPaid = 0;

    public bool $vatEnabled = false;

    public $showModal = [];

    public bool $hasEconomic = false;

    public string $economicYear = '';

    private array $economicYearRange = [];

    public function mount()
    {
        $user = Auth::user();
        $this->hasEconomic = $user->hasEconomic();
        $this->vatEnabled = (bool) $user->tax_on;

        $this->initYearOptions();

        if ($this->hasEconomic) {
            $this->initEconomicDashboard();

            return;
        }

        $this->defaultCurrency = $this->getCurrency($user->default_currency);

        $this->showModal = $this->showModalForTemplate();

        $this->currency_model = $this->getCurrency($user->default_currency);
        $this->currency = $this->currency_model->id ?? 1;

        $this->refreshLocalStats();

        $userCurrencies = $user->currencies ?? [];

        $this->currencies = collect($this->getCurrencies())
            ->filter(fn ($c) => (int)
                in_array($c->name, $userCurrencies, true)
            )
            ->unique('id')
            ->values()
            ->all();
    }

    private function initYearOptions(): void
    {
        $currentYear = (int) now()->year;
        for ($y = $currentYear; $y >= $currentYear - 4; $y--) {
            $this->yearOptions[] = (string) $y;
        }
        $this->year = (string) $currentYear;
    }

    private function refreshLocalStats(): void
    {
        [$start, $end] = $this->monthYearDateRange($this->year);

        $this->totalExpenses = $this->getTotalExpense($this->currency, '', $start, $end);
        $this->totalInvoice = $this->getTotalInvoice($this->currency, null, null, null, false, $start, $end);
        $this->transactions = $this->getRecentTransaction($this->currency);
        $this->totalVatCollected = $this->getTotalInvoiceVat($this->currency);
        $this->totalPaidInvoice = $this->getPaidInvoice($this->currency, null, null, null, $start, $end);

        $this->totalVatPaid = $this->getTotalVatPaid($this->currency);

        $this->pendingInvoice = $this->getPendingInvoices($this->currency, $start, $end);
        $this->unpaidInvoiceAmount = $this->getUnpaidInvoiceAmount($this->currency, $start, $end);
        $this->overdueInvoice = $this->getOverdueInvoices($this->currency);
        $this->monthExpenses = $this->getMonthExpenses($this->currency);
    }

    public function render()
    {

        return view('livewire.dashboard-livewire');
    }

    public function updatedCurrency($value)
    {
        if ($this->hasEconomic) {
            return; // currency is fixed per e-conomic agreement
        }

        $this->currency_model = $this->getCurrency($value);
        $this->refreshLocalStats();
    }

    public function updatedYear(): void
    {
        if (! $this->hasEconomic) {
            $this->refreshLocalStats();
        }
    }

    public function updatedMonth(): void
    {
        if (! $this->hasEconomic) {
            $this->refreshLocalStats();
        }
    }

    public function save()
    {
        // Your save logic here

        $this->showModal = false;
    }

    private function initEconomicDashboard(): void
    {
        $service = EconomicService::fromUser(Auth::user());
        if (! $service) {
            return;
        }

        $current = $service->getCurrentAccountingYear();
        $this->economicYear = $current['year'] ?? (string) now()->year;
        $this->economicYearRange = $current
            ? [$current['fromDate'], $current['toDate']]
            : [now()->year.'-01-01', now()->year.'-12-31'];

        // Resolve dominant currency from booked invoices for symbol display
        $booked = $this->fetchEconomicBooked($service);
        $currencyCodes = array_filter(array_column($booked, 'currency'));
        if (! empty($currencyCodes)) {
            $freq = array_count_values($currencyCodes);
            arsort($freq);
            $dominant = array_key_first($freq);
        } else {
            $dominant = 'DKK';
        }
        $symbol = match ($dominant) {
            'DKK', 'SEK', 'NOK' => 'kr.',
            'EUR' => '€',
            'USD' => '$',
            'GBP' => '£',
            default => $dominant.' ',
        };
        $this->currency_model = (object) ['symbol' => $symbol, 'name' => $dominant, 'id' => 0];
        $this->defaultCurrency = $this->currency_model;
        $this->currencies = [];

        // Stats from booked invoices (gross only — VAT is derived from account balances below)
        $this->totalInvoice = number_format(array_sum(array_column($booked, 'grossAmount')), 2);

        // Paid total from /invoices/paid (filtered by year)
        $paid = $this->fetchEconomicPaid($service);
        $this->totalPaidInvoice = number_format(array_sum(array_column($paid, 'grossAmount')), 2);

        // Unpaid: count + summed remainder, Overdue: count
        [$unpaidCount, $unpaidAmount] = $this->fetchEconomicUnpaidTotals($service);
        $this->pendingInvoice = $unpaidCount;
        $this->unpaidInvoiceAmount = number_format($unpaidAmount, 2);
        $this->overdueInvoice = $this->fetchEconomicCount($service, '/invoices/overdue');

        // Expenses from journal vouchers
        $expenseEntries = $this->fetchEconomicExpenseEntries($service);
        $this->totalExpenses = number_format(array_sum(array_column($expenseEntries, 'amount')), 2);

        $thisMonth = now()->format('Y-m');
        $this->monthExpenses = collect($expenseEntries)
            ->filter(fn ($e) => str_starts_with((string) ($e['date'] ?? ''), $thisMonth))
            ->count();

        // Recent transactions: top 5 most recent invoices + expenses
        $invoiceTxns = collect($booked)->map(fn ($inv) => [
            'id' => $inv['bookedInvoiceNumber'] ?? null,
            'amount' => (float) ($inv['grossAmount'] ?? 0),
            'name' => 'Invoice #'.($inv['bookedInvoiceNumber'] ?? '-'),
            'dateadded' => $inv['date'] ?? '',
            'type' => 'invoice',
        ]);
        $expenseTxns = collect($expenseEntries)->map(fn ($e) => [
            'id' => $e['journalEntryNumber'] ?? ($e['entryNumber'] ?? null),
            'amount' => (float) ($e['amount'] ?? 0),
            'name' => $e['text'] ?? 'Expense',
            'dateadded' => $e['date'] ?? '',
            'type' => 'expense',
        ]);
        $this->transactions = $invoiceTxns
            ->merge($expenseTxns)
            ->sortByDesc('dateadded')
            ->take(5)
            ->values()
            ->all();

        // VAT owed = sales VAT collected − purchase VAT paid, derived from
        // /vat-accounts balances. The dashboard's big "VAT Owed" number is
        // bound to $totalVatCollected, so we store the *owed* number there
        // (matching the Perfex helper's semantics — that helper is also
        // misnamed but represents max(0, collected − paid)).
        [$vatCollected, $vatPaid] = $this->fetchEconomicVatTotals($service);
        $this->totalVatCollected = number_format(max(0, $vatCollected - $vatPaid), 2);
        $this->totalVatPaid = number_format($vatPaid, 2);

        // No template modal for e-conomic users
        $this->showModal = [];
    }

    private function fetchEconomicBooked(EconomicService $service): array
    {
        $cacheKey = 'eco_dashboard_booked_'.Auth::id().'_'.$this->economicYear;
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $rows = $this->paginateEconomic($service, '/invoices/booked', 1000);
        // Strip credit notes (negative netAmount), matching InvoiceLivewire's behavior
        $rows = array_values(array_filter($rows, fn ($inv) => ($inv['netAmount'] ?? 0) > 0));

        Cache::put($cacheKey, $rows, 300);

        return $rows;
    }

    private function fetchEconomicPaid(EconomicService $service): array
    {
        $cacheKey = 'eco_paid_'.Auth::id().'_dashboard_'.$this->economicYear;
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $rows = $this->paginateEconomic($service, '/invoices/paid', 100);
        Cache::put($cacheKey, $rows, 300);

        return $rows;
    }

    private function paginateEconomic(EconomicService $service, string $endpoint, int $pageSize): array
    {
        [$start, $end] = $this->economicYearRange;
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
                    break;
                }
                $data = $response->json();
                $collection = $data['collection'] ?? [];
                $all = array_merge($all, $collection);
                $skipPages++;
                $hasMore = ! empty($data['pagination']['nextPage']) && count($collection) === $pageSize;
            } while ($hasMore);
        } catch (\Throwable) {
            // Swallow — dashboard degrades to zeroes
        }

        return $all;
    }

    /**
     * Walk /vat-accounts, fetch each linked /accounts/{n}, and split the balances
     * into [VAT collected, VAT paid] using the account's debitCredit attribute.
     *
     * Sales-VAT accounts are credit-natured: their balance is stored as a negative
     * number in e-conomic's debit-positive convention, so abs() gives the amount
     * collected from customers. Purchase-VAT accounts are debit-natured: their
     * positive balance is the amount paid on purchases. Reversed-charge accounts
     * have a contraAccount that offsets the main one, so summing both nets to 0.
     */
    private function fetchEconomicVatTotals(EconomicService $service): array
    {
        $cacheKey = 'eco_vat_totals_'.Auth::id();
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $collected = 0.0;
        $paid = 0.0;

        try {
            $vatResponse = $service->getVatAccounts();
            if (! $vatResponse->successful()) {
                return [0.0, 0.0];
            }

            // Collect unique linked account numbers (include contraAccount so
            // reversed-charge pairs cancel naturally).
            $accountNumbers = [];
            foreach ($vatResponse->json('collection') ?? [] as $vatAccount) {
                if (isset($vatAccount['account']['accountNumber'])) {
                    $accountNumbers[(int) $vatAccount['account']['accountNumber']] = true;
                }
                if (isset($vatAccount['contraAccount']['accountNumber'])) {
                    $accountNumbers[(int) $vatAccount['contraAccount']['accountNumber']] = true;
                }
            }

            foreach (array_keys($accountNumbers) as $accountNumber) {
                $response = $service->getAccount($accountNumber);
                if (! $response->successful()) {
                    continue;
                }
                $account = $response->json();
                $balance = (float) ($account['balance'] ?? 0) + (float) ($account['draftBalance'] ?? 0);
                $debitCredit = $account['debitCredit'] ?? '';

                if ($debitCredit === 'credit') {
                    $collected += abs($balance);
                } elseif ($debitCredit === 'debit') {
                    $paid += abs($balance);
                }
            }
        } catch (\Throwable) {
            // degrade
        }

        $result = [$collected, $paid];
        Cache::put($cacheKey, $result, 300);

        return $result;
    }

    /**
     * Sum the outstanding remainder across all unpaid invoices.
     * Returns [count, total amount].
     */
    private function fetchEconomicUnpaidTotals(EconomicService $service): array
    {
        $cacheKey = 'eco_unpaid_totals_'.Auth::id();
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $rows = [];
        $skipPages = 0;
        try {
            do {
                $response = $service->get('/invoices/unpaid', [
                    'skippages' => $skipPages,
                    'pagesize' => 1000,
                ]);
                if (! $response->successful()) {
                    break;
                }
                $data = $response->json();
                $collection = $data['collection'] ?? [];
                $rows = array_merge($rows, $collection);
                $skipPages++;
                $hasMore = ! empty($data['pagination']['nextPage']) && count($collection) === 1000;
            } while ($hasMore);
        } catch (\Throwable) {
            // degrade
        }

        $count = count($rows);
        $amount = 0.0;
        foreach ($rows as $inv) {
            $amount += (float) ($inv['remainder'] ?? $inv['grossAmount'] ?? 0);
        }

        $result = [$count, $amount];
        Cache::put($cacheKey, $result, 300);

        return $result;
    }

    private function fetchEconomicCount(EconomicService $service, string $endpoint): int
    {
        $cacheKey = 'eco_count_'.Auth::id().'_'.md5($endpoint);
        if (Cache::has($cacheKey)) {
            return (int) Cache::get($cacheKey);
        }

        try {
            $response = $service->get($endpoint, ['skippages' => 0, 'pagesize' => 1]);
            $count = (int) ($response->json('pagination.results') ?? 0);
        } catch (\Throwable) {
            $count = 0;
        }

        Cache::put($cacheKey, $count, 300);

        return $count;
    }

    private function fetchEconomicExpenseEntries(EconomicService $service): array
    {
        $cacheKey = 'eco_expenses_dashboard_'.Auth::id().'_'.$this->economicYear;
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        [$yearStart, $yearEnd] = $this->economicYearRange;
        $entries = [];

        try {
            $journals = $service->getJournals()->json('collection') ?? [];
            $expenseKeys = ['financeVouchers', 'supplierInvoices', 'supplierPayments'];

            foreach ($journals as $journal) {
                $journalNumber = $journal['journalNumber'];
                $skipPages = 0;
                do {
                    $response = $service->get("/journals/{$journalNumber}/vouchers", [
                        'skippages' => $skipPages,
                        'pagesize' => 100,
                    ]);
                    if (! $response->successful()) {
                        break;
                    }
                    $data = $response->json();
                    $vouchers = $data['collection'] ?? [];
                    $skipPages++;
                    $hasMore = ! empty($data['pagination']['nextPage']) && count($vouchers) === 100;

                    foreach ($vouchers as $voucher) {
                        foreach ($expenseKeys as $key) {
                            foreach ($voucher['entries'][$key] ?? [] as $entry) {
                                if (($entry['amount'] ?? 0) <= 0) {
                                    continue;
                                }
                                $entryDate = substr((string) ($entry['date'] ?? ''), 0, 10);
                                if ($entryDate === '' || $entryDate < $yearStart || $entryDate > $yearEnd) {
                                    continue;
                                }
                                $entries[] = $entry;
                            }
                        }
                    }
                } while ($hasMore);
            }
        } catch (\Throwable) {
            // degrade
        }

        Cache::put($cacheKey, $entries, 300);

        return $entries;
    }
}
