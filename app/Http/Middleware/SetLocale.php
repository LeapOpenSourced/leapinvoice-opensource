<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');

        if (! $locale && auth()->check() && auth()->user()->default_language) {
            $locale = auth()->user()->default_language;
        }

        $locale = $locale ?? config('app.locale');

        app()->setLocale($locale);

        return $next($request);
    }
}
