<?php

use App\Support\Features;

describe('defaults', function () {
    it('keeps Google sign-in off', function () {
        expect(Features::googleLogin())->toBeFalse();

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Continue with Google');

        $this->get(route('google.redirect'))->assertNotFound();
        $this->get(route('google.callback'))->assertNotFound();
    });

    it('keeps the OAuth server, MCP and API off', function () {
        expect(Features::oauthServer())->toBeFalse();

        $this->get('/.well-known/oauth-authorization-server')->assertNotFound();
        $this->get('/oauth/callback?code=abc')->assertNotFound();
        $this->get('/oauth/authorize')->assertNotFound();
        $this->postJson('/oauth/token')->assertNotFound();
        $this->getJson('/api/mcp')->assertNotFound();
        $this->postJson('/api/mcp', ['method' => 'tools/list'])->assertNotFound();
        $this->postJson('/api/expenses')->assertNotFound();
    });

    it('hides the MCP section and its action in the profile', function () {
        $user = companyUser();

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertDontSee('MCP connections');

        $this->actingAs($user)
            ->patch(route('profile.mcp.token.toggle'))
            ->assertNotFound();
    });
});

it('needs Google credentials as well as the switch', function () {
    config(['services.google.enabled' => true, 'services.google.client_id' => null, 'services.google.client_secret' => null]);

    expect(Features::googleLogin())->toBeFalse();
    $this->get(route('login'))->assertDontSee('Continue with Google');
});

it('shows Google sign-in once it is set up', function () {
    config([
        'services.google.enabled' => true,
        'services.google.client_id' => 'test-client-id',
        'services.google.client_secret' => 'test-client-secret',
        'services.google.redirect' => 'http://localhost/en/auth/google/callback',
    ]);

    $this->get(route('login'))->assertSee('Continue with Google');

    $redirect = $this->get(route('google.redirect'));
    $redirect->assertRedirect();
    expect($redirect->headers->get('Location'))->toStartWith('https://accounts.google.com/');
});

it('exposes the OAuth discovery document and MCP section once enabled', function () {
    config(['services.passport.enabled' => true]);

    $this->getJson('/.well-known/oauth-authorization-server')
        ->assertOk()
        ->assertJsonPath('token_endpoint', url('/oauth/token'));

    $this->actingAs(companyUser())
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('MCP connections');
});
