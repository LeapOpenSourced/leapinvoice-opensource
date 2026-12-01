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
        Schema::create('bank_statement_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_statement_file_id')->constrained('bank_statement_files')->cascadeOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('currency')->nullable();
            $table->date('transaction_date')->nullable();
            $table->string('description')->nullable();
            $table->string('counterparty')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_statement_expenses');
    }
};
