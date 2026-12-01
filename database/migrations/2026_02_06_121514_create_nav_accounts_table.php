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
        Schema::create('nav_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();

            $table->text('nav_login')->nullable();
            $table->text('nav_password')->nullable();
            $table->text('nav_tax')->nullable();
            $table->text('nav_sign_key')->nullable();
            $table->text('nav_ex_key')->nullable();
            $table->text('nav_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nav_accounts');
    }
};
