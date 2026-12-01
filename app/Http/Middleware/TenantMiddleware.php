<?php

namespace App\Http\Middleware;

use App\Helpers\InvoiceDbHelper;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use Str;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    use InvoiceDbHelper;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authUser = Auth::user();

        if ($authUser->slug == null) {
            $slug = Session::get('tenant.slug');
            $authUser->slug = $slug;
            $authUser->save();
        }

        if ($authUser->is_partner) {
            return redirect()->route('clients.index', ['locale' => app()->getLocale()]);
        }

        if ($authUser && $authUser->tenant_id === null) {
            // Redirect to a page where user can sync/migrate account
            return redirect()->route('tenant.sync', ['locale' => app()->getLocale()])
                ->with('info', 'Your account is not yet synced to the CRM. Please sync to continue.');
        }

        if ($authUser->parsing_limit_refresh < now()) {
            $authUser->update([
                'parsing_limit' => 3,
                'parsing_limit_refresh' => now()->addDays(30),
            ]);
        }

        if ($authUser->usage_refresh < now() && ! $authUser->is_pro) {
            $authUser->update([
                'usage_limit' => 5,
                'usage_refresh' => now()->addDays(7),
            ]);
        }

        $restrictedRoutes = [
            'invoices.store',
            'bank_statements.*',
        ];

        $routeName = $request->route()?->getName();

        if ($routeName) {
            if (! $authUser->tax_on) {

                if (Str::is('vats.*', $routeName) || Str::is('taxes.*', $routeName)) {
                    abort(403, __('http_messages.tax_feature_disabled'));
                }
            }

            foreach ($restrictedRoutes as $pattern) {

                if (Str::is($pattern, $routeName)) {

                    if ($request->isMethod('post')) {

                        if (! $authUser->is_pro && $authUser->usage_limit <= 0) {
                            return redirect()
                                ->route('billing.plans', ['locale' => app()->getLocale()])
                                ->with([
                                    'error' => __('http_messages.pro_only'),
                                    'reason' => 'pro_required',
                                ]);
                        }

                        continue;
                    }

                    if (! $authUser->is_pro) {
                        return redirect()
                            ->route('billing.plans', ['locale' => app()->getLocale()])
                            ->with([
                                'error' => __('http_messages.pro_only'),
                                'reason' => 'pro_required',
                            ]);
                    }

                }

            }
        }

        return $next($request);
    }
}
