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
        Schema::create('nav_credit_notes', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_slug');
            $table->unsignedBigInteger('credit_note_id');
            $table->string('status');
            $table->boolean('synced')->default(0);
            $table->text('message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nav_credit_notes');
    }
};
