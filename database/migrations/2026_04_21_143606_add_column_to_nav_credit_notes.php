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
        Schema::table('nav_credit_notes', function (Blueprint $table) {
            //
            $table->string('credit_number')->nullable();
            $table->json('errors')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nav_credit_notes', function (Blueprint $table) {
            //
            $table->dropColumn('credit_number');
            $table->dropColumn('errors');

        });
    }
};
