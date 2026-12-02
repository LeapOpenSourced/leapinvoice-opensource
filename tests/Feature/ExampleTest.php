<?php

// The landing page belongs to the optional marketing site (off by default).

it('sends the root URL to login when the marketing site is off', function () {
    $this->get('/')->assertRedirect();
    $this->followingRedirects()->get('/')->assertOk()->assertSee('password');
});

it('redirects the root URL to the localized landing page when the marketing site is on', function () {
    config(['branding.marketing_site' => true]);

    $this->get('/')->assertRedirect(route('landing', ['locale' => 'en']));
});

it('renders the landing page when the marketing site is on', function () {
    config(['branding.marketing_site' => true]);

    $this->get(route('landing', ['locale' => 'en']))->assertOk();
});
