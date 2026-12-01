<?php

namespace App\Services;

use App\Models\Tenant;
use App\Support\TenantQuery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Creates and removes tenants in the application's own database.
 */
class TenantProvisioner
{
    /**
     * Tables holding per-tenant business data, scoped by tenant_slug.
     */
    public const TENANT_TABLES = [
        'applied_credits',
        'credit_note_refunds',
        'item_taxes',
        'itemables',
        'invoice_payment_records',
        'credit_notes',
        'invoices',
        'expenses',
        'expense_categories',
        'clients',
        'payment_modes',
        'taxes',
        'tenant_options',
    ];

    /**
     * Settings rows the invoice numbering reads and updates; nothing else
     * creates them, so every tenant starts with these.
     */
    public const DEFAULT_OPTIONS = [
        'next_invoice_number' => '1',
        'invoice_prefix' => 'INV-',
    ];

    public function create(string $name): Tenant
    {
        return DB::transaction(function () use ($name) {
            $tenant = Tenant::create([
                'name' => Str::of($name)->squish()->limit(250, '')->toString() ?: 'Company',
                'slug' => $this->uniqueSlug(),
            ]);

            $this->seedDefaults($tenant->slug);

            return $tenant;
        });
    }

    public function delete(Tenant $tenant): void
    {
        DB::transaction(function () use ($tenant) {
            foreach (self::TENANT_TABLES as $table) {
                DB::table($table)->where('tenant_slug', $tenant->slug)->delete();
            }

            $tenant->delete();
        });
    }

    /**
     * Default rows every new tenant needs. Payment modes, taxes and expense
     * categories come from the onboarding templates instead.
     */
    public function seedDefaults(string $slug): void
    {
        foreach (self::DEFAULT_OPTIONS as $name => $value) {
            TenantQuery::table('tenant_options', $slug)
                ->updateOrInsert(['name' => $name], ['value' => $value]);
        }
    }

    private function uniqueSlug(): string
    {
        do {
            // Slugs were numeric timestamps under the old CRM backend; keep the format.
            $slug = (string) round(microtime(true) * 1000).random_int(10, 99);
        } while (Tenant::where('slug', $slug)->exists());

        return $slug;
    }
}
