<?php

use App\Models\User;
use App\Support\Countries;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;

function registrationData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Test User',
        'account_type' => 'business',
        'business_name' => 'Test Company',
        'country' => Countries::idFor('DK'),
        'email' => 'new@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ], $overrides);
}

it('is off by default', function () {
    expect(config('auth.email_verification'))->toBeFalse();
});

it('lets unverified users into the app when off', function () {
    $user = companyUser(['email_verified_at' => null]);

    $this->actingAs($user)->get(route('dashboard'))->assertOk();
    $this->actingAs($user)->get(route('verification.notice'))
        ->assertRedirect(route('dashboard', absolute: false));
});

it('sends no verification email and records new users as verified when off', function () {
    Notification::fake();

    $this->post(route('register'), registrationData())->assertRedirect(route('dashboard', absolute: false));

    $user = User::where('email', 'new@example.com')->first();
    Notification::assertNotSentTo($user, VerifyEmail::class);
    expect($user->email_verified_at)->not->toBeNull();

    // Switching verification on later doesn't lock this user out.
    config(['auth.email_verification' => true]);
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('requires verification when switched on', function () {
    config(['auth.email_verification' => true]);
    Notification::fake();

    $this->post(route('register'), registrationData());

    $user = User::where('email', 'new@example.com')->first();
    Notification::assertSentTo($user, VerifyEmail::class);
    expect($user->email_verified_at)->toBeNull();

    // An onboarded but unverified user is stopped at the dashboard.
    $unverified = companyUser(['email_verified_at' => null]);
    $this->actingAs($unverified)->get(route('dashboard'))
        ->assertRedirect(route('verification.notice'));
});
