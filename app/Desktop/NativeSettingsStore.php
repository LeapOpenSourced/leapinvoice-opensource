<?php

namespace App\Desktop;

use Native\Desktop\Facades\Settings;

/**
 * Stores settings in NativePHP's settings file in the user's app-data folder.
 *
 * Every read is an HTTP call to the desktop shell, so values are remembered
 * for the rest of the request.
 */
class NativeSettingsStore implements SettingsStore
{
    /** @var array<string, mixed> */
    private array $read = [];

    public function get(string $key): mixed
    {
        if (! array_key_exists($key, $this->read)) {
            $this->read[$key] = Settings::get($key);
        }

        return $this->read[$key];
    }

    public function set(string $key, mixed $value): void
    {
        Settings::set($key, $value);
        $this->read[$key] = $value;
    }

    public function forget(string $key): void
    {
        Settings::forget($key);
        $this->read[$key] = null;
    }
}
