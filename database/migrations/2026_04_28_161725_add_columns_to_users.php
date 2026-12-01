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
            //
            $table->dateTime('subscription_starts_at')->nullable();
            $table->dateTime('subscription_ends_at')->nullable();
            $table->string('subscription_status')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn('subscription_starts_at');
            $table->dropColumn('subscription_ends_at');
            $table->dropColumn('subscription_status');

        });
    }
};
