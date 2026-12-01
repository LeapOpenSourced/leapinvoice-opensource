<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Reference data the app needs to work at all: currencies (ids 1-4 are
 * USD, EUR, DKK, HUF, which config/customers.php relies on) and countries.
 */
return new class extends Migration
{
    public function up(): void
    {
        $currencies = require database_path('data/currencies.php');
        foreach (array_chunk($currencies, 100) as $chunk) {
            DB::table('currencies')->insert(array_map(
                fn (array $row) => ['name' => $row[0], 'symbol' => $row[1]],
                $chunk
            ));
        }

        $countries = require database_path('data/countries.php');
        foreach (array_chunk($countries, 100) as $chunk) {
            DB::table('countries')->insert(array_map(
                fn (array $row) => ['iso2' => $row[0], 'short_name' => $row[1], 'long_name' => $row[2]],
                $chunk
            ));
        }
    }

    public function down(): void
    {
        DB::table('countries')->delete();
        DB::table('currencies')->delete();
    }
};
