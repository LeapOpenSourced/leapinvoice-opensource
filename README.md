# LeapInvoice

Self-hosted invoicing for small businesses and freelancers: invoices,
credit notes, clients, expenses and receipts, in several currencies and
languages. Everything is free to use; the only paid parts are third-party
services you choose to connect (for example your own Anthropic API key for
AI receipt parsing).

Built with Laravel 12, Livewire 3 and Tailwind CSS. Also runs as a desktop
app (see [docs/DESKTOP.md](docs/DESKTOP.md)).

## Features

- Invoices and credit notes with PDF output, payments, reminders and a
  client-facing invoice page
- Clients, expenses, receipt uploads and bank-statement import
- AI parsing of receipts and bank statements (optional, your own Anthropic key)
- Multiple currencies with daily exchange rates
- Several users per company, one company per account
- Languages: English, Danish, Hungarian, Norwegian, Polish, Swedish
- Optional integrations: e-conomic (Denmark), NAV Online Invoice (Hungary),
  Google sign-in, an OAuth/MCP endpoint for AI assistants
- Rebrand without touching code: name, logo, colours, legal texts

## Requirements

- PHP 8.2 or newer with the usual Laravel extensions plus `gd`, `zip`,
  `dom`, `mbstring` and `sodium`, and the PDO driver for your database
  (`pdo_sqlite`, `pdo_mysql` or `pdo_pgsql`)
- Composer
- Node.js 18+ and npm (to build the front end)
- A database: SQLite (default, no server needed), MySQL/MariaDB or PostgreSQL

## Quick start

```bash
git clone <your-fork-url> leapinvoice
cd leapinvoice
composer setup
php artisan serve
```

`composer setup` installs PHP and npm packages, creates `.env` from
`.env.example`, generates the app key, creates the database tables and
builds the front end. Open http://localhost:8000 and register: the first
account becomes the owner of its company.

For development with hot reload, queue worker and logs in one terminal:

```bash
composer dev
```

## Configuration

All settings live in `.env`; `.env.example` lists every option with a
comment. After changing `.env` on a server, run `php artisan config:clear`.

| What | Settings | Default |
|---|---|---|
| Database | `DB_CONNECTION` (`sqlite`, `mysql`, `mariadb`, `pgsql`) and `DB_*` | SQLite file |
| Email | `MAIL_*` | Written to the log |
| App address | `APP_URL` | `http://localhost` |
| Branding | `BRAND_NAME`, `BRAND_LOGO`, `BRAND_COLOR`, … ([docs/BRANDING.md](docs/BRANDING.md)) | LeapInvoice, teal |
| Public landing page, blog, SEO pages | `BRAND_MARKETING_SITE` | Off (`/` goes to login) |
| AI receipt/bank-statement parsing | `CLAUDE_KEY` | Off (shows a notice) |
| Exchange rates | `CURRENCY_API_KEY` (freecurrencyapi.com) | Off |
| Email verification | `EMAIL_VERIFICATION_ENABLED` (needs working mail) | Off |
| Google sign-in | `GOOGLE_LOGIN_ENABLED` + `GOOGLE_CLIENT_*` ([docs/OAUTH.md](docs/OAUTH.md)) | Off |
| OAuth server / MCP for AI assistants | `OAUTH_SERVER_ENABLED` ([docs/OAUTH.md](docs/OAUTH.md)) | Off |
| Analytics | Google Analytics / Meta Pixel IDs | Off |
| Error reporting | `BUGSNAG_API_KEY` | Off |

Features that need an outside service stay off until you configure them,
so a fresh install works with nothing but a database.

## Running in production

Point your web server at `public/`, set `APP_ENV=production`,
`APP_DEBUG=false` and a real `APP_URL`, then:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize
```

Two background processes are needed:

- **Queue worker** for AI parsing and other jobs:
  `php artisan queue:work` (run it under Supervisor or systemd)
- **Scheduler** for daily exchange rates: a cron entry
  `* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1`

## Customizing

| To change | Where |
|---|---|
| Name, logo, colours, favicon | `.env` (`BRAND_*`), images in `public/branding/` |
| Terms and privacy texts | `BRAND_LEGAL_PATH` folder, or `resources/content/*.md` |
| Wording and translations | `lang/` |
| Pages and layout | `resources/views/` (Blade), `app/Livewire/` |
| Routes | `routes/web.php`, `routes/auth.php`, `routes/api.php` |
| Business logic | `app/Services/`, `app/Http/Controllers/`, `app/Models/` |
| Database tables | `database/migrations/` |
| Feature switches | `app/Support/Features.php` |

More detail: [docs/BRANDING.md](docs/BRANDING.md),
[docs/OAUTH.md](docs/OAUTH.md), [docs/DESKTOP.md](docs/DESKTOP.md).

## How data is separated

All companies share the same tables; each row carries the company's
`tenant_slug`, and `App\Support\TenantQuery` adds that filter to every
query and insert. One installation can host many companies.

## Tests

```bash
composer test
```

The suite uses an in-memory SQLite database. The tenant data tests have
also been run against MySQL and PostgreSQL.

## Known limitations

- **Invoice emails** (invoice sent, reminder, paid, overdue) go through an
  external email-trigger API (`EMAIL_TRIGGER_*`). When it isn't configured
  they are skipped; password reset and verification use Laravel's own
  mailer instead.
- **Support tickets** depended on the previous helpdesk backend and are
  off (`SUPPORT_TICKETS_ENABLED=false`).
- The landing page, blog and SEO pages (off by default) contain
  LeapInvoice's own marketing copy. Edit them in `resources/views/` and
  `resources/blog/` before setting `BRAND_MARKETING_SITE=true`.
- The terms of service and privacy policy are generic templates with
  placeholders. Replace them with your own (see `BRAND_LEGAL_PATH`).

## License

MIT; see [LICENSE](LICENSE).
