<?php

namespace App\Http\Middleware;

use App\Helpers\DbHelper;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class TenantDbCheck
{
    use DbHelper;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Run db checks
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        try {

            $db->table($slug.'_tblclients')->get();
        } catch (\Throwable $e) {
            return redirect()
                ->route('tenant.pending', ['locale' => app()->getLocale()])
                ->with('info', 'Your database is still being prepared.');

        }

        return $next($request);
    }
}
