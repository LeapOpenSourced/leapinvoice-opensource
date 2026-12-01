<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Lookups against the global countries table (seeded by CountriesSeeder).
 */
class Countries
{
    /** @var array<string, int|null> */
    private static array $ids = [];

    public static function idFor(string $iso2): ?int
    {
        $iso2 = strtoupper($iso2);

        if (! array_key_exists($iso2, self::$ids)) {
            $id = DB::table('countries')->where('iso2', $iso2)->value('country_id');
            self::$ids[$iso2] = $id === null ? null : (int) $id;
        }

        return self::$ids[$iso2];
    }

    /**
     * Accepts a country_id, an ISO 3166 alpha-2 code or an English name and
     * returns the country_id, or 0 when it can't be resolved.
     */
    public static function resolveId(mixed $value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }

        if (is_numeric($value)) {
            return (int) $value;
        }

        $value = trim((string) $value);

        if (strlen($value) === 2) {
            return self::idFor($value) ?? 0;
        }

        return (int) DB::table('countries')
            ->whereRaw('LOWER(short_name) = ? OR LOWER(long_name) = ?', [mb_strtolower($value), mb_strtolower($value)])
            ->value('country_id');
    }

    public static function flush(): void
    {
        self::$ids = [];
    }
}
