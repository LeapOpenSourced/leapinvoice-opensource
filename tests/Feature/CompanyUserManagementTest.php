<?php

use App\Http\Middleware\TenantDbCheck;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('authenticated user can add a full-access company user', function () {
    $owner = User::factory()->create([
        'tenant_id' => 9999,
        'identification' => 'DK12345678',
        'country' => 208,
        'default_currency' => 1,
        'currencies' => ['EUR'],
        'is_admin' => true,
        'is_owner' => true,
        'onboarding_completed' => 1,
    ]);

    $response = $this
        ->withoutMiddleware([TenantDbCheck::class])
        ->actingAs($owner)
        ->post(route('profile.users.store', ['locale' => 'en']), [
            'team_name' => 'Teammate User',
            'team_email' => 'teammate@example.com',
            'team_password' => 'Password123!',
            'team_password_confirmation' => 'Password123!',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit', ['locale' => 'en']));

    $createdUser = User::query()->where('email', 'teammate@example.com')->first();

    expect($createdUser)->not()->toBeNull();
    expect($createdUser->tenant_id)->toBe($owner->tenant_id);
    expect($createdUser->is_admin)->toBeTrue();
    expect($createdUser->is_owner)->toBeFalse();
    expect($createdUser->identification)->toBe($owner->identification);
    expect($createdUser->country)->toBe($owner->country);
    expect($createdUser->onboarding_completed)->toBe(1);

    $this->assertTrue(Hash::check('Password123!', $createdUser->password));
});

test('account owner can delete another company user', function () {
    $owner = User::factory()->create([
        'tenant_id' => 777,
        'is_owner' => true,
    ]);
    $member = User::factory()->create([
        'tenant_id' => 777,
        'is_owner' => false,
    ]);

    $response = $this
        ->withoutMiddleware([TenantDbCheck::class])
        ->actingAs($owner)
        ->delete(route('profile.users.destroy', ['locale' => 'en', 'member' => $member]));

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit', ['locale' => 'en']));

    $this->assertNull($member->fresh());
});

test('non-owner cannot delete account creator', function () {
    $creator = User::factory()->create([
        'tenant_id' => 888,
        'is_owner' => true,
    ]);
    $addedUser = User::factory()->create([
        'tenant_id' => 888,
        'is_owner' => false,
    ]);

    $response = $this
        ->withoutMiddleware([TenantDbCheck::class])
        ->actingAs($addedUser)
        ->from(route('profile.edit', ['locale' => 'en']))
        ->delete(route('profile.users.destroy', ['locale' => 'en', 'member' => $creator]));

    $response
        ->assertSessionHasErrorsIn('companyUserActions', 'company_users')
        ->assertRedirect(route('profile.edit', ['locale' => 'en']));

    $this->assertNotNull($creator->fresh());
});

test('newly promoted owner can delete the original creator', function () {
    $creator = User::factory()->create([
        'tenant_id' => 999,
        'is_owner' => true,
    ]);
    $addedUser = User::factory()->create([
        'tenant_id' => 999,
        'is_owner' => false,
    ]);

    $transferResponse = $this
        ->withoutMiddleware([TenantDbCheck::class])
        ->actingAs($creator)
        ->post(route('profile.users.transfer-ownership', ['locale' => 'en', 'member' => $addedUser]));

    $transferResponse
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit', ['locale' => 'en']));

    expect($creator->fresh()->is_owner)->toBeFalse();
    expect($addedUser->fresh()->is_owner)->toBeTrue();

    $deleteResponse = $this
        ->withoutMiddleware([TenantDbCheck::class])
        ->actingAs($addedUser->fresh())
        ->delete(route('profile.users.destroy', ['locale' => 'en', 'member' => $creator]));

    $deleteResponse
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit', ['locale' => 'en']));

    $this->assertNull($creator->fresh());
});
