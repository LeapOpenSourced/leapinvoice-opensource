# Branding your deployment

Everything below is configuration. You don't need to edit code or rebuild
the frontend.

1. Put your image files in `public/branding/` (they are served as-is).
2. Set the `BRAND_*` variables in `.env`.
3. Run `php artisan config:clear` (or `php artisan config:cache` in production).

| Setting | What it changes | Example |
|---|---|---|
| `BRAND_NAME` | Name in page titles, the sidebar, headers, footers and error pages. Defaults to `APP_NAME`. | `Acme Invoicing` |
| `BRAND_LOGO` | Full logo shown in headers and on the login/register pages. Without it the name is shown as text. | `branding/logo.svg` |
| `BRAND_LOGO_MARK` | Square icon at the top of the app sidebar. | `branding/mark.svg` |
| `BRAND_FAVICON` / `BRAND_FAVICON_SVG` / `BRAND_APPLE_TOUCH_ICON` | Browser tab and home-screen icons. | `branding/favicon.svg` |
| `BRAND_SOCIAL_IMAGE` | Preview image when links are shared (1200×630). | `branding/social.png` |
| `BRAND_COLOR` | Main colour: buttons, links, highlights, the public PDF heading. Any Tailwind palette name. | `indigo` |
| `BRAND_ACCENT_COLOR` | Secondary colour (success states, badges). | `violet` |
| `BRAND_MARKETING_SITE` | `false` removes the landing page, SEO pages, blog, calculators, public invoice generator and sitemap. `/` then goes straight to login. | `false` |
| `BRAND_LEGAL_PATH` | Folder with your own `terms-of-services.md` and `privacy-policy.md` (Markdown with front matter, like the files in `resources/content/`). | `/srv/acme/legal` |

Image settings accept a path under `public/` or a full `https://` URL.

Palette names: slate, gray, zinc, neutral, stone, red, orange, amber, yellow,
lime, green, emerald, teal, cyan, sky, blue, indigo, violet, purple,
fuchsia, pink, rose.

## What is not covered by settings

- **Marketing copy.** The landing page, SEO pages and blog posts
  (`resources/views/welcome.blade.php`, `resources/views/public/`,
  `resources/blog/`) are written about LeapInvoice. Either switch them off
  with `BRAND_MARKETING_SITE=false` or edit them.
- **Email sender.** Set `MAIL_FROM_NAME` and `MAIL_FROM_ADDRESS`.
- **Invoice PDFs** show *your users'* company logo and details, which they
  upload in their profile. That isn't instance branding.

## How the colours work

The views use Tailwind's `teal` and `emerald` classes. `tailwind.config.js`
maps those two palettes to CSS variables (`--brand-*`, `--accent-*`), and
every page sets the variables from `BRAND_COLOR` / `BRAND_ACCENT_COLOR`
(`resources/views/partials/brand-head.blade.php`). That's why changing the
colour needs no rebuild.
