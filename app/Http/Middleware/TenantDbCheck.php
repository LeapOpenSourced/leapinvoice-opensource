<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class TenantDbCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $slug = Session::get('tenant.slug');

        // Sessions that skipped the login flow (e.g. "remember me" after the
        // session expired) have no tenant yet; restore it from the user.
        if (! $slug && ($tenant = Tenant::find($request->user()?->tenant_id))) {
            Session::put('tenant', [
                'id' => $tenant->id,
                'client_id' => null,
                'slug' => $tenant->slug,
                'dsn' => null,
            ]);
            Session::put('tenant_synced', true);
            $slug = $tenant->slug;
        }

        if (! $slug || ! Tenant::where('slug', $slug)->exists()) {
            return redirect()
                ->route('tenant.sync', ['locale' => app()->getLocale()])
                ->with('info', 'Your account is not yet linked to a company. Please sync to continue.');
        }

        return $next($request);
    }
}
