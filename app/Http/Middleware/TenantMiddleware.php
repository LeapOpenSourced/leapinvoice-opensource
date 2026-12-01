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
                ->with('info', 'Your account is not yet linked to a company. Please sync to continue.');
        }

        $routeName = $request->route()?->getName();

        if ($routeName && ! $authUser->tax_on) {
            if (Str::is('vats.*', $routeName) || Str::is('taxes.*', $routeName)) {
                abort(403, __('http_messages.tax_feature_disabled'));
            }
        }

        return $next($request);
    }
}
