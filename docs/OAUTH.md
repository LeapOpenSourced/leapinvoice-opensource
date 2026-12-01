# Optional sign-in and API features

Two features use OAuth and need setup by whoever runs the server. Both are
**off by default**: their buttons are hidden and their URLs return 404
until you turn them on.

## Sign in with Google

1. In [Google Cloud Console](https://console.cloud.google.com/apis/credentials)
   create an **OAuth client ID** of type *Web application*.
2. Add this authorised redirect URI (use your own domain):
   `https://your-domain.example/en/auth/google/callback`
   (one per language you offer: `/da/…`, `/hu/…`, and so on).
3. In `.env`:
   ```
   GOOGLE_LOGIN_ENABLED=true
   GOOGLE_CLIENT_ID=...
   GOOGLE_CLIENT_SECRET=...
   GOOGLE_REDIRECT_URI="${APP_URL}/en/auth/google/callback"
   ```
4. `php artisan config:clear`

The button appears on the login and partner login pages only when the
switch is on **and** both the client ID and secret are set.

## OAuth server: AI assistants (MCP) and the API

This lets users connect AI assistants such as Claude to their account
(Profile → *MCP connections*), and lets other programs use `/api/expenses`.
It is built on Laravel Passport.

1. Generate the signing keys once per server:
   ```
   php artisan passport:keys
   ```
   This writes `storage/oauth-private.key` and `storage/oauth-public.key`.
   Keep the private key secret and out of git (it is ignored by default).
2. In `.env`:
   ```
   OAUTH_SERVER_ENABLED=true
   ```
3. `php artisan config:clear` (and `php artisan route:clear` if you cache routes)

When enabled, these exist: `/oauth/*` (Passport), the discovery document
`/.well-known/oauth-authorization-server`, `/oauth/callback`, `/api/mcp`,
`/api/expenses`, and the *MCP connections* section in the profile.

The app must be reachable on a public HTTPS address for AI assistants to
connect to it, so this doesn't work in the desktop app's local mode.
