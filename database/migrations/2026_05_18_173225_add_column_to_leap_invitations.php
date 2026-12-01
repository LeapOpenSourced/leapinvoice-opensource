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
        Schema::table('leap_invitations', function (Blueprint $table) {
            //
            $table->string('type')->default('access_request');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leap_invitations', function (Blueprint $table) {
            //
            $table->dropColumn('type');
        });
    }
};
