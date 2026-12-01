<?php

it('redirects the root URL to the localized landing page', function () {
    $this->get('/')->assertRedirect(route('landing', ['locale' => 'en']));
});

it('renders the landing page', function () {
    $this->get(route('landing', ['locale' => 'en']))->assertOk();
});
