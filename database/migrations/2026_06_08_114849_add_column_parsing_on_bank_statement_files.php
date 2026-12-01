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
        //
        Schema::table('bank_statement_files', function (Blueprint $table) {
            //
            $table->boolean('parsing')->default(false);
            $table->string('success')->nullable();
            $table->string('error')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('bank_statement_files', function (Blueprint $table) {
            //
            $table->dropColumn('parsing');
            $table->dropColumn('success');
            $table->dropColumn('error');

        });
    }
};
