<?php

namespace App\Services;

use App\Models\CurrencyRate;

class CurrencyConverter
{
    protected array $rates;

    public function __construct()
    {
        $this->rates = CurrencyRate::pluck('rate', 'currency_code')->toArray();
        $this->rates['DKK'] ??= 1;
    }

    /**
     * Convert amount from one currency to another
     */
    public function convert(float $amount, string $from, string $to): float
    {
        if ($amount <= 0) {
            return 0.0;
        }

        // Same currency → no conversion
        if ($from === $to) {
            return $amount;
        }

        // Safety check
        if (! isset($this->rates[$from], $this->rates[$to])) {
            return 0.0; // or throw exception
        }

        // FROM → DKK → TARGET
        return ($amount / $this->rates[$from]) * $this->rates[$to];
    }

    /**
     * Sum converted tax from invoices
     */
    public function sumInvoicesTax(iterable $invoices, string $targetCurrency): float
    {
        $total = 0.0;

        foreach ($invoices as $invoice) {
            $from = $invoice->currency_code ?? 'DKK';
            $amount = (float) $invoice->total_tax;

            $total += $this->convert($amount, $from, $targetCurrency);
        }

        return round($total, 2);
    }
}
