<?php

namespace App\Helpers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

trait PerfexConnectionHelper
{
    use DbHelper;
    //

    protected function initPerfexDsn($dsn, $slug)
    {
        if ($slug) {

        }
    }

    protected function checkDbConnection(): bool
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        try {

            $db->table($slug.'_tblclients')->get();

            return true;
        } catch (\Throwable $e) {
            return false;

        }
    }

    private function forceLogout()
    {
        if (Auth::check()) {
            Auth::logout();
        }

        Session::invalidate();
        Session::regenerateToken();
    }

    private function syncAccount()
    {
        $authUser = Auth::user();
        $perfexUrl = config('app.perfex.url');
        $perfexApiKey = config('app.perfex.api_key');

        $perfexClientId = config('app.perfex.client_id');
        try {
                // clear special characters
            $businessName = Str::of($authUser->business_name)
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

            Artisan::call('app:deploy-tenants');

            if ($response->successful()) {
                $authUser->update(['tenant_id' => $response->json()['tenant_id'] ?? null]);

                return ['msg' => 'Tenant created!', 'success' => true, 'tenant_id' => $response->json()['tenant_id'] ?? null];
            } else {
                Log::error('Perfex API call failed: '.$response->body());

                return ['msg' => $response->body()->error ?? 'Invalid business name', 'success' => false];
            }
        } catch (\Exception $e) {
            Log::error('Perfex API call failed: '.$e->getMessage());

            return ['msg' => 'Unknown error occurred', 'success' => false];
        }
    }

    public function removeAccount(int $tenant_id)
    {
        $perfexUrl = config('app.perfex.url');
        $perfexApiKey = config('app.perfex.api_key');

        try {
            $response = $response = Http::asForm()
                ->withHeaders([
                    'Authorization' => $perfexApiKey,
                    'Accept' => 'application/json',
                ])
                ->delete($perfexUrl.'saas/api/delete_tenant/'.$tenant_id, []);

            if ($response->successful()) {
            } else {
                Log::error('Perfex API call failed: '.$response->body());
            }
        } catch (\Exception $e) {
            Log::error('Perfex API call failed: '.$e->getMessage());

            return ['msg' => 'Unknown error occurred', 'success' => false];
        }
    }

    protected function retrieveAccountTenantInfo($tenant_id)
    {
        $perfexUrl = rtrim(config('app.perfex.url'), '/').'/';
        $perfexApiKey = config('app.perfex.api_key');

        // Perfex config missing → force logout + abort
        if (! $perfexUrl || ! $perfexApiKey) {
            $this->forceLogout();
            abort(500, 'Server is under repair. Please get back later. Thanks!');
        }

        try {
            $response = Http::asForm()
                ->timeout(60)
                ->withHeaders([
                    'Authorization' => $perfexApiKey,
                    'Accept' => 'application/json',
                ])
                ->get($perfexUrl.'saas/api/tenants/'.$tenant_id);

            // HTTP-level failure
            if ($response->failed()) {
                Log::error('Perfex API HTTP failure', [
                    'tenant_id' => $tenant_id,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                Session::put('tenant_synced', false);

                return redirect()->route('tenant.sync', ['locale' => app()->getLocale()])->with('error', $response->json()['error'] ?? 'Unable to reach tenant service. Please contact the admin.');
            }

            // Data-level validation
            $tenantInfo = $response->json()[0] ?? null;

            if (! $tenantInfo) {
                $this->forceLogout();
                abort(404, 'Tenant not found.');
            }

            if (empty($tenantInfo['dsn'])) {
                $this->forceLogout();
                abort(500, 'Tenant account needs configuration. Please contact the admin.');
            }

            // Store tenant session
            Session::put('tenant', [
                'id' => $tenantInfo['id'] ?? null,
                'client_id' => $tenantInfo['clientid'] ?? null,
                'slug' => $tenantInfo['slug'] ?? null,
                'dsn' => $tenantInfo['dsn'],
            ]);

            Session::put('tenant_synced', true);

            Session::save();

            return true;

        } catch (ConnectionException $e) {
            Log::error('Perfex API connection error', [
                'tenant_id' => $tenant_id,
                'error' => $e->getMessage(),
            ]);

            $this->forceLogout();
            abort(504, 'Tenant service timeout.');

        } catch (\Throwable $e) {
            Log::critical('Unexpected tenant bootstrap failure', [
                'tenant_id' => $tenant_id,
                'error' => $e->getMessage(),
            ]);

            $this->forceLogout();
            abort(500, 'Unexpected tenant initialization error.');
        }
    }
}
