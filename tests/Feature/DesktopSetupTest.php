<?php

use App\Desktop\ArraySettingsStore;
use App\Desktop\DesktopMode;
use App\Desktop\SettingsStore;
use App\Models\User;
use App\Providers\DesktopServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Http;

function runAsDesktopApp(array $settings = []): ArraySettingsStore
{
    config(['nativephp-internal.running' => true]);

    $store = new ArraySettingsStore($settings);
    app()->instance(SettingsStore::class, $store);
    app()->forgetInstance(DesktopMode::class);

    return $store;
}

it('does not exist in the web version', function () {
    $this->get(route('desktop.setup'))->assertNotFound();
    $this->post(route('desktop.setup.store'), ['mode' => 'local'])->assertNotFound();
});

it('shows the mode chooser in the desktop app', function () {
    runAsDesktopApp();

    $this->get(route('desktop.setup'))
        ->assertOk()
        ->assertSee('On this computer')
        ->assertSee('Connect to a server');
});

it('sets up local mode and sends a first user to registration', function () {
    $store = runAsDesktopApp();

    $this->post(route('desktop.setup.store'), ['mode' => 'local', 'ai_key' => 'sk-ant-test'])
        ->assertRedirect(route('register', ['locale' => 'en']));

    expect($store->get('leapinvoice.mode'))->toBe('local')
        ->and($store->get('leapinvoice.ai_key'))->toBe('sk-ant-test');
});

it('sends returning local users to login', function () {
    runAsDesktopApp();
    User::factory()->create();

    $this->post(route('desktop.setup.store'), ['mode' => 'local'])
        ->assertRedirect(route('login', ['locale' => 'en']));
});

it('keeps or removes the saved AI key', function () {
    $store = runAsDesktopApp(['leapinvoice.ai_key' => 'sk-ant-old']);

    $this->post(route('desktop.setup.store'), ['mode' => 'local']);
    expect($store->get('leapinvoice.ai_key'))->toBe('sk-ant-old');

    $this->post(route('desktop.setup.store'), ['mode' => 'local', 'forget_ai_key' => '1']);
    expect($store->get('leapinvoice.ai_key'))->toBeNull();
});

it('connects to a reachable server and opens it', function () {
    $store = runAsDesktopApp();
    Http::fake(['https://invoices.example.com/up' => Http::response('', 200)]);

    $this->post(route('desktop.setup.store'), ['mode' => 'server', 'server_url' => 'https://invoices.example.com/'])
        ->assertRedirect('https://invoices.example.com');

    expect($store->get('leapinvoice.mode'))->toBe('server')
        ->and($store->get('leapinvoice.server_url'))->toBe('https://invoices.example.com');
});

it('refuses a server it cannot reach', function () {
    $store = runAsDesktopApp();
    Http::fake(['*' => Http::response('', 500)]);

    $this->from(route('desktop.setup'))
        ->post(route('desktop.setup.store'), ['mode' => 'server', 'server_url' => 'https://typo.example.com'])
        ->assertSessionHasErrors('server_url');

    expect($store->get('leapinvoice.mode'))->toBeNull();
});

it('validates the server address', function (array $input) {
    runAsDesktopApp();
    Http::fake();

    $this->from(route('desktop.setup'))
        ->post(route('desktop.setup.store'), $input)
        ->assertSessionHasErrors();

    Http::assertNothingSent();
})->with([
    'missing' => [['mode' => 'server']],
    'not a URL' => [['mode' => 'server', 'server_url' => 'invoices']],
    'not http(s)' => [['mode' => 'server', 'server_url' => 'file:///etc/passwd']],
    'unknown mode' => [['mode' => 'cloud']],
]);

it('opens the window on the right page for each mode', function () {
    $store = runAsDesktopApp();
    $mode = app(DesktopMode::class);

    expect($mode->startUrl())->toBe(route('desktop.setup'));

    $mode->useLocal();
    expect($mode->startUrl())->toBe(route('login', ['locale' => 'en']));

    $mode->useServer('https://invoices.example.com');
    expect($mode->startUrl())->toBe('https://invoices.example.com');
});

it('applies the local AI key and hides the marketing site', function () {
    runAsDesktopApp(['leapinvoice.mode' => 'local', 'leapinvoice.ai_key' => 'sk-ant-local']);
    config(['services.claude.key' => null, 'branding.marketing_site' => true]);

    (new DesktopServiceProvider(app()))->applyDesktopSettings();

    expect(config('services.claude.key'))->toBe('sk-ant-local')
        ->and(config('branding.marketing_site'))->toBeFalse();
});

it('verifies accounts registered in a local desktop install', function () {
    runAsDesktopApp(['leapinvoice.mode' => 'local']);
    $user = User::factory()->unverified()->create();

    event(new Registered($user));

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('does not auto-verify accounts in the web version', function () {
    config(['auth.email_verification' => true]);
    $user = User::factory()->unverified()->create();

    event(new Registered($user));

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});
