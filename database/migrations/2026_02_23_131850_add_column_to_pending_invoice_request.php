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
            $table->string('currency_name')->nullable()->after('user_email');
            $table->string('note')->nullable();
            $table->float('total')->nullable();
            $table->float('total_tax')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pending_invoice_requests', function (Blueprint $table) {
            //
            $table->dropColumn(['currency_name', 'note', 'total', 'total_tax']);
        });
    }
};
