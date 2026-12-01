<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pending_invoice_requests', function (Blueprint $table) {
            //
            $table->boolean('is_due')->default(false)->after('total_tax');
            $table->text('invoice_link')->nullable()->after('is_due');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pending_invoice_requests', function (Blueprint $table) {
            //
            $table->dropColumn(['is_due', 'invoice_link']);
        });
    }
};
