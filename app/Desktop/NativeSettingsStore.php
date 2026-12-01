<?php

namespace App\Desktop;

use Native\Desktop\Facades\Settings;

/**
 * Stores settings in NativePHP's settings file in the user's app-data folder.
 */
class NativeSettingsStore implements SettingsStore
{
    public function get(string $key): mixed
    {
        return Settings::get($key);
    }

    public function set(string $key, mixed $value): void
    {
        Settings::set($key, $value);
    }

    public function forget(string $key): void
    {
        Settings::forget($key);
    }
}
