<?php

use App\Support\Branding;

it('shows the configured name and colour on the login page', function () {
    config([
        'branding.name' => 'Acme Invoicing',
        'branding.color' => 'indigo',
    ]);

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('<title>Acme Invoicing</title>', false)
        ->assertSee('Acme Invoicing')
        ->assertDontSee('Leap<span', false)
        // indigo-600 is rgb(79 70 229)
        ->assertSee('--brand-600: 79 70 229;', false)
        ->assertSee('<meta name="theme-color" content="#4f46e5">', false);
});

it('renders a configured logo instead of the name', function () {
    config(['branding.logo' => 'branding/logo.svg', 'branding.name' => 'Acme']);

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('src="'.asset('branding/logo.svg').'"', false)
        ->assertSee('alt="Acme"', false);
});

it('accepts full URLs for images', function () {
    expect(Branding::url('https://cdn.example.com/logo.png'))->toBe('https://cdn.example.com/logo.png')
        ->and(Branding::url('/branding/logo.png'))->toBe(asset('branding/logo.png'))
        ->and(Branding::url(null))->toBeNull();
});

it('falls back to the default palette for an unknown colour name', function () {
    config(['branding.color' => 'not-a-colour']);

    expect(Branding::hex(600))->toBe('#0d9488');
});

it('uses the brand name and mark in the app sidebar', function () {
    config(['branding.name' => 'Acme Invoicing', 'branding.logo_mark' => 'branding/mark.svg']);

    $this->actingAs(companyUser())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Acme Invoicing')
        ->assertSee('src="'.asset('branding/mark.svg').'"', false);
});

it('can turn off the marketing site', function () {
    config(['branding.marketing_site' => false]);

    $this->get(route('landing', ['locale' => 'en']))->assertRedirect(route('login', ['locale' => 'en']));
    $this->get(route('seo.best_invoice_software', ['locale' => 'en']))->assertNotFound();
    $this->get(route('blog.index'))->assertNotFound();
    $this->get(route('sitemap'))->assertNotFound();

    $this->actingAs(companyUser())
        ->get(route('landing', ['locale' => 'en']))
        ->assertRedirect(route('dashboard', ['locale' => 'en']));
});

it('turns the marketing site off by default', function () {
    expect(config('branding.marketing_site'))->toBeFalse();
    $this->get(route('landing', ['locale' => 'en']))->assertRedirect();
});

it('ships neutral legal templates instead of a real company\'s texts', function () {
    $this->get(route('terms.show', ['locale' => 'en']))
        ->assertOk()
        ->assertSee('[company name]')
        ->assertDontSee('UNI SOFTWARE');
    $this->get(route('policy.show', ['locale' => 'en']))
        ->assertOk()
        ->assertSee('[company name]')
        ->assertDontSee('UNI SOFTWARE');
});

it('serves legal pages from BRAND_LEGAL_PATH when present', function () {
    $dir = sys_get_temp_dir().'/brand-legal-'.uniqid();
    mkdir($dir);
    file_put_contents($dir.'/terms-of-services.md', "---\ntitle: Acme Terms\n---\n\nAcme's own terms apply.\n");
    config(['branding.legal_path' => $dir]);

    $this->get(route('terms.show', ['locale' => 'en']))
        ->assertOk()
        ->assertSee("Acme's own terms apply.", false);

    unlink($dir.'/terms-of-services.md');
    rmdir($dir);
});
