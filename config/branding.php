<?php

/*
|--------------------------------------------------------------------------
| Branding
|--------------------------------------------------------------------------
|
| Everything a deployment needs to rebrand the app without touching code.
| Set these in .env; put image files in public/branding/ and reference them
| by path (e.g. BRAND_LOGO=branding/logo.svg) or use a full URL.
| Run `php artisan config:clear` (or config:cache) after changing them.
| See docs/BRANDING.md.
|
*/

return [

    // Product name shown in titles, the header, the sidebar and footers.
    'name' => env('BRAND_NAME', env('APP_NAME', 'LeapInvoice')),

    // Full logo (wordmark) for headers and the login page. Without it the
    // name is rendered as text.
    'logo' => env('BRAND_LOGO'),

    // Square logo mark for the app sidebar. Without it a default icon is used.
    'logo_mark' => env('BRAND_LOGO_MARK'),

    // Browser tab icon(s).
    'favicon' => env('BRAND_FAVICON', 'favicon.ico'),
    'favicon_svg' => env('BRAND_FAVICON_SVG'),
    'apple_touch_icon' => env('BRAND_APPLE_TOUCH_ICON'),

    // Image used when links are shared on social media (1200x630).
    'social_image' => env('BRAND_SOCIAL_IMAGE'),

    // Colours: any Tailwind palette name (teal, indigo, blue, violet, rose,
    // orange, ...). "color" drives buttons, links and highlights; "accent"
    // drives secondary highlights. No rebuild needed.
    'color' => env('BRAND_COLOR', 'teal'),
    'accent_color' => env('BRAND_ACCENT_COLOR', 'emerald'),

    // Public marketing site: landing page, SEO pages, calculators, blog,
    // public invoice generator and sitemap. That content describes the
    // LeapInvoice product; set to false to send visitors straight to login.
    'marketing_site' => (bool) env('BRAND_MARKETING_SITE', false),

    // Folder with your own terms-of-services.md and privacy-policy.md.
    'legal_path' => env('BRAND_LEGAL_PATH'),

];
