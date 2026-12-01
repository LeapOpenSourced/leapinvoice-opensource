<?php

namespace App\Services;

use Illuminate\Support\Str;

class SeoCountryService
{
    private const EXCLUDED_REGIONS = ['EU', 'EZ', 'QO', 'UN', 'XA', 'XB', 'ZZ'];

    private const INDEXABLE_COUNTRIES = ['hungary'];

    /**
     * @return array<string, string>
     */
    public function countries(): array
    {
        $countries = [];

        foreach (range('A', 'Z') as $first) {
            foreach (range('A', 'Z') as $second) {
                $region = $first.$second;

                if (in_array($region, self::EXCLUDED_REGIONS, true)) {
                    continue;
                }

                $name = \Locale::getDisplayRegion('en_'.$region, 'en');

                if ($name === $region || $name === 'Unknown Region') {
                    continue;
                }

                $slug = Str::slug($name);

                if ($slug !== '') {
                    $countries[$slug] = $name;
                }
            }
        }

        ksort($countries);

        return $countries;
    }

    public function find(string $slug): ?string
    {
        return $this->countries()[$slug] ?? null;
    }

    /**
     * @return array<string, string>
     */
    public function indexableCountries(): array
    {
        return array_intersect_key($this->countries(), array_flip(self::INDEXABLE_COUNTRIES));
    }

    public function isIndexable(string $slug): bool
    {
        return in_array($slug, self::INDEXABLE_COUNTRIES, true);
    }
}
