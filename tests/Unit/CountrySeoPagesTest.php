<?php

use Tests\TestCase;

uses(TestCase::class);

// These pages are part of the optional marketing site.
beforeEach(fn () => config(['branding.marketing_site' => true]));

it('renders country-specific best and free invoice software pages', function () {
    config(['app.locale' => 'hu']);

    $this->get('/best-invoice-software-in/united-states')
        ->assertOk()
        ->assertSee('<html lang="en">', false)
        ->assertSee('<title>Best invoice software in United States', false)
        ->assertSee('<meta name="robots" content="noindex, follow">', false)
        ->assertSee('href="'.url('/best-invoice-software-in/united-states').'"', false)
        ->assertSee('not been reviewed for United States');

    $this->get('/free-invoice-software-in/italy')
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, follow">', false)
        ->assertSee('<title>Free invoice software in Italy', false)
        ->assertDontSee('Sistema di Interscambio (SdI)');

    $this->get('/best-invoice-software-in/hungary')
        ->assertOk()
        ->assertSee('<meta name="robots" content="index, follow">', false)
        ->assertSee('NAV Online Számla')
        ->assertSee('Visit NAV Online Számla')
        ->assertSee('not included in the free plan');
});

it('returns 404 for an unknown country slug', function () {
    $this->get('/best-invoice-software-in/not-a-country')->assertNotFound();
});

it('lists country invoice software pages in the sitemap', function () {
    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee('/best-invoice-software-in/hungary')
        ->assertSee('/free-invoice-software-in/hungary')
        ->assertDontSee('/best-invoice-software-in/italy')
        ->assertDontSee('/best-invoice-software-in/united-states');
});
