<?php

namespace App\Helpers;

use App\Models\CurrencyRate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log as FacadesLog;

trait CurrencyRateHelper
{

    //
    // Mapped to CurrencyRate ID 99999
    public function fetchCurrencyRates($currency = 'DKK')
    {
        $baseUrl = config('app.currency.new_url');
        if (blank($baseUrl)) {
            FacadesLog::warning('CURRENCY_NEW_API_URL is not set; skipping currency rate fetch.');

            return false;
        }

        $response = Http::get($baseUrl.$currency);

        if (! $response->successful()) {
            FacadesLog::error('Currency rate fetch failed', ['response' => $response->body()]);
            throw new \Exception('Failed to fetch currency rates');
        }

        $rates = $response->json('conversion_rates'); // gets only "data"
        foreach ($rates as $currencyCode => $rate) {
            CurrencyRate::updateOrCreate(
                ['currency_code' => $currencyCode,
                    'from_currency_code' => $currency],
                ['rate' => $rate]
            );
        }

        return true;
    }

    public function getCurrencyRates($currency = 'DKK', $toArray = false)
    {
        $rates = CurrencyRate::where('from_currency_code', $currency)->get()->keyBy('currency_code');

        return $toArray ? $rates->toArray() : $rates;
    }




    // For faster conversion without checking same currency

    public function convertCurrency(
        string $from,
        string $to,
        float $amount
    ): float {
        if ($from === $to) {
            return $amount;
        }

        $base = 'DKK';

        $fromRate = CurrencyRate::where('currency_code', $from)->value('rate');
        $toRate = CurrencyRate::where('currency_code', $to)->value('rate');

        if ($from === '') {
            return $amount;
        }

        if ($from === $base) {
            return $amount * $toRate;
        }

        if ($to === $base) {
            return $amount / $fromRate;
        }

        return ($amount / $fromRate) * $toRate;
    }
}
