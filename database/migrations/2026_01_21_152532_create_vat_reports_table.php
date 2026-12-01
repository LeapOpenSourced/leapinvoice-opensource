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
        Schema::create('vat_reports', function (Blueprint $table) {
            $table->id();

            // Owner of the VAT report
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Quarter and year
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('quarter'); // 1–4

            // VAT amounts
            $table->decimal('vat_collected', 12, 2)->default(0); // Output VAT
            $table->decimal('vat_paid', 12, 2)->default(0);      // Input VAT
            $table->decimal('vat_due', 12, 2)->default(0);       // VAT to pay/refund

            // Currency
            $table->string('currency', 3);

            // Status
            $table->string('status')->default('draft'); // draft, submitted, paid
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();

            // Prevent duplicate VAT reports for same user + year + quarter
            $table->unique(['user_id', 'year', 'quarter']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vat_reports');
    }
};
