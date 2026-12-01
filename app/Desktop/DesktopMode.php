<?php

namespace App\Desktop;

/**
 * How the desktop app is used, chosen on first launch:
 *
 *  - local:  the app runs on this computer with its own SQLite database
 *  - server: the window shows a hosted instance of the web app, so data
 *            is shared with it (no database credentials on the desktop)
 */
class DesktopMode
{
    public const LOCAL = 'local';

    public const SERVER = 'server';

    private const KEY_MODE = 'leapinvoice.mode';

    private const KEY_SERVER_URL = 'leapinvoice.server_url';

    private const KEY_AI_KEY = 'leapinvoice.ai_key';

    public function __construct(private SettingsStore $store) {}

    /**
     * True when this process runs inside the desktop app.
     */
    public static function running(): bool
    {
        return (bool) config('nativephp-internal.running');
    }

    public function mode(): ?string
    {
        $mode = $this->store->get(self::KEY_MODE);

        return in_array($mode, [self::LOCAL, self::SERVER], true) ? $mode : null;
    }

    public function isLocal(): bool
    {
        return $this->mode() === self::LOCAL;
    }

    public function serverUrl(): ?string
    {
        return $this->store->get(self::KEY_SERVER_URL) ?: null;
    }

    public function aiKey(): ?string
    {
        return $this->store->get(self::KEY_AI_KEY) ?: null;
    }

    public function useLocal(?string $aiKey = null): void
    {
        $this->store->set(self::KEY_MODE, self::LOCAL);

        if ($aiKey !== null && $aiKey !== '') {
            $this->store->set(self::KEY_AI_KEY, $aiKey);
        }
    }

    public function useServer(string $url): void
    {
        $this->store->set(self::KEY_MODE, self::SERVER);
        $this->store->set(self::KEY_SERVER_URL, rtrim($url, '/'));
    }

    public function forgetAiKey(): void
    {
        $this->store->forget(self::KEY_AI_KEY);
    }

    /**
     * Where the main window should open.
     */
    public function startUrl(): string
    {
        return match ($this->mode()) {
            self::SERVER => $this->serverUrl() ?? route('desktop.setup'),
            self::LOCAL => route('login', ['locale' => app()->getLocale()]),
            default => route('desktop.setup'),
        };
    }
}
