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
        Schema::table('bank_statement_files', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('expense_id')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_statements', function (Blueprint $table) {
            $table->dropColumn('tenant_id');
            $table->dropColumn('expense_id');
            //
        });
    }
};
