<?php

use App\Models\User;

test('profile page is displayed', function () {
    $user = companyUser();

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertOk();
});

test('profile information can be updated', function () {
    $user = companyUser(['business_phone' => null]);

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Test User',
            'business_phone' => '+45 12 34 56 78',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit'));

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('+45 12 34 56 78', $user->business_phone);
});

test('the email address cannot be changed from the profile form', function () {
    $user = companyUser();
    $originalEmail = $user->email;

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Test User',
            'email' => 'someone-else@example.com',
        ])
        ->assertSessionHasNoErrors();

    $user->refresh();

    $this->assertSame($originalEmail, $user->email);
    $this->assertNotNull($user->email_verified_at);
});

test('user can delete their account', function () {
    $user = companyUser();

    $response = $this
        ->actingAs($user)
        ->delete(route('profile.destroy'), [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('a user without a company can delete their account', function () {
    $user = User::factory()->create(['tenant_id' => null, 'onboarding_completed' => 1]);

    $this->actingAs($user)
        ->delete(route('profile.destroy'), ['password' => 'password'])
        ->assertRedirect('/');

    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = companyUser();

    $response = $this
        ->actingAs($user)
        ->from(route('profile.edit'))
        ->delete(route('profile.destroy'), [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect(route('profile.edit'));

    $this->assertNotNull($user->fresh());
});
