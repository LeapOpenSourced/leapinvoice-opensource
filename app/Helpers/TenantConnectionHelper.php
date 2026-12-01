<?php

namespace App\Helpers;

use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantProvisioner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

/**
 * Tenant lifecycle and session bootstrap. Tenant data lives in the
 * application's own database, scoped by the tenant slug.
 */
trait TenantConnectionHelper
{
    use DbHelper;

    protected function checkDbConnection(): bool
    {
        $slug = Session::get('tenant.slug');

        return $slug !== null && Tenant::where('slug', $slug)->exists();
    }

    private function forceLogout()
    {
        if (Auth::check()) {
            Auth::logout();
        }

        Session::invalidate();
        Session::regenerateToken();
    }

    /**
     * Create a tenant for a user that has none yet.
     */
    private function syncAccount()
    {
        /** @var User $authUser */
        $authUser = Auth::user();

        if ($authUser->tenant_id && Tenant::whereKey($authUser->tenant_id)->exists()) {
            return ['msg' => 'Tenant already exists.', 'success' => true, 'tenant_id' => $authUser->tenant_id];
        }

        $result = $this->createTenant($authUser->business_name ?: $authUser->name);

        if ($result['success']) {
            $authUser->update(['tenant_id' => $result['tenant_id']]);
        }

        return $result;
    }

    /**
     * @return array{msg: string, success: bool, tenant_id?: int}
     */
    protected function createTenant(?string $name): array
    {
        try {
            $tenant = app(TenantProvisioner::class)->create((string) $name);

            return ['msg' => 'Tenant created!', 'success' => true, 'tenant_id' => $tenant->id];
        } catch (\Throwable $e) {
            Log::error('Tenant creation failed: '.$e->getMessage());

            return ['msg' => 'Unknown error occurred', 'success' => false];
        }
    }

    public function removeAccount(int $tenant_id)
    {
        $tenant = Tenant::find($tenant_id);

        if ($tenant) {
            app(TenantProvisioner::class)->delete($tenant);
        }
    }

    protected function retrieveAccountTenantInfo($tenant_id)
    {
        $tenant = $tenant_id ? Tenant::find($tenant_id) : null;

        if (! $tenant) {
            Session::put('tenant_synced', false);

            return redirect()->route('tenant.sync', ['locale' => app()->getLocale()])
                ->with('error', 'Your account has no company yet. Please sync to continue.');
        }

        Session::put('tenant', [
            'id' => $tenant->id,
            'client_id' => null,
            'slug' => $tenant->slug,
            'dsn' => null,
        ]);
        Session::put('tenant_synced', true);
        Session::save();

        if (Auth::check() && Auth::user()->slug !== $tenant->slug) {
            Auth::user()->forceFill(['slug' => $tenant->slug])->save();
        }

        return true;
    }
}
