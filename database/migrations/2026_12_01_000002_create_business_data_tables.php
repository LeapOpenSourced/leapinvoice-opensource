<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Business data tables (clients, invoices, credit notes, expenses, ...).
 *
 * These replace the tables the hosted product kept in an external CRM.
 * Column names are kept from that schema so the query helpers and views
 * did not have to change. Every per-tenant table has a tenant_slug that
 * App\Support\TenantQuery filters on and stamps on insert.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- Global reference data ------------------------------------

        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 10)->unique(); // ISO 4217 code, e.g. "DKK"
            $table->string('symbol', 10)->nullable();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->id('country_id');
            $table->char('iso2', 2)->nullable()->unique();
            $table->string('short_name', 100);
            $table->string('long_name', 150);
        });

        // ---- Per-tenant data ------------------------------------------

        Schema::create('tenant_options', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->string('name', 191);
            $table->text('value')->nullable();
            $table->boolean('autoload')->default(true);
            $table->unique(['tenant_slug', 'name']);
        });

        Schema::create('payment_modes', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->boolean('selected_by_default')->default(false);
        });

        Schema::create('taxes', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->string('name', 100);
            $table->decimal('taxrate', 10, 2)->default(0);
        });

        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->string('name', 191);
            $table->text('description')->nullable();
        });

        Schema::create('clients', function (Blueprint $table) {
            $table->id('userid');
            $table->string('tenant_slug')->index();
            $table->string('company', 191)->nullable();
            $table->string('vat', 50)->nullable();
            $table->unsignedBigInteger('default_currency')->default(0);
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('zip', 15)->nullable();
            $table->unsignedBigInteger('country')->default(0); // countries.country_id
            $table->dateTime('datecreated')->nullable();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->unsignedBigInteger('clientid')->index();
            $table->unsignedInteger('number')->default(0);
            $table->string('prefix', 50)->nullable();
            $table->unsignedTinyInteger('number_format')->default(0);
            $table->string('formatted_number', 100)->nullable()->index();
            $table->string('hash', 32)->nullable();
            $table->text('token')->nullable(); // JSON snapshot of currency rates
            $table->date('date');
            $table->date('duedate')->nullable();
            $table->dateTime('datecreated')->nullable();
            $table->unsignedBigInteger('currency');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('total_tax', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->nullable();
            $table->decimal('adjustment', 15, 2)->nullable();
            // 1 unpaid, 2 paid, 3 partially paid, 4 overdue, 5 cancelled, 6 draft
            $table->unsignedTinyInteger('status')->default(1);
            $table->text('clientnote')->nullable(); // holds the payment mode id
            $table->text('adminnote')->nullable();
            $table->unsignedBigInteger('addedfrom')->nullable();
            $table->text('allowed_payment_modes')->nullable();
            $table->unsignedBigInteger('sale_agent')->nullable();
            $table->string('billing_street', 200)->nullable();
            $table->string('billing_city', 100)->nullable();
            $table->string('billing_state', 100)->nullable();
            $table->string('billing_zip', 100)->nullable();
            $table->string('billing_country', 100)->nullable();
            $table->boolean('include_shipping')->default(false);
            $table->boolean('show_shipping_on_invoice')->default(true);
            $table->string('shipping_street', 200)->nullable();
            $table->string('shipping_city', 100)->nullable();
            $table->string('shipping_state', 100)->nullable();
            $table->string('shipping_zip', 100)->nullable();
            $table->string('shipping_country', 100)->nullable();
            $table->unsignedInteger('recurring')->default(0);
            $table->string('recurring_type', 10)->nullable();
            $table->boolean('custom_recurring')->default(false);
            $table->unsignedBigInteger('is_recurring_from')->nullable();
        });

        Schema::create('itemables', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->unsignedBigInteger('rel_id');
            $table->string('rel_type', 15); // "invoice" or "credit_note"
            $table->text('description');
            $table->text('long_description')->nullable();
            $table->decimal('qty', 15, 2)->default(0);
            $table->decimal('rate', 15, 2)->default(0);
            $table->string('unit', 40)->nullable();
            $table->unsignedInteger('item_order')->nullable();
            $table->index(['rel_type', 'rel_id']);
        });

        Schema::create('item_taxes', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->unsignedBigInteger('itemid')->index();
            $table->unsignedBigInteger('rel_id');
            $table->string('rel_type', 20);
            $table->decimal('taxrate', 15, 2)->default(0);
            $table->string('taxname', 100);
            $table->index(['rel_type', 'rel_id']);
        });

        Schema::create('invoice_payment_records', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->unsignedBigInteger('invoiceid')->index();
            $table->decimal('amount', 15, 2);
            $table->unsignedBigInteger('paymentmode')->nullable(); // payment_modes.id
            $table->date('date');
            $table->dateTime('daterecorded');
            $table->text('note')->nullable();
        });

        Schema::create('credit_notes', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->unsignedBigInteger('clientid')->index();
            $table->unsignedInteger('number')->default(0);
            $table->string('prefix', 50)->nullable();
            $table->unsignedTinyInteger('number_format')->default(0);
            $table->string('formatted_number', 100)->nullable();
            $table->date('date');
            $table->dateTime('datecreated')->nullable();
            $table->unsignedBigInteger('currency');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('total_tax', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('adjustment', 15, 2)->nullable();
            $table->text('clientnote')->nullable(); // holds the payment mode id
            $table->text('adminnote')->nullable();
            $table->unsignedBigInteger('addedfrom')->nullable();
            // 1 open, 2 closed, 3 void
            $table->unsignedTinyInteger('status')->default(1);
            // The invoice this credit note was raised against.
            $table->unsignedBigInteger('reference_no')->nullable()->index();
            $table->string('billing_street', 200)->nullable();
            $table->string('billing_city', 100)->nullable();
            $table->string('billing_state', 100)->nullable();
            $table->string('billing_zip', 100)->nullable();
            $table->string('billing_country', 100)->nullable();
            $table->boolean('include_shipping')->default(false);
            $table->boolean('show_shipping_on_credit_note')->default(true);
            $table->boolean('show_shipping_on_invoice')->default(true);
            $table->string('shipping_street', 200)->nullable();
            $table->string('shipping_city', 100)->nullable();
            $table->string('shipping_state', 100)->nullable();
            $table->string('shipping_zip', 100)->nullable();
            $table->string('shipping_country', 100)->nullable();
        });

        Schema::create('applied_credits', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->unsignedBigInteger('invoice_id')->index();
            $table->unsignedBigInteger('credit_id')->index(); // credit_notes.id
            $table->date('date');
            $table->dateTime('date_applied');
            $table->unsignedBigInteger('staff_id')->default(0);
            $table->decimal('amount', 15, 2);
        });

        Schema::create('credit_note_refunds', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->unsignedBigInteger('credit_note_id')->index();
            $table->unsignedBigInteger('staff_id')->default(0);
            $table->date('refunded_on');
            $table->string('payment_mode', 100)->nullable(); // payment mode name
            $table->text('note')->nullable();
            $table->decimal('amount', 15, 2);
            $table->dateTime('created_at')->nullable();
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug')->index();
            $table->unsignedBigInteger('category')->default(0);
            $table->unsignedBigInteger('currency');
            $table->decimal('amount', 15, 2);
            $table->decimal('tax', 15, 2)->nullable()->default(0);
            $table->decimal('tax2', 15, 2)->nullable()->default(0);
            $table->string('reference_no', 100)->nullable();
            $table->text('note')->nullable();
            $table->string('expense_name', 191)->nullable();
            $table->unsignedBigInteger('clientid')->default(0);
            // Bank statement file id when imported from a statement, else 0.
            $table->unsignedBigInteger('project_id')->default(0);
            $table->boolean('billable')->nullable()->default(false);
            $table->unsignedBigInteger('paymentmode')->nullable(); // payment_modes.id
            $table->date('date');
            $table->string('recurring', 20)->nullable();
            $table->unsignedInteger('repeat_every_custom')->nullable();
            $table->string('repeat_type_custom', 10)->nullable();
            $table->boolean('create_invoice_billable')->nullable()->default(false);
            // Source: 1 manual, 2 has attachments, 3 pending invoice request, 4 bank statement
            $table->unsignedTinyInteger('addedfrom')->default(1);
            $table->dateTime('dateadded')->nullable();
            $table->index(['tenant_slug', 'date']);
        });
    }

    public function down(): void
    {
        foreach ([
            'expenses', 'credit_note_refunds', 'applied_credits', 'credit_notes',
            'invoice_payment_records', 'item_taxes', 'itemables', 'invoices',
            'clients', 'expense_categories', 'taxes', 'payment_modes',
            'tenant_options', 'countries', 'currencies',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
