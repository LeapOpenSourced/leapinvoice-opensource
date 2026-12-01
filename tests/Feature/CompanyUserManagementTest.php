<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('account owner can add a company user', function () {
    $owner = companyUser([
        'identification' => 'DK12345678',
        'currencies' => ['EUR'],
    ]);

    $response = $this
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
    expect($createdUser->slug)->toBe($owner->slug);
    // Team members are regular users, not admins or owners.
    expect($createdUser->is_admin)->toBeFalse();
    expect($createdUser->is_owner)->toBeFalse();
    expect($createdUser->identification)->toBe($owner->identification);
    expect((int) $createdUser->country)->toBe((int) $owner->country);

    $this->assertTrue(Hash::check('Password123!', $createdUser->password));
});

test('account owner can delete another company user', function () {
    $owner = companyUser();
    $member = companyUser(['is_owner' => false], $owner->tenant);

    $response = $this
        ->actingAs($owner)
        ->delete(route('profile.users.destroy', ['locale' => 'en', 'member' => $member]));

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit', ['locale' => 'en']));

    $this->assertNull($member->fresh());
});

test('non-owner cannot delete account creator', function () {
    $creator = companyUser();
    $addedUser = companyUser(['is_owner' => false], $creator->tenant);

    $response = $this
        ->actingAs($addedUser)
        ->from(route('profile.edit', ['locale' => 'en']))
        ->delete(route('profile.users.destroy', ['locale' => 'en', 'member' => $creator]));

    $response
        ->assertSessionHasErrorsIn('companyUserActions', 'company_users')
        ->assertRedirect(route('profile.edit', ['locale' => 'en']));

    $this->assertNotNull($creator->fresh());
});

test('owner cannot delete a user from another company', function () {
    $owner = companyUser();
    $stranger = companyUser(['is_owner' => false]);

    $this->actingAs($owner)
        ->delete(route('profile.users.destroy', ['locale' => 'en', 'member' => $stranger]))
        ->assertNotFound();

    $this->assertNotNull($stranger->fresh());
});

test('newly promoted owner can delete the original creator', function () {
    $creator = companyUser();
    $addedUser = companyUser(['is_owner' => false], $creator->tenant);

    $transferResponse = $this
        ->actingAs($creator)
        ->post(route('profile.users.transfer-ownership', ['locale' => 'en', 'member' => $addedUser]));

    $transferResponse
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit', ['locale' => 'en']));

    expect($creator->fresh()->is_owner)->toBeFalse();
    expect($addedUser->fresh()->is_owner)->toBeTrue();

    $deleteResponse = $this
        ->actingAs($addedUser->fresh())
        ->delete(route('profile.users.destroy', ['locale' => 'en', 'member' => $creator]));

    $deleteResponse
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit', ['locale' => 'en']));

    $this->assertNull($creator->fresh());
});
