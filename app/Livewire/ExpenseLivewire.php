<?php

namespace App\Livewire;

use App\Helpers\DashboardDbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Livewire\Concerns\HasMonthYearFilter;
use App\Models\PendingInvoiceRequest;
use App\Services\EconomicService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class ExpenseLivewire extends Component
{
    use DashboardDbHelper;
    use ExpenseDbHelper;
    use HasMonthYearFilter;
    use WithPagination;

    public string $year = '';

    public array $yearOptions = [];

    public bool $hasEconomic = false;

    public bool $vatEnabled = false;

    public $currency_model;

    public $currencies;

    public $currency = 1;

    public $totalExpense = 0;

    public $totalExpenseCount = 0;

    public $vatReclamable = 0;

    public $defaultCurrency;

    public $search = '';

    public $pendingInvoiceRequestsCount = 0;

    public string $sortField = 'date';

    public string $sortDirection = 'desc';

    // E-conomic pagination
    public int $economicPage = 1;

    private int $economicPerPage = 20;

    public function mount()
    {
        $user = Auth::user();
        $this->hasEconomic = $user->hasEconomic();
        $this->vatEnabled = (bool) $user->tax_on;

        $this->initYearOptions();

        if (! $this->hasEconomic) {
            $this->defaultCurrency = $this->getCurrency($user->default_currency);
            $this->currency_model = $this->getCurrency($user->default_currency);
            $this->currency = $this->currency_model->id ?? 1;

            $userCurrencies = $user->currencies ?? [];
            $this->currencies = collect($this->getCurrencies())
                ->filter(fn ($c) => in_array($c->name, $userCurrencies, true))
                ->unique('id')
                ->values()
                ->all();
        }

        $this->pendingInvoiceRequestsCount = PendingInvoiceRequest::where('tenant_id', $user->tenant_id)
            ->where('is_approved', false)->count();
    }

    private function initYearOptions(): void
    {
        $currentYear = (int) now()->year;
        for ($y = $currentYear; $y >= $currentYear - 4; $y--) {
            $this->yearOptions[] = (string) $y;
        }
        $this->year = (string) $currentYear;
    }

    public function render()
    {
        if ($this->hasEconomic) {
            return $this->renderEconomic();
        }

        [$start, $end] = $this->monthYearDateRange($this->year);
        $this->totalExpense = $this->getTotalExpense($this->currency, '', $start, $end);
        $this->totalExpenseCount = $this->getTotalExpenseCount($this->currency, $start, $end);
        $this->vatReclamable = $this->getTotalVatReclaimable($this->currency, $start, $end);

        return view('livewire.expense-livewire', [
            'expenses' => $this->retrieveExpenses(15, $this->currency, search: $this->search, orderBy: 'c.'.$this->sortField, orderDirection: $this->sortDirection, startDate: $start, endDate: $end),
            'economicExpenses' => [],
            'economicTotal' => 0,
            'economicLastPage' => 1,
        ]);
    }

    private function renderEconomic()
    {
        $all = $this->fetchEconomicExpenses();

        // Filter by date range (year + month)
        [$start, $end] = $this->monthYearDateRange($this->year);
        $all = array_values(array_filter($all, function ($e) use ($start, $end) {
            $d = (string) ($e['date'] ?? '');
            if ($d === '') {
                return false;
            }
            // e-conomic dates arrive as "2025-08-15T00:00:00+00:00" or "2025-08-15"
            $d = substr($d, 0, 10);

            return $d >= $start && $d <= $end;
        }));

        // Filter by search
        if ($this->search) {
            $s = mb_strtolower($this->search);
            $all = array_values(array_filter($all, fn ($e) => str_contains(mb_strtolower((string) ($e['text'] ?? '')), $s)
            ));
        }

        $total = count($all);
        $lastPage = max(1, (int) ceil($total / $this->economicPerPage));
        $this->economicPage = max(1, min($this->economicPage, $lastPage));
        $slice = array_slice($all, ($this->economicPage - 1) * $this->economicPerPage, $this->economicPerPage);

        $totalAmount = array_sum(array_column($all, 'amount'));

        $this->totalExpense = number_format($totalAmount, 2);
        $this->totalExpenseCount = $total;

        return view('livewire.expense-livewire', [
            'expenses' => null,
            'economicExpenses' => $slice,
            'economicTotal' => $total,
            'economicLastPage' => $lastPage,
            'economicCurrentPage' => $this->economicPage,
        ]);
    }

    private function fetchEconomicExpenses(): array
    {
        $cacheKey = 'eco_expenses_list_'.Auth::id();
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $entries = [];
        try {
            $service = EconomicService::fromUser(Auth::user());
            if (! $service) {
                return [];
            }

            $journals = $service->getJournals()->json('collection') ?? [];
            $expenseKeys = ['financeVouchers', 'supplierInvoices', 'supplierPayments'];

            foreach ($journals as $journal) {
                $journalNumber = $journal['journalNumber'];
                $journalName = $journal['name'] ?? "Journal {$journalNumber}";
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
                                $entries[] = array_merge($entry, [
                                    '_journal' => $journalName,
                                ]);
                            }
                        }
                    }
                } while ($hasMore);
            }

            // Sort by date desc
            usort($entries, fn ($a, $b) => strcmp((string) ($b['date'] ?? ''), (string) ($a['date'] ?? '')));
        } catch (\Throwable) {
            // degrade
        }

        Cache::put($cacheKey, $entries, 300);

        return $entries;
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

    public function updatedCurrency($value)
    {
        $this->currency_model = $this->getCurrency($value);
        [$start, $end] = $this->monthYearDateRange($this->year);
        $this->totalExpense = $this->getTotalExpense($value, '', $start, $end);
        $this->totalExpenseCount = $this->getTotalExpenseCount($value, $start, $end);
        $this->vatReclamable = $this->getTotalVatReclaimable($value, $start, $end);
        $this->resetPage();
    }

    public function updatedYear(): void
    {
        $this->resetPage();
        $this->economicPage = 1;
    }

    public function updatedMonth(): void
    {
        $this->resetPage();
        $this->economicPage = 1;
    }

    public function updatingSearch()
    {
        $this->resetPage();
        $this->economicPage = 1;
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
}
