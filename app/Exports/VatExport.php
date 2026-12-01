<?php

namespace App\Exports;

use App\Exports\Concerns\ExcelExportable;
use App\Helpers\DashboardDbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Models\CurrencyRate;
use Auth;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VatExport
{
    use DashboardDbHelper, ExcelExportable, ExpenseDbHelper;

    public $currency;

    public $dateStart;

    public $dateEnd;

    public $currency_model;

    public $breakdown;

    public function __construct($currency, $breakdown = null, $dateStart = null, $dateEnd = null)
    {
        $this->currency = $currency;
        $this->dateStart = $dateStart;
        $this->dateEnd = $dateEnd;
        $this->breakdown = $breakdown;
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        //
        if ($this->breakdown) {
            return $this->loadVatBreakDown();

        }

        return $this->loadVat();
    }

    public function headings(): array
    {
        if ($this->breakdown) {
            return [
                'Year',
                'Quarter',
                'Vat Paid',
                'Vat Collection',
                'Date',
                'Vat From Expenses',
                'Currency',
                'Expense',
                'Expense Name',
            ];
        }

        return [
            'Year',
            'Quarter',
            'Vat Paid',
            'Vat Collection',
            'Vat From Expenses',
            'Currency',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header Style
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E2E8F0',
                ],
            ],
            'alignment' => [
                'horizontal' => 'center',
            ],
        ]);

        // Body alignment
        $sheet->getStyle('A:I')->getAlignment()->setHorizontal('center');

        // Add borders
        $sheet->getStyle('A1:I'.($sheet->getHighestRow()))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                Border::BORDER_THIN
            );

        return [];
    }

    public function loadVat()
    {
        $user = Auth::user();

        $reports = $user->vats()
            ->selectRaw('
         year,
        quarter,
        SUM(vat_paid) as total_vat_paid,
        SUM(vat_collected) as total_vat_collection
    ')->when($this->dateStart && $this->dateEnd, function ($query) {
                $query->whereBetween('date_reported', [$this->dateStart, $this->dateEnd]);
            }
            )
            ->groupByRaw('year, quarter')
            ->orderByRaw('year, quarter')
            ->get();

        foreach ($reports as $report) {

            $vatPaidExpenses = (float) $this->getTotalVatPaidForPeriod(
                $report->year,
                $report->quarter,
                $this->currency,
                $this->dateStart,
                $this->dateEnd
            );

            $report->total_vat_paid = (float) $this->convertCurrency($report->total_vat_paid);
            $report->total_vat_collection = (float) $this->convertCurrency($report->total_vat_collection);

            $report->total_vat_from_expenses = number_format($vatPaidExpenses, 2, '.', '');

            $report->total_vat_paid += $vatPaidExpenses;

            // format final values
            $report->total_vat_paid = number_format($report->total_vat_paid, 2, '.', '');
            $report->total_vat_collection = number_format($report->total_vat_collection, 2, '.', '');

            $report->currency = $this->currency_model->name ?? '';
        }

        return $reports;
    }

    public function loadVatBreakDown()
    {
        $user = Auth::user();

        $reports = $user->vats()
            ->selectRaw('year,quarter,vat_paid,vat_collected,date_reported')
            ->when($this->dateStart && $this->dateEnd, function ($query) {
                $query->whereBetween('date_reported', [$this->dateStart, $this->dateEnd]);
            }
            )
            ->orderByRaw('year, quarter')
            ->get();

        $quarter = null;
        $year = null;
        $extraReports = collect();
        foreach ($reports as $report) {
            $vatPaidExpenses = null;

            if ($quarter !== $report->quarter && $year !== $report->year) {
                // prevent redundancy
                $vatPaidExpenses = $this->getTotalVatPaidForPeriodBreakdown(
                    $report->year,
                    $report->quarter,
                    $this->currency,
                    $this->dateStart,
                    $this->dateEnd
                );
                // increment expenses to reports

                foreach ($vatPaidExpenses as $vatPaidExpense) {
                    $extraReports->push([
                        'year' => $report->year,
                        'quarter' => $report->quarter,
                        'vat_paid' => number_format($vatPaidExpense->amount, 2, '.', '') ?? 0,
                        'vat_collected' => number_format(0, 2, '.', ''),
                        'date' => $vatPaidExpense->date,

                        'vat_expense' => number_format($vatPaidExpense->amount, 2, '.', '') ?? 0,
                        'currency' => $vatPaidExpense->currency_code ?? '',
                        'is_expenses' => 'YES',
                        'id' => $vatPaidExpense->expense_name ?? '-',

                    ]);
                }
            }

            $quarter = $report->quarter;
            $year = $report->year;

            $report->vat_paid = (float) $this->convertCurrency($report->vat_paid);
            $report->vat_collected = (float) $this->convertCurrency($report->vat_collected);

            $report->total_vat_from_expenses = number_format(0, 2, '.', '');

            $report->currency = $this->currency_model->name ?? '';
            $report->is_expenses = 'NO';

        }
        $reports = $reports->concat($extraReports);

        return $reports;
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
        $this->currency_model = $currencyModel;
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
}
