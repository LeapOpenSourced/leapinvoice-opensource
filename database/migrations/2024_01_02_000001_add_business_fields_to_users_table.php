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
        Schema::table('users', function (Blueprint $table) {
            $table->string('business_name')->nullable()->after('name');
            $table->string('business_address')->nullable()->after('business_name');
            $table->string('business_city')->nullable()->after('business_address');
            $table->string('business_state')->nullable()->after('business_city');
            $table->string('business_postal_code')->nullable()->after('business_state');
            $table->string('business_country')->nullable()->after('business_postal_code');
            $table->string('business_phone')->nullable()->after('business_country');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'business_name',
                'business_address',
                'business_city',
                'business_state',
                'business_postal_code',
                'business_country',
                'business_phone',
            ]);
        });
    }
};
