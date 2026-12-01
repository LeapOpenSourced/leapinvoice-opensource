# Desktop app

The same codebase runs as a desktop app for macOS, Windows and Linux,
built with [NativePHP](https://nativephp.com) (Electron with a bundled PHP).
There is no second app to maintain: the desktop app *is* the web app in its
own window.

## Two modes, chosen on first launch

| | On this computer | Connect to a server |
|---|---|---|
| Data | Private SQLite database in the user's app-data folder | The hosted instance's database (same data as the web version) |
| Works offline | Yes | No |
| Database credentials on the desktop | None needed | None: the window shows the hosted site |
| AI parsing (receipts, bank statements) | The user's own Anthropic key, entered in setup and stored only on that computer | Whatever the server is configured with |
| Email (invoices, password reset) | Needs `MAIL_*` set in the build, otherwise not sent; new accounts are verified automatically | Server's mail settings |

The choice can be changed any time from the app menu: **{App name} → Switch
mode…**. Local data is kept when switching to server mode and back.

Connecting the desktop app straight to a shared MySQL/PostgreSQL server is
deliberately not offered: every install would carry the database password,
and the app (not the database) is what separates one company's data from
another's. "Connect to a server" shares the data without that risk.

## Running it during development

```bash
composer install
npm install && npm run build
php artisan native:run
```

`composer native:dev` does the same with Vite hot reload.

The first run downloads Electron and a PHP binary into
`vendor/nativephp/desktop/resources/electron`. If startup fails with
`.../Electron.app/Contents/Info.plist: No such file or directory`, Electron's
own download step didn't run; finish it with:

```bash
cd vendor/nativephp/desktop/resources/electron/node_modules/electron && node install.js
```

In development (`APP_DEBUG=true`) the local database is
`database/nativephp.sqlite`. Reset it with `php artisan native:migrate:fresh`.

## Building installers

```bash
php artisan native:build mac      # or: win, linux
```

Installers land in `dist/`. Signing and notarising (macOS) need the
`NATIVEPHP_APPLE_*` variables; see the NativePHP docs.

**The build bundles your `.env`.** Keys matching `cleanup_env_keys` in
`config/nativephp.php` are stripped first; that list removes API keys,
tokens, passwords, database, mail and integration credentials, so nothing
from the build machine ships to users. If you add a new secret setting,
make sure its name is covered there. Branding (`BRAND_*`) and `APP_NAME`
are kept, so a branded build is just a `.env` change (see
[BRANDING.md](BRANDING.md)).

App identity: `NATIVEPHP_APP_ID`, `NATIVEPHP_APP_VERSION`,
`NATIVEPHP_APP_AUTHOR`, `NATIVEPHP_APP_DESCRIPTION`. Auto-updates are off
by default (`NATIVEPHP_UPDATER_ENABLED`).

## What doesn't work in local mode

- **Google sign-in, e-conomic connect** and the **AI assistant (MCP)
  connection** need a public web address to redirect or connect to. Use
  email/password login, or server mode.
- **Hungarian NAV submission** works if the user enters their NAV
  credentials, like on the web.

## Where the code is

- `app/Providers/NativeAppServiceProvider.php`: window, menu, start page
- `app/Desktop/DesktopMode.php`: the saved mode, server address and AI key
- `app/Http/Controllers/DesktopSetupController.php` and
  `resources/views/desktop/setup.blade.php`: the first-launch screen
  (404 in the web version)
- `app/Providers/DesktopServiceProvider.php`: desktop-only adjustments
  (no marketing pages, local AI key, auto-verified local accounts)
