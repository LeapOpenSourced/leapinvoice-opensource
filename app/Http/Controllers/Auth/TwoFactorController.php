<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\PerfexConnectionHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;
use Str;

class TwoFactorController extends Controller
{
    use PerfexConnectionHelper;

    public function settings()
    {
        $user = auth()->user();

        $google2fa = new Google2FA;

        if (! $user->google2fa_secret) {
            $user->google2fa_secret = $google2fa->generateSecretKey();
            $user->save();
        }

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $user->google2fa_secret
        );

        return view('auth.2fa-settings', [
            'user' => $user,
            'qrCodeUrl' => $qrCodeUrl,
        ]);
    }

    public function enable(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $user = auth()->user();

        $google2fa = new Google2FA;

        $valid = $google2fa->verifyKey(
            $user->google2fa_secret,
            $request->otp
        );

        if (! $valid) {
            return back()->withErrors([
                'otp' => 'Invalid authentication code.',
            ]);
        }

        $user->update([
            'google2fa_enabled' => true,
            'google2fa_confirmed_at' => now(),
            'google2fa_recovery_codes' => $this->generateRecoveryCodes(),
        ]);

        return back()->with('success', 'Two-factor authentication enabled.');
    }

    public function disable(Request $request)
    {
        $user = $request->user();

        if (! password_verify($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Password confirmation failed.',
            ]);
        }

        $user->update([
            'google2fa_enabled' => false,
            'google2fa_secret' => null,
            'google2fa_confirmed_at' => null,
            'google2fa_recovery_codes' => null,
        ]);

        Auth::logoutOtherDevices($request->password);

        // activity()
        //     ->causedBy($user)
        //    ->log('Disabled two-factor authentication');

        return back()->with('success', 'Two-factor authentication has been disabled.');
    }

    public function challenge()
    {
        return view('auth.2fa-challenge');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string'],
            'mode' => ['nullable', 'in:otp,recovery'],
        ]);

        $userId = session('2fa:user:id');

        if (! $userId) {
            return redirect('/login');
        }

        $user = User::findOrFail($userId);

        $google2fa = new Google2FA;

        $valid = false;

        // =========================
        // MODE 1: OTP VALIDATION
        // =========================
        if ($request->mode !== 'recovery') {

            $valid = $google2fa->verifyKey(
                $user->google2fa_secret,
                $request->otp
            );
        }

        // =========================
        // MODE 2: RECOVERY CODES
        // =========================
        if (! $valid && $request->mode === 'recovery') {

            $recoveryCodes = $user->google2fa_recovery_codes ?? [];

            if (in_array($request->otp, $recoveryCodes)) {
                /*
                $remainingCodes = array_values(array_filter(
                    $recoveryCodes,
                    fn ($code) => $code !== $request->otp
                ));

                $user->update([
                    'google2fa_recovery_codes' => $remainingCodes,
                ]);*/

                $user->update([
                    'google2fa_enabled' => false,
                    'google2fa_secret' => null,
                    'google2fa_confirmed_at' => null,
                    'google2fa_recovery_codes' => null,
                ]);

                $valid = true;
            }
        }

        // fallback: auto-detect recovery code if OTP fails
        if (! $valid) {

            $recoveryCodes = $user->google2fa_recovery_codes ?? [];

            if (in_array($request->otp, $recoveryCodes)) {

                $remainingCodes = array_values(array_filter(
                    $recoveryCodes,
                    fn ($code) => $code !== $request->otp
                ));

                $user->update([
                    'google2fa_recovery_codes' => $remainingCodes,
                ]);

                $valid = true;
            }
        }

        if (! $valid) {
            return back()->withErrors([
                'otp' => 'Invalid authentication code.',
            ]);
        }

        Auth::login($user);

        $this->retrieveAccountTenantInfo($user->tenant_id);

        session()->forget('2fa:user:id');

        if ($request->remember_device) {
            cookie()->queue(
                'trusted_device',
                hash('sha256', $user->id.$request->ip()),
                60 * 24 * 30
            );
        }

        return redirect()->intended('/en/dashboard');
    }

    protected function generateRecoveryCodes(): array
    {
        return collect(range(1, 8))
            ->map(fn () => strtoupper(Str::random(10)))
            ->toArray();
    }
}
