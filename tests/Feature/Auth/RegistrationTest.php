<?php

use App\Models\Tenant;
use App\Models\User;
use App\Support\Countries;

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post(route('register'), [
        'name' => 'Test User',
        'account_type' => 'business',
        'business_name' => 'Test Company',
        'country' => Countries::idFor('DK'),
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    // Registering provisions the user's company.
    $user = User::where('email', 'test@example.com')->first();
    expect(Tenant::find($user->tenant_id))->not->toBeNull()
        ->and($user->slug)->toBe(Tenant::find($user->tenant_id)->slug);
});
