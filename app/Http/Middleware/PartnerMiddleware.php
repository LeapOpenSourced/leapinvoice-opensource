<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PartnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authUser = Auth::user();
        if($authUser == null){
            return redirect()->route('login');
        }

        if (! $authUser->is_partner && ! $authUser->super_admin) {
            return redirect()->route('dashboard', ['locale' => app()->getLocale()]);
        }

        return $next($request);
    }
}
