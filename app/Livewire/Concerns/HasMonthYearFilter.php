<?php

namespace App\Livewire\Concerns;

use Carbon\Carbon;

/**
 * Shared month + year filter for Livewire list/dashboard components.
 *
 * The component owns `$year` (string) so it can override defaults
 * (e.g. e-conomic accounting years). This trait adds `$month` and
 * a helper that returns [start, end] date strings for the current
 * year+month combination.
 */
trait HasMonthYearFilter
{
    /** 0 = all months, 1-12 = specific month within the selected year. */
    public int $month = 0;

    /**
     * Return [start, end] YYYY-MM-DD strings for the given year + month.
     *
     * If a $yearRanges map is provided (e.g. e-conomic accounting years),
     * the year bounds come from that map; otherwise the full calendar year
     * is used. Month, when set, always clips to first/last day of that
     * calendar month.
     */
    protected function monthYearDateRange(string $year, ?array $yearRanges = null): array
    {
        [$yearStart, $yearEnd] = $this->resolveYearBounds($year, $yearRanges);

        if ($this->month < 1 || $this->month > 12) {
            return [$yearStart, $yearEnd];
        }

        $y = (int) Carbon::parse($yearStart)->year;
        $monthStart = Carbon::create($y, $this->month, 1)->startOfMonth()->toDateString();
        $monthEnd = Carbon::create($y, $this->month, 1)->endOfMonth()->toDateString();

        // Clip to the year bounds so e-conomic accounting years still make sense.
        if ($monthStart < $yearStart) {
            $monthStart = $yearStart;
        }
        if ($monthEnd > $yearEnd) {
            $monthEnd = $yearEnd;
        }

        return [$monthStart, $monthEnd];
    }

    private function resolveYearBounds(string $year, ?array $yearRanges): array
    {
        if ($yearRanges !== null && isset($yearRanges[$year])) {
            return $yearRanges[$year];
        }

        $y = (int) ($year ?: now()->year);

        return ["{$y}-01-01", "{$y}-12-31"];
    }

    /**
     * Localised month labels for the UI dropdown.
     *
     * @return array<int, string> keyed by month number (0 = "All", 1..12 = month name)
     */
    public function monthOptions(): array
    {
        $options = [0 => __('common.all_months')];
        for ($m = 1; $m <= 12; $m++) {
            $options[$m] = Carbon::create(null, $m, 1)->translatedFormat('F');
        }

        return $options;
    }
}
