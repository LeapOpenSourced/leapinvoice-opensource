<?php

namespace App\Support;

/**
 * Helpers for config/branding.php.
 */
class Branding
{
    /** @var array<string, array<int, string>>|null */
    private static ?array $palettes = null;

    public static function name(): string
    {
        return (string) config('branding.name');
    }

    /**
     * URL for a configured image: a full URL is returned as is, anything
     * else is treated as a path under public/.
     */
    public static function url(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return preg_match('#^(https?:)?//#', $value) ? $value : asset(ltrim($value, '/'));
    }

    public static function socialImage(): string
    {
        return self::url(config('branding.social_image')) ?? asset('images/og-image.png');
    }

    public static function logoUrl(): string
    {
        return self::url(config('branding.logo')) ?? asset('images/logo.png');
    }

    /**
     * Shades (50..950) of a Tailwind palette as "R G B" triples.
     *
     * @return array<int, string>
     */
    public static function palette(string $setting = 'color'): array
    {
        self::$palettes ??= require resource_path('branding/palettes.php');

        $default = $setting === 'accent_color' ? 'emerald' : 'teal';
        $name = strtolower(trim((string) config("branding.{$setting}", $default)));

        return self::$palettes[$name] ?? self::$palettes[$default];
    }

    /**
     * A shade as a hex colour, for places that can't use CSS variables
     * (PDFs, <meta name="theme-color">).
     */
    public static function hex(int $shade = 600, string $setting = 'color'): string
    {
        $rgb = array_map('intval', explode(' ', self::palette($setting)[$shade]));

        return sprintf('#%02x%02x%02x', ...$rgb);
    }

    /**
     * CSS custom properties consumed by tailwind.config.js (teal -> brand,
     * emerald -> accent).
     */
    public static function cssVariables(): string
    {
        $vars = [];
        foreach (['brand' => 'color', 'accent' => 'accent_color'] as $prefix => $setting) {
            foreach (self::palette($setting) as $shade => $rgb) {
                $vars[] = "--{$prefix}-{$shade}: {$rgb};";
            }
        }

        // html:root outranks the defaults in app.css, whatever the load order.
        return 'html:root{'.implode('', $vars).'}';
    }
}
