<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
    {
        // 1. Drop Stripe's subscription tables
        Schema::dropIfExists('subscription_items');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('paddle_customers');

        // 2. Drop Stripe columns from users table (if present)
        Schema::table('users', function (Blueprint $table) {
            $columnsToDrop = array_filter([
                'stripe_id',
                'pm_type',
                'pm_last_four',
                'trial_ends_at'
            ], fn($column) => Schema::hasColumn('users', $column));

            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }

    public function down(): void
    {
        // No rollback needed since we are migrating permanently to Paddle
    }
};
