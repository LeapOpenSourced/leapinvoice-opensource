<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guards the public marketing pages (landing page, SEO pages, blog,
 * calculators, public invoice generator, sitemap). They describe the
 * LeapInvoice product, so a deployment can switch them off with
 * BRAND_MARKETING_SITE=false.
 */
class EnsureMarketingSite
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('branding.marketing_site')) {
            return $next($request);
        }

        if ($request->routeIs('landing')) {
            $locale = app()->getLocale();

            return $request->user()
                ? redirect()->route('dashboard', ['locale' => $locale])
                : redirect()->route('login', ['locale' => $locale]);
        }

        abort(404);
    }
}
