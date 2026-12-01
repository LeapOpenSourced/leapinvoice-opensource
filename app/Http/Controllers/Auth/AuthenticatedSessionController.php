<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\PerfexConnectionHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    use PerfexConnectionHelper;

    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    public function partner(): View
    {
        return view('auth.partner-login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user(); // now safe (credentials valid but session not final yet)

        // 1. Check 2FA FIRST
        if ($user->google2fa_enabled) {

            $trustedHash = hash('sha256', $user->id.$request->ip());

            if ($request->cookie('trusted_device') !== $trustedHash) {

                // DO NOT fully log in yet
                Auth::logout();

                session([
                    '2fa:user:id' => $user->id,
                ]);

                return redirect()->route('2fa.challenge');
            }
        }

        $request->session()->regenerate();

        $this->retrieveAccountTenantInfo($user->tenant_id);

        return redirect()->intended(
            route('dashboard', ['locale' => app()->getLocale()], false)
        );
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
