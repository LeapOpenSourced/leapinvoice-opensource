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
            $table->boolean('is_pro')->default(false);
            $table->unsignedInteger('usage_limit')->default(5);
            $table->dateTime('usage_refresh')->default(now());
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn('is_pro');
            $table->dropColumn('usage_limit');
            $table->dropColumn('usage_refresh');

        });
    }
};
