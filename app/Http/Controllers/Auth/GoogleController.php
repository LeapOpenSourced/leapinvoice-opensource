<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\CustomerDbHelper;
use App\Helpers\PerfexConnectionHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Artisan;
use Auth;
use Exception;
use Hash;
use Http;
use Laravel\Socialite\Facades\Socialite;
use Log;
use Str;

class GoogleController extends Controller
{
    use CustomerDbHelper;
    use PerfexConnectionHelper;

    public function redirectToGoogle($locale)
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback($locale)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // 1. Find or create user
            $user = User::where('email', $googleUser->getEmail())->first();

            if (! $user) {

                $validator = $this->userRegistrationValidatorOAuth(
                    $googleUser->getName().' '.$googleUser->getId()
                );

                if (! $validator['success']) {
                    return back()
                        ->withErrors(['business_name' => $validator['msg']])
                        ->withInput();
                }

                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => Hash::make(Str::random(32)),
                    'tenant_id' => $validator['tenant_id'] ?? null,
                    'company_logo' => '',
                    'currencies' => [''],
                    'is_admin' => false,
                    'is_owner' => true,
                    'email_verified_at' => now(), // Google = verified
                ]);
            }

            // 2. Ensure email verification for existing users
            if (! $user->email_verified_at) {
                $user->update([
                    'email_verified_at' => now(),
                ]);
            }

            // 3. LOGIN FIRST (IMPORTANT FIX)
            Auth::login($user);
            request()->session()->regenerate();

            // 4. 2FA CHECK AFTER LOGIN (more stable)
            if ($user->google2fa_enabled) {

                $trustedHash = hash('sha256', $user->id.request()->ip());

                if (request()->cookie('trusted_device') !== $trustedHash) {

                    Auth::logout();

                    session([
                        '2fa:user:id' => $user->id,
                    ]);

                    return redirect()->route('2fa.challenge');
                }
            }

            // 5. Load tenant context
            $this->retrieveAccountTenantInfo($user->tenant_id);

            return redirect()->route('dashboard');

        } catch (\Throwable $e) {

            report($e);

            return redirect('en/login')
                ->with('error', __('http_messages.login_failed'));
        }
    }

    private function userRegistrationValidatorOAuth($business_name)
    {
        $perfexUrl = config('app.perfex.url');
        $perfexApiKey = config('app.perfex.api_key');

        $perfexClientId = config('app.perfex.client_id');
        try {
                    $businessName = Str::of($business_name)
                ->ascii()                     
                ->replaceMatches('/[^A-Za-z0-9 ]+/', '')
                ->squish()               
                ->toString();
            $response = $response = Http::asForm()
                ->withHeaders([
                    'Authorization' => $perfexApiKey,
                    'Accept' => 'application/json',
                ])
                ->post($perfexUrl.'saas/api/create_tenant/'.$perfexClientId, [
                    'name' => urlencode($businessName),
                    'slug' => round(microtime(true) * 1000),
                    'custom_domain' => round(microtime(true) * 1000).'.com',
                ]);

            if ($response->successful()) {
                Artisan::call('app:deploy-tenants');

                return ['msg' => 'Tenant created!', 'success' => true, 'tenant_id' => $response->json()['tenant_id'] ?? null];
            } else {
                Log::error('Perfex API call failed: '.$response->body());
                // Log the URL that was requested
                Log::error('Requested URL: '.$perfexUrl.'saas/api/create_tenant/'.$perfexClientId);

                return ['msg' => $response->body()->error ?? 'Invalid business name', 'success' => false];
            }
        } catch (Exception $e) {
            Log::error('Perfex API call failed: '.$e->getMessage());

            return ['msg' => 'Unknown error occurred', 'success' => false];
        }
    }
}
