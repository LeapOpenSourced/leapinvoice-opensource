<?php

namespace App\Http\Middleware;

use App\Helpers\CustomerDbHelper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OnboardingMiddleWare
{
    use CustomerDbHelper;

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

        if ($authUser && ! $authUser->is_partner && ! $authUser->onboarding_completed) {

            $allowedRoutes = [
                'onboarding.index',
                'onboarding.complete',
                'onboard.done',

                'customers.create',
                'customers.store',

                'modes.create',
                'modes.store',
            ];

            // Prevent redirect loops
            if ($request->routeIs($allowedRoutes)) {
                return $next($request);
            }

            // Step 1
            if ($authUser->default_currency === 0 || $authUser->default_language === null) {
                return redirect()->route('onboarding.index');
            }

            return redirect()->route('onboarding.complete');
        }

        return $next($request);
    }
}
