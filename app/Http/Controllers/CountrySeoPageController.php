<?php

namespace App\Http\Controllers;

use App\Services\SeoCountryService;
use Illuminate\Contracts\View\View;

class CountrySeoPageController extends Controller
{
    public function best(string $country, SeoCountryService $countries): View
    {
        return $this->show($country, 'best', $countries);
    }

    public function free(string $country, SeoCountryService $countries): View
    {
        return $this->show($country, 'free', $countries);
    }

    private function show(string $slug, string $type, SeoCountryService $countries): View
    {
        app()->setLocale('en');

        $country = $countries->find($slug);
        abort_if($country === null, 404);

        $canonical = route("seo.{$type}_invoice_software.country", ['country' => $slug]);
        $isIndexable = $countries->isIndexable($slug);
        $title = $type === 'free'
            ? "Free invoice software in {$country}: what to compare | LeapInvoice"
            : "Best invoice software in {$country}: buyer's guide | LeapInvoice";
        $description = $type === 'free'
            ? "Compare the essentials of free invoice software in {$country}, including LeapInvoice's free features, plan limits, and local tax considerations."
            : "A practical buyer's guide to invoice software in {$country}. Compare essential features and understand what local tax requirements to verify.";

        $localCompliance = match ($slug) {
            'hungary' => 'LeapInvoice includes an integration with NAV Online Számla on the Pro plan; it is not included in the free plan. Check that your account is configured correctly and confirm your reporting obligations with NAV or a qualified adviser.',
            default => "This page has not been reviewed for {$country}'s local tax rules, and no tax-authority integration is claimed here. Verify local e-invoicing, VAT, and record-keeping requirements with the relevant authority or a qualified adviser.",
        };

        $structuredData = json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $title, 'item' => $canonical],
                    ],
                ],
                [
                    '@type' => 'Article',
                    'headline' => $title,
                    'description' => $description,
                    'author' => ['@type' => 'Organization', 'name' => 'LeapInvoice'],
                    'publisher' => ['@type' => 'Organization', 'name' => 'LeapInvoice'],
                    'mainEntityOfPage' => $canonical,
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $robots = $isIndexable ? 'index, follow' : 'noindex, follow';

        return view('public.country-invoice-software', compact(
            'canonical',
            'country',
            'description',
            'isIndexable',
            'localCompliance',
            'robots',
            'structuredData',
            'title',
            'type',
        ));
    }
}
