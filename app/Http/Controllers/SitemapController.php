<?php

namespace App\Http\Controllers;

use App\Services\SeoCountryService;

class SitemapController extends Controller
{
    public function __invoke(SeoCountryService $countries)
    {
        $pages = [
            '',
            '/login',
            '/register',
            '/generate-invoice', 
            '/lifetime-deal',
            '/pro-1-dollar-3-months',
            '/invoice-generator',
            '/best-invoice-software',
            '/free-invoice-software',
            '/multi-currency-invoicing',
            '/vat-calculator',
            '/late-payment-interest-calculator',
            '/terms-of-services',
            '/privacy-policy',
            '/pricing',
            '/freelance-hourly-rate-calculator',
        ];

        $urls = [];

        $supported_locales = [
            'en',
            'da',
            'pl',
            'no',
            'sv',
            'hu',
        ];

        foreach ($supported_locales as $locale) {
            foreach ($pages as $page) {
                $urls[] = [
                    'loc' => url("/{$locale}{$page}"),
                    'lastmod' => now()->toDateString(),
                ];
            }
        }

        foreach (array_keys($countries->indexableCountries()) as $slug) {
            foreach (['best', 'free'] as $type) {
                $urls[] = [
                    'loc' => route("seo.{$type}_invoice_software.country", ['country' => $slug]),
                    'lastmod' => now()->toDateString(),
                ];
            }
        }

        $blogDir = resource_path('blog');

        if (is_dir($blogDir)) {
            $urls[] = [
                'loc' => url('/blog'),
                'lastmod' => now()->toDateString(),
            ];

            foreach (glob($blogDir . '/*.md') ?: [] as $path) {
                $slug = pathinfo($path, PATHINFO_FILENAME);
                $urls[] = [
                    'loc' => url("/blog/{$slug}"),
                    'lastmod' => date('Y-m-d', filemtime($path)),
                ];
            }
        }

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
}
