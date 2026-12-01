<?php

namespace App\Console\Commands;

use App\Helpers\CurrencyRateHelper;
use App\Helpers\CustomerDbHelper;
use Illuminate\Console\Command;

class GetDailyRates extends Command
{
    use CurrencyRateHelper;
    use CustomerDbHelper;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:get-daily-rates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $currencies = $this->retrieveCurrencies(nameOnly: true);
        //$currencies = ['USD', 'EUR', 'GBP', 'HUF', 'DKK', 'SEK', 'NOK', 'PLN', 'PHP','GEL'];
        foreach ($currencies as $currency) {
            $this->fetchCurrencyRates($currency);
        }
    }
}
