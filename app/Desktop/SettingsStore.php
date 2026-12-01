<?php

namespace App\Desktop;

/**
 * Persistent key/value storage for the desktop app's own settings.
 */
interface SettingsStore
{
    public function get(string $key): mixed;

    public function set(string $key, mixed $value): void;

    public function forget(string $key): void;
}
