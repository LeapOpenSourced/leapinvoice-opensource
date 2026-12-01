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
        Schema::create('file_expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('original_name');
            $table->string('stored_path');
            $table->string('extension');
            $table->unsignedBigInteger('tenant_id');
            $table->boolean('parsed')->default(false);
            $table->boolean('converted')->default(false);
            $table->boolean('parsing')->default(false);
            $table->boolean('success')->default(false);
            $table->text('error')->nullable();
            $table->boolean('notified')->default(false);
            //receipt or invoice
            $table->string('type')->default('others');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_expenses');
    }
};
