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
        Schema::create('bank_statement_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // who uploaded
            $table->string('original_name');   // e.g., Granit_Statement_Mar.pdf
            $table->string('stored_path');     // e.g., storage/app/bank_statements/abc123.pdf
            $table->string('extension', 10);   // pdf, csv, mt940, etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_statement_files');
    }
};
