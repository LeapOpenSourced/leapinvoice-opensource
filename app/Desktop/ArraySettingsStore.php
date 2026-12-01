<?php

namespace App\Desktop;

/**
 * In-memory store, used by tests.
 */
class ArraySettingsStore implements SettingsStore
{
    public function __construct(private array $values = []) {}

    public function get(string $key): mixed
    {
        return $this->values[$key] ?? null;
    }

    public function set(string $key, mixed $value): void
    {
        $this->values[$key] = $value;
    }

    public function forget(string $key): void
    {
        unset($this->values[$key]);
    }
}
