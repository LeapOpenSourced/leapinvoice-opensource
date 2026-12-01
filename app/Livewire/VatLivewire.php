<?php

namespace App\Livewire;

use App\Enums\VatStatus;
use App\Helpers\DashboardDbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Helpers\InvoiceDbHelper;
use App\Models\CurrencyRate;
use App\Models\VatReport;
use Bugsnag\Report;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class VatLivewire extends Component
{
    use DashboardDbHelper;
    use ExpenseDbHelper;
    use InvoiceDbHelper;
    use WithPagination;

    public int $year;

    public string $rangeType = 'quarter';

    public int $quarter;

    public int $currency;

    public $currencies = [];

    public $currency_model;

    public float $vatCollected = 0;

    public float $vatPaid = 0;

    public float $vatPayable = 0;

    public float $vatRecurring = 0;

    public $startDate;

    public $endDate;

    public $showModal = false;

    public $settledVat = 0;

    public function mount()
    {
        $this->year = now()->year;
        $this->quarter = ceil(now()->month / 3);

        $user = Auth::user();
        $userCurrencies = $user->currencies ?? [];

        $this->currencies = collect($this->getCurrencies())
            ->filter(fn ($c) => (int) $c->id === (int) $user->default_currency ||
                in_array($c->name, $userCurrencies, true)
            )
            ->unique('id')
            ->values()
            ->all(); // your filtered currencies

        $this->currency_model = $this->getCurrency($user->default_currency);

        $this->currency = $this->currency_model->id ?? 1;
        $this->loadVat();

    }

    public function updated($field)
    {
        if (in_array($field, ['year', 'quarter', 'currency'])) {
            $this->loadVat();
        }
    }

    public function resetVat()
    {
        $this->loadVat();
    }

    public function loadVat()
    {
        $user = Auth::user();

        $startDate = $this->startDate;
        $endDate = $this->endDate ?? $startDate;

        $report = $user->vats()
            ->when($this->rangeType == 'quarter', function ($query) {
                $query->where('year', $this->year)
                    ->where('quarter', $this->quarter);
            })
            ->when($this->rangeType != 'quarter', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date_reported', [$startDate, $endDate]);
            })
            ->selectRaw('
            SUM(vat_reports.vat_collected) as total_vat_collected,
            SUM(vat_reports.vat_paid) as total_vat_paid
        ')
            ->first();

        $this->vatCollected = $this->convertCurrency($report->total_vat_collected ?? 0) ?? 0;

        $this->vatRecurring = $this->totalVatRecurring($this->quarter, $this->year, $this->rangeType == 'quarter', $startDate, $endDate) ?? 0;

        $this->vatRecurring = $this->convertCurrency($this->vatRecurring) ?? 0;

        $this->vatCollected += $this->vatRecurring;
        $this->vatPaid = $this->getTotalVatPaidForPeriod(
            $this->year,
            $this->quarter,
            $this->currency,
            $startDate,
            $endDate
        );

        $settledVat = $this->convertCurrency($report->total_vat_paid ?? 0) ?? 0;

        $this->settledVat = $settledVat;

        $this->vatPayable = max(0, $this->vatCollected - $this->vatPaid - $settledVat);
        // for display usage.
        $this->vatPaid += $settledVat;

    }

    public function convertCurrency($amountToConvert, $default = 1)
    {
        $totalVat = $amountToConvert;
        $user = Auth::user();
        $userCurrency = $this->getCurrency($user->default_currency);
        $baseCurrency = $userCurrency->name ?? '';
        // Target currency (what the user wants to see)
        $currencyModel = $this->getCurrency($this->currency);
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

        $from = $baseCurrency;
        $amount = (float) $totalVat;

        if ($amount <= 0) {
        }

        // Same currency → no conversion
        if ($from === $targetCurrency) {
            return $amount;

        }

        // Safety check
        if (! isset($rates[$from], $rates[$targetCurrency])) {
            return $totalTax;

        }

        // FROM → DKK → TARGET
        $amountInTarget = ($amount / $rates[$from]) * $rates[$targetCurrency];
        $totalTax += $amountInTarget;

        return $totalTax;
    }

    public function payVat(float $amount)
    {
        $user = Auth::user();

        $report = VatReport::where('user_id', $user->id)->where('year', $this->year)->where('quarter', $this->quarter)->selectRaw('SUM(vat_reports.vat_collected) as total_vat_collected,
            SUM(vat_reports.vat_paid) as total_vat_paid')->first();

        if ($report === null) {

            VatReport::create(
                [
                    'user_id' => $user->id,
                    'year' => $this->year,
                    'quarter' => $this->quarter,
                    'vat_collected' => 0,
                    'vat_paid' => 0,
                    'currency' => $this->currency,

                ]
            );

            $report = VatReport::where('user_id', $user->id)->where('year', $this->year)->where('quarter', $this->quarter)->selectRaw('SUM(vat_reports.vat_collected) as total_vat_collected,
            SUM(vat_reports.vat_paid) as total_vat_paid')->first();
        }

        $inputVat = $this->getTotalVatPaidForPeriod($this->year, $this->quarter, $this->currency);
        $remaining = max(0, $report->total_vat_collected - $inputVat - $report->total_vat_paid);
        if ($remaining <= 0) {
            return;
        }

        // now input the report data to vat_paid

        $reports = VatReport::where('user_id', $user->id)
            ->where('year', $this->year)
            ->where('quarter', $this->quarter)
            ->whereNot('status', VatStatus::PAID->value)
            ->orderBy('date_reported', 'asc')
            ->get();

        foreach ($reports as $report) {

            // remaining VAT needed to fully pay this report
            $remaining = $report->vat_collected - $report->vat_paid;

            if ($remaining <= 0) {
                continue;
            }

            // how much we can apply from the payment
            $apply = min($amount, $remaining);

            // add payment
            $report->vat_paid += $apply;

            // reduce remaining payment
            $amount -= $apply;

            // update status
            if ($report->vat_paid >= $report->vat_collected) {
                $report->status = VatStatus::PAID->value;
            } else {
                $report->status = VatStatus::PARTIAL->value;
            }

            $report->save();

            if ($amount <= 0) {
                break;
            }
        }

        $this->loadVat();
        $this->showModal = false; // closes modal

        session()->flash('status', __('http_messages.vat_recorded'));
    }

    public function updatedCurrency($value)
    {
        $this->currency_model = $this->getCurrency($value);
        $this->resetPage();
    }

    public function render()
    {

        return view('livewire.vat-livewire');
    }
}
