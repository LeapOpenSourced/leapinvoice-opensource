<?php

namespace App\Http\Middleware;

use App\Models\AnalyticsPageview;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    private const UTM_PARAMS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $this->shouldTrack($request, $response)) {
            return;
        }

        try {
            // Persist UTM params to session on first touch; never overwrite once set
            if ($request->hasSession()) {
                $hasUtm = collect(self::UTM_PARAMS)->some(fn ($k) => $request->query($k));
                if ($hasUtm && ! $request->session()->has('analytics_utms')) {
                    $utms = [];
                    foreach (self::UTM_PARAMS as $key) {
                        $val = $request->query($key);
                        if ($val) {
                            $utms[$key] = substr((string) $val, 0, 100);
                        }
                    }
                    $request->session()->put('analytics_utms', $utms);
                }
            }

            $utms = $request->hasSession() ? $request->session()->get('analytics_utms', []) : [];
            $routeName = $request->route()?->getName();

            $stage = match (true) {
                in_array($routeName, ['register', 'register.partner']) => 'register_view',
                default => null,
            };

            AnalyticsPageview::create([
                'session_id' => $request->session()->getId(),
                'user_id' => Auth::id(),
                'url' => substr($request->fullUrl(), 0, 1000),
                'route_name' => $routeName,
                'referrer' => substr((string) $request->headers->get('referer', ''), 0, 1000) ?: null,
                'ip_hash' => hash('sha256', $request->ip()),
                'funnel_stage' => $stage,
                'utm_source' => $utms['utm_source'] ?? null,
                'utm_medium' => $utms['utm_medium'] ?? null,
                'utm_campaign' => $utms['utm_campaign'] ?? null,
                'utm_content' => $utms['utm_content'] ?? null,
                'utm_term' => $utms['utm_term'] ?? null,
            ]);
        } catch (\Throwable) {
            // Never break the app for analytics
        }
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if (! $request->hasSession()) {
            return false;
        }

        if ($request->ajax()) {
            return false;
        }

        $statusCode = $response->getStatusCode();
        if ($statusCode < 200 || $statusCode >= 400) {
            return false;
        }

        $contentType = $response->headers->get('Content-Type', '');
        if (! str_contains($contentType, 'text/html')) {
            return false;
        }

        $path = $request->path();
        foreach (['livewire/', '_ignition', 'api/', 'telescope', 'horizon'] as $skip) {
            if (str_starts_with($path, $skip)) {
                return false;
            }
        }

        if ($path === 'up') {
            return false;
        }

        return true;
    }
}
