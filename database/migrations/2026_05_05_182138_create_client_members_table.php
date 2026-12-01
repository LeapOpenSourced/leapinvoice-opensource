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
        Schema::create('client_members', function (Blueprint $table) {
            $table->id();
            // By tenant
            $table->unsignedBigInteger('tenant_id');

            $table->unsignedBigInteger('client_owner_id');
            $table->unsignedBigInteger('partner_id');

            $table->string('partnership_name')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_members');
    }
};
