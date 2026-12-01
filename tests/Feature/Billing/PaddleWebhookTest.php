<?php

use App\Http\Controllers\PaddleWebhookController;
use App\Models\PaddleCustomer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

it('marks a user as pro when a successful Paddle webhook arrives', function () {
    Schema::dropIfExists('paddle_customers');

    Schema::create('paddle_customers', function (Blueprint $table) {
        $table->id();
        $table->string('paddle_id')->unique();
        $table->morphs('billable');
        $table->string('name')->nullable();
        $table->string('email')->nullable();
        $table->timestamp('trial_ends_at')->nullable();
        $table->timestamps();
    });

    $user = User::factory()->create(['is_pro' => false]);

    PaddleCustomer::create([
        'paddle_id' => 'cus_test_123',
        'billable_type' => User::class,
        'billable_id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
    ]);

    $request = Request::create('/billing/paddle-webhook', 'POST', [
        'event_type' => 'transaction.completed',
        'data' => [
            'customer_id' => 'cus_test_123',
            'status' => 'completed',
        ],
    ]);

    $controller = new PaddleWebhookController();
    $response = $controller($request);

    expect($response->getStatusCode())->toBe(200)
        ->and($user->fresh()->is_pro)->toBeTrue();
});

it('marks a user as pro and stores the activation date for subscription activation events', function () {
    Schema::dropIfExists('paddle_customers');

    Schema::create('paddle_customers', function (Blueprint $table) {
        $table->id();
        $table->string('paddle_id')->unique();
        $table->morphs('billable');
        $table->string('name')->nullable();
        $table->string('email')->nullable();
        $table->timestamp('trial_ends_at')->nullable();
        $table->timestamps();
    });

    $user = User::factory()->create(['is_pro' => false]);

    PaddleCustomer::create([
        'paddle_id' => 'cus_test_456',
        'billable_type' => User::class,
        'billable_id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
    ]);

    $startedAt = '2026-08-05T16:25:49.501899Z';

    $request = Request::create('/billing/paddle-webhook', 'POST', [
        'event_type' => 'subscription.activated',
        'data' => [
            'customer_id' => 'cus_test_456',
            'started_at' => $startedAt,
        ],
    ]);

    $controller = new PaddleWebhookController();
    $response = $controller($request);

    $freshUser = $user->fresh();

    expect($response->getStatusCode())->toBe(200)
        ->and($freshUser->is_pro)->toBeTrue()
        ->and($freshUser->subscription_status)->toBe('active')
        ->and($freshUser->subscription_starts_at->toIso8601String())->toBe(Carbon::parse($startedAt)->toIso8601String());
});

it('marks a user as canceled when a subscription canceled webhook arrives', function () {
    Schema::dropIfExists('paddle_customers');

    Schema::create('paddle_customers', function (Blueprint $table) {
        $table->id();
        $table->string('paddle_id')->unique();
        $table->morphs('billable');
        $table->string('name')->nullable();
        $table->string('email')->nullable();
        $table->timestamp('trial_ends_at')->nullable();
        $table->timestamps();
    });

    $user = User::factory()->create([
        'is_pro' => true,
        'subscription_status' => 'active',
    ]);

    PaddleCustomer::create([
        'paddle_id' => 'cus_test_789',
        'billable_type' => User::class,
        'billable_id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
    ]);

    $request = Request::create('/billing/paddle-webhook', 'POST', [
        'event_type' => 'subscription.canceled',
        'data' => [
            'id' => 'sub_123',
            'customer_id' => 'cus_test_789',
            'status' => 'canceled',
            'canceled_at' => '2026-08-06T10:00:00.000000Z',
        ],
    ]);

    $controller = new PaddleWebhookController();
    $response = $controller($request);

    $freshUser = $user->fresh();

    expect($response->getStatusCode())->toBe(200)
        ->and($freshUser->is_pro)->toBeFalse()
        ->and($freshUser->subscription_status)->toBe('canceled')
        ->and($freshUser->subscription_ends_at)->not->toBeNull();
});

it('marks a user as active when a subscription resumed webhook arrives', function () {
    Schema::dropIfExists('paddle_customers');

    Schema::create('paddle_customers', function (Blueprint $table) {
        $table->id();
        $table->string('paddle_id')->unique();
        $table->morphs('billable');
        $table->string('name')->nullable();
        $table->string('email')->nullable();
        $table->timestamp('trial_ends_at')->nullable();
        $table->timestamps();
    });

    $user = User::factory()->create([
        'is_pro' => false,
        'subscription_status' => 'canceled',
    ]);

    PaddleCustomer::create([
        'paddle_id' => 'cus_test_999',
        'billable_type' => User::class,
        'billable_id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
    ]);

    $request = Request::create('/billing/paddle-webhook', 'POST', [
        'event_type' => 'subscription.resumed',
        'data' => [
            'id' => 'sub_999',
            'customer_id' => 'cus_test_999',
            'status' => 'active',
            'started_at' => '2026-08-05T16:25:49.501899Z',
        ],
    ]);

    $controller = new PaddleWebhookController();
    $response = $controller($request);

    $freshUser = $user->fresh();

    expect($response->getStatusCode())->toBe(200)
        ->and($freshUser->is_pro)->toBeTrue()
        ->and($freshUser->subscription_status)->toBe('active')
        ->and($freshUser->subscription_ends_at)->toBeNull();
});
