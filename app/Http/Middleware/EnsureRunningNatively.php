<?php

namespace App\Http\Middleware;

use App\Desktop\DesktopMode;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Desktop-only routes don't exist in the web version.
 */
class EnsureRunningNatively
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(DesktopMode::running(), 404);

        return $next($request);
    }
}
