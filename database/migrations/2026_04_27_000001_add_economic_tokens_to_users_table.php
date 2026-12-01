<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('economic_app_secret_token')->nullable()->after('is_owner');
            $table->text('economic_agreement_grant_token')->nullable()->after('economic_app_secret_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['economic_app_secret_token', 'economic_agreement_grant_token']);
        });
    }
};
