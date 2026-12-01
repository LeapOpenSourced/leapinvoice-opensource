<?php

namespace App\Providers;

use App\Desktop\DesktopMode;
use App\Desktop\NativeSettingsStore;
use App\Desktop\SettingsStore;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

/**
 * Adjusts the app when it runs inside the desktop shell (NativePHP).
 * Does nothing in the web version.
 */
class DesktopServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singletonIf(SettingsStore::class, NativeSettingsStore::class);
        $this->app->singleton(DesktopMode::class);
    }

    public function boot(): void
    {
        // A local install has no mail server, so verification emails can't
        // arrive; accounts created on this computer are trusted.
        Event::listen(Registered::class, function (Registered $event) {
            if (DesktopMode::running()
                && $this->app->make(DesktopMode::class)->isLocal()
                && ! $event->user->hasVerifiedEmail()) {
                $event->user->markEmailAsVerified();
            }
        });

        if (DesktopMode::running()) {
            $this->applyDesktopSettings();
        }
    }

    public function applyDesktopSettings(): void
    {
        // The desktop app opens on the login screen, not the marketing site.
        config(['branding.marketing_site' => false]);

        try {
            $mode = $this->app->make(DesktopMode::class);

            // The user's own Anthropic key, entered in the desktop setup. It is
            // only ever saved in local mode, so one lookup is enough (each one
            // is a round trip to the desktop shell on every request).
            if ($key = $mode->aiKey()) {
                config(['services.claude.key' => $key]);
            }
        } catch (\Throwable $e) {
            // The settings API isn't reachable in every process (e.g. while
            // migrations run at startup); defaults apply then.
            Log::debug('Desktop settings unavailable: '.$e->getMessage());
        }
    }
}
