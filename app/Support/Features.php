<?php

namespace App\Support;

/**
 * Optional features that need setup by whoever deploys the app. They stay
 * off until configured, so a fresh install has no half-working buttons.
 */
class Features
{
    public const GOOGLE_LOGIN = 'google_login';

    public const OAUTH_SERVER = 'oauth_server';

    public static function enabled(string $feature): bool
    {
        return match ($feature) {
            self::GOOGLE_LOGIN => self::googleLogin(),
            self::OAUTH_SERVER => self::oauthServer(),
            default => false,
        };
    }

    /**
     * Needs the switch and the Google client credentials.
     */
    public static function googleLogin(): bool
    {
        return (bool) config('services.google.enabled')
            && filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    /**
     * OAuth server (Laravel Passport) used by AI assistants via MCP and by
     * the /api endpoints.
     */
    public static function oauthServer(): bool
    {
        return (bool) config('services.passport.enabled');
    }
}
