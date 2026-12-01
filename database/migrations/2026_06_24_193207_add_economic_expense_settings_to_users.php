<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('economic_expense_journal_number')->nullable()->after('economic_agreement_grant_token');
            $table->unsignedInteger('economic_expense_contra_account')->nullable()->after('economic_expense_journal_number');
        });

        Schema::table('expense_category_settings', function (Blueprint $table) {
            $table->unsignedInteger('economic_account_number')->nullable()->after('vat_deductible_rate');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['economic_expense_journal_number', 'economic_expense_contra_account']);
        });

        Schema::table('expense_category_settings', function (Blueprint $table) {
            $table->dropColumn('economic_account_number');
        });
    }
};
