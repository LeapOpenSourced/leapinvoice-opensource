<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.analytics')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0d9488">

    <title>Free Invoice Generator - LeapInvoice</title>
    <meta name="description" content="Create professional invoices instantly with LeapInvoice. Free invoice generator with tax calculations, multi-currency support, logo upload, and PDF export.">
    <meta name="author" content="LeapInvoice">

    {{-- Canonical + hreflang alternates for multi-language SEO --}}
    <link rel="canonical" href="{{ route('public.invoices.create', ['locale' => app()->getLocale()]) }}" />
    @php
        $availableLocales = config('app.available_locales', ['en', 'da', 'de', 'fr', 'es', 'nl']);
    @endphp
    @foreach ($availableLocales as $loc)
        <link rel="alternate" hreflang="{{ $loc }}"
            href="{{ route('public.invoices.create', ['locale' => $loc]) }}" />
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ route('public.invoices.create', ['locale' => 'en']) }}" />

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="LeapInvoice">
    <meta property="og:title" content="Free Invoice Generator - LeapInvoice">
    <meta property="og:description" content="Create professional invoices instantly with LeapInvoice.">
    <meta property="og:url" content="{{ route('public.invoices.create', ['locale' => app()->getLocale()]) }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
    <meta property="og:image" content="{{ asset('images/invoice-generator-og.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Free Invoice Generator - LeapInvoice">
    <meta name="twitter:description" content="Create professional invoices instantly with LeapInvoice.">
    <meta name="twitter:image" content="{{ asset('images/invoice-generator-og.png') }}">

    {{-- Favicons --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    @if (config('app.analytics.google_site_verification'))
    <meta name="google-site-verification" content="{{ config('app.analytics.google_site_verification') }}" />
    @endif

    {{-- Performance: establish early connection to third-party origin --}}
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.bunny.net">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Structured data: helps search engines understand the invoice generator tool --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Home',
                            'item' => route('landing', ['locale' => app()->getLocale()]),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => 'Invoice Generator',
                            'item' => route('public.invoices.create', ['locale' => app()->getLocale()]),
                        ],
                    ],
                ],
                [
                    '@type' => 'WebApplication',
                    '@id' => route('public.invoices.create', ['locale' => app()->getLocale()]) . '#application',
                    'name' => 'LeapInvoice - Free Invoice Generator',
                    'applicationCategory' => 'FinanceApplication',
                    'operatingSystem' => 'Web',
                    'description' => 'Create professional invoices instantly with tax calculations, multi-currency support, and PDF export.',
                    'url' => route('public.invoices.create', ['locale' => app()->getLocale()]),
                    'image' => asset('images/invoice-generator.png'),
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => '0',
                        'priceCurrency' => 'EUR',
                        'availability' => 'https://schema.org/InStock',
                    ],
                    'aggregateRating' => [
                        '@type' => 'AggregateRating',
                        'ratingValue' => '4.9',
                        'ratingCount' => '250',
                    ],
                ],
                [
                    '@type' => 'SoftwareApplication',
                    '@id' => route('landing', ['locale' => app()->getLocale()]) . '#leapinvoice-app',
                    'name' => 'LeapInvoice',
                    'applicationCategory' => 'FinanceApplication',
                    'operatingSystem' => 'Web',
                    'description' => 'Professional invoice management and expense tracking for freelancers and small businesses.',
                    'url' => route('landing', ['locale' => app()->getLocale()]),
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => '0',
                        'priceCurrency' => 'EUR',
                    ],
                    'aggregateRating' => [
                        '@type' => 'AggregateRating',
                        'ratingValue' => '4.8',
                        'ratingCount' => '120',
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'Is the invoice generator free?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes, LeapInvoice offers a completely free public invoice generator. You can create and download professional invoices without signing up or creating an account.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'What currencies does the invoice generator support?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'LeapInvoice supports over 50 currencies including EUR, USD, GBP, AUD, CAD, JPY, CHF, and many more from around the world.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can I add tax and VAT to my invoices?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes, our invoice generator automatically calculates taxes and VAT on a per-line-item basis, making it easy to generate compliant invoices.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can I download invoices as PDF?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes, invoices are generated as professional PDF files that are ready to download, print, and send to your clients.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can I upload my company logo?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes, you can upload your company logo (PNG or JPG) to personalize your invoices and make them look professional.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Do I need to sign up to use the invoice generator?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'No, the public invoice generator requires no sign-up. However, if you want additional features like storage and recurring invoices, you can create a LeapInvoice account.',
                            ],
                        ],
                    ],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 25%, #99f6e4 50%, #ccfbf1 75%, #f0fdfa 100%);
            background-attachment: fixed;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(13, 148, 136, 0.1);
        }
    </style>
</head>



<body class="font-sans antialiased text-gray-900 relative overflow-x-hidden">

    {{-- Skip to main content link for accessibility --}}
    <a href="#main-content" class="sr-only focus:not-sr-only">Skip to main content</a>

    <div class="min-h-screen flex items-center justify-center px-6 py-12">

        <div class="w-full max-w-7xl">
            {{-- Locale Switcher --}}
            <div class="absolute right-0 top-0 p-5">
                <x-locale-switcher />
            </div>

            {{-- Brand Header --}}
            <header class="text-center mb-8">
                <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}" 
                   class="inline-block mb-4 hover:opacity-80 transition"
                   aria-label="LeapInvoice home">
                    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900">
                        Leap<span class="text-teal-600">Invoice</span>
                    </h1>
                </a>
                <p class="text-gray-600 text-lg">
                    Create Professional Invoices Instantly – No Sign-Up Required
                </p>
            </header>

            {{-- Main Content --}}
            <main id="main-content" class="glass-card rounded-3xl shadow-2xl overflow-hidden">
                {{ $slot }}
            </main>

            {{-- Trust Badges / Features Below Form --}}
            <div class="mt-12 grid md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-teal-100 rounded-full mb-3">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1 text-sm">Instant Generation</h3>
                    <p class="text-xs text-gray-600">Create invoices in seconds</p>
                </div>

                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-emerald-100 rounded-full mb-3">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1 text-sm">Multi-Currency</h3>
                    <p class="text-xs text-gray-600">5+ currencies supported</p>
                </div>

                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1 text-sm">PDF Export</h3>
                    <p class="text-xs text-gray-600">Download professional PDFs</p>
                </div>

                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-violet-100 rounded-full mb-3">
                        <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1 text-sm">100% Secure</h3>
                    <p class="text-xs text-gray-600">No data storage or signup</p>
                </div>
            </div>

            {{-- Footer Link --}}
            <div class="text-center mt-8">
                <p class="text-sm text-gray-600">
                    Want more features?
                    <a href="{{ route('register', ['locale' => app()->getLocale()]) }}" 
                       class="text-teal-600 font-semibold hover:text-teal-700 transition">
                        Sign up for LeapInvoice
                    </a>
                </p>
            </div>
        </div>
    </div>

</body>

</html>
