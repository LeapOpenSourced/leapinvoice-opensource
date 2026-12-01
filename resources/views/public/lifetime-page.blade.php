<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0d9488">

    {{--
        SEO NOTE:
        Title + H1 + first paragraph target the phrase "get lifetime for 99 USD"
        (and close variants: "$99 lifetime access", "lifetime deal for $99") because that's the
        exact query this page is built to rank for. Keep that phrase intact in at least the
        <title>, meta description, H1, and one FAQ answer if you edit this later.
    --}}
    <title>Get LeapInvoice Lifetime Access for 99 USD — Limited-Time Offer</title>
    <meta name="description" content="Get LeapInvoice Pro lifetime access for 99 USD. Unlimited invoices, VAT-ready tax tools, multi-currency support, and zero monthly fees. Pay once, own forever. Claim your $99 lifetime deal today.">
    <meta name="author" content="LeapInvoice">

    {{-- Canonical + hreflang alternates for multi-language SEO --}}
    <link rel="canonical" href="" />
    @php
        $availableLocales = config('app.available_locales', ['en', 'da', 'de', 'fr', 'es', 'nl']);
    @endphp
    @foreach ($availableLocales as $loc)
        <link rel="alternate" hreflang="{{ $loc }}"
            href="" />
    @endforeach
    <link rel="alternate" hreflang="x-default" href="" />

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="LeapInvoice">
    <meta property="og:title" content="Get LeapInvoice Lifetime Access for 99 USD — Limited-Time Offer">
    <meta property="og:description" content="Unlimited invoices, VAT-ready tax tools, and multi-currency support for a single payment of $99 USD. Pay once, own forever. No subscriptions.">
    <meta property="og:url" content="{{ route('promo.lifetime-99-usd', ['locale' => app()->getLocale()]) }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
    <meta property="og:image" content="{{ asset('images/og-image-promo.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Get LeapInvoice Lifetime Access for 99 USD">
    <meta name="twitter:description" content="Unlimited invoices, VAT-ready tax tools, and multi-currency support for a single payment of $99 USD. Pay once, own forever.">
    <meta name="twitter:image" content="{{ asset('images/og-image-promo.png') }}">

    {{-- Favicons --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    {{-- Performance: establish early connection to third-party origin --}}
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="dns-prefetch" href="https://unpkg.com">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{--
        Structured data: Organization + WebSite + an Offer describing the promo price,
        plus FAQPage markup (pulled from the FAQ section below) so the offer and common
        questions are eligible for rich results.
    --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => route('promo.lifetime-99-usd', ['locale' => app()->getLocale()]) . '#organization',
                    'name' => 'LeapInvoice',
                    'url' => route('landing', ['locale' => app()->getLocale()]),
                    'logo' => asset('images/logo.png'),
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => route('promo.lifetime-99-usd', ['locale' => app()->getLocale()]) . '#webpage',
                    'name' => 'Get LeapInvoice Lifetime Access for 99 USD',
                    'url' => route('promo.lifetime-99-usd', ['locale' => app()->getLocale()]),
                    'isPartOf' => ['@id' => route('landing', ['locale' => app()->getLocale()]) . '#website'],
                    'inLanguage' => app()->getLocale(),
                ],
                [
                    '@type' => 'Product',
                    'name' => 'LeapInvoice Lifetime Plan',
                    'brand' => ['@type' => 'Brand', 'name' => 'LeapInvoice'],
                    'offers' => [
                        '@type' => 'Offer',
                        'name' => 'LeapInvoice Pro — Lifetime Access for $99 USD',
                        'price' => '99',
                        'priceCurrency' => 'USD',
                        'availability' => 'https://schema.org/InStock',
                        'url' => route('promo.lifetime-99-usd', ['locale' => app()->getLocale()]),
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'What does the lifetime access for 99 USD offer include?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'You get full, unlimited access to every LeapInvoice Pro feature — unlimited invoices, VAT-ready tax tools, multi-currency support, expense tracking, and branded PDF exports for life for a one-time payment of $99 USD with no recurring fees.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Are there any hidden or recurring fees after I buy?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'No. You pay 99 USD once and you own lifetime access to LeapInvoice Pro forever. There are no monthly or annual subscription charges.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Do I get future updates with the lifetime deal?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes! The $99 USD lifetime deal includes all future core Pro updates and enhancements.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Is there a money-back guarantee?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes, we offer a 30-day money-back guarantee. If LeapInvoice isn’t right for you within the first 30 days, contact us for a full refund.',
                            ],
                        ],
                    ],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <style>
        body {
            background: #ffffff;
        }

        .emoji {
            font-family: "Apple Color Emoji", "Segoe UI Emoji", "Noto Color Emoji", sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 25%, #99f6e4 50%, #ccfbf1 75%, #f0fdfa 100%);
            background-size: 400% 400%;
            animation: heroShift 20s ease infinite;
        }

        @keyframes heroShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        .float-delay-1 {
            animation-delay: 1s;
        }

        .float-delay-2 {
            animation-delay: 2s;
        }

        .feature-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px -12px rgba(13, 148, 136, 0.15);
        }

        .stat-number {
            background: linear-gradient(135deg, #0d9488, #14b8a6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cta-gradient {
            background: linear-gradient(135deg, #0f766e 0%, #0d9488 50%, #14b8a6 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .invoice-preview {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(0, 0, 0, 0.03);
        }

        .price-strike {
            position: relative;
            color: #94a3b8;
        }

        .price-strike::after {
            content: '';
            position: absolute;
            left: -4%;
            right: -4%;
            top: 50%;
            height: 2px;
            background: #94a3b8;
            transform: rotate(-6deg);
        }

        details > summary {
            list-style: none;
        }

        details > summary::-webkit-details-marker {
            display: none;
        }

        details[open] .faq-chevron {
            transform: rotate(180deg);
        }
    </style>
</head>

<body class="relative overflow-x-hidden antialiased text-gray-900" x-data="{ mobileMenu: false }">

    {{-- Sticky urgency ribbon --}}
    <div class="bg-gray-900 text-white text-center text-xs sm:text-sm py-2 px-4 relative z-50">
        <span aria-hidden="true">⏳</span>
        Limited-time offer: Get <strong>lifetime access for 99 USD</strong> — pay once, no subscription.
    </div>

    {{-- Navigation --}}
    <nav aria-label="Main navigation" class="sticky top-0 inset-x-0 z-40 transition-all duration-300" x-data="{ scrolled: false }"
        x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 20)"
        :class="scrolled ? 'bg-white/80 backdrop-blur-lg shadow-sm' : 'bg-white/60 backdrop-blur-sm'">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}"
                class="text-2xl sm:text-3xl font-bold text-gray-900 hover:opacity-80 transition" aria-label="LeapInvoice home">
                Leap<span class="text-teal-600">Invoice</span>
            </a>

            <div class="hidden md:flex items-center gap-8">
                <a href="#offer" class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">The Deal</a>
                <a href="#included" class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">What's Included</a>
                <a href="#faq" class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">FAQ</a>
            </div>

            <div class="flex items-center gap-3">
                <x-locale-switcher />

                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                            class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-medium shadow-sm transition hover:-translate-y-0.5">
                            {{ __('welcome.go_dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('login', ['locale' => app()->getLocale()]) }}"
                            class="px-5 py-2.5 text-gray-600 hover:text-teal-600 font-medium transition">
                            {{ __('welcome.sign_in') }}
                        </a>
                        <a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'LIFETIME99']) }}"
                            class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-medium shadow-sm transition hover:-translate-y-0.5">
                            Get Lifetime Deal
                        </a>
                    @endauth
                </div>

                <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition"
                    aria-label="Toggle navigation menu" :aria-expanded="mobileMenu.toString()">
                    <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileMenu" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden bg-white/95 backdrop-blur-lg border-t border-gray-100 shadow-lg">
            <div class="px-6 py-4 space-y-3">
                <a href="#offer" @click="mobileMenu = false" class="block py-2 text-gray-600 hover:text-teal-600 font-medium">The Deal</a>
                <a href="#included" @click="mobileMenu = false" class="block py-2 text-gray-600 hover:text-teal-600 font-medium">What's Included</a>
                <a href="#faq" @click="mobileMenu = false" class="block py-2 text-gray-600 hover:text-teal-600 font-medium">FAQ</a>
                <hr class="border-gray-200">
                @auth
                    <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}" class="block py-2 text-teal-600 font-semibold">{{ __('welcome.go_dashboard') }}</a>
                @else
                    <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="block py-2 text-gray-600 font-medium">{{ __('welcome.sign_in') }}</a>
                    <a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'LIFETIME99']) }}"
                        class="block w-full text-center py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold">
                        Get Lifetime Deal
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
    {{-- Hero Section --}}
    <section class="hero-gradient relative pt-16 pb-20 lg:pt-20 lg:pb-32 overflow-hidden">
        <div class="absolute top-20 left-10 w-72 h-72 bg-teal-200/30 rounded-full blur-3xl" aria-hidden="true"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-teal-100/40 rounded-full blur-3xl" aria-hidden="true"></div>

        <div class="relative max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-center lg:text-left space-y-6" data-aos="fade-right" data-aos-duration="800">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-teal-50 border border-teal-200 rounded-full text-teal-700 text-sm font-medium">
                        <span aria-hidden="true">🔥</span>
                        Exclusive Lifetime Access — Limited licenses available
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                        Get LeapInvoice
                        <span class="text-teal-600">Lifetime for 99 USD</span>
                    </h1>

                    <p class="text-lg sm:text-xl text-gray-600 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        Unlimited invoices, VAT-ready tax tools, multi-currency support, and branded PDF exports —
                        pay once, own forever. Say goodbye to recurring monthly subscriptions.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-2">
                        @auth
                            <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                                class="px-8 py-4 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition hover:-translate-y-0.5 text-center">
                                {{ __('welcome.go_dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'LIFETIME99']) }}"
                                class="px-8 py-4 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition hover:-translate-y-0.5 text-center">
                                Get Lifetime Access for $99
                            </a>
                            <a href="#faq"
                                class="px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 rounded-xl font-semibold border border-gray-200 shadow-sm transition hover:-translate-y-0.5 text-center">
                                See How It Works
                            </a>
                        @endauth
                    </div>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 justify-center lg:justify-start pt-4 text-sm text-gray-500">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            One-time payment
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            30-day money-back guarantee
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Instant account setup
                        </div>
                    </div>
                </div>

                {{-- Right: Pricing callout card --}}
                <div class="relative" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                    <div class="invoice-preview p-8 max-w-md mx-auto float-animation">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <div class="text-sm font-semibold text-teal-600 uppercase tracking-wider mb-1">LeapInvoice Pro</div>
                                <div class="text-xl font-bold text-gray-900">Lifetime License</div>
                            </div>
                            <div class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-semibold rounded-full">
                                Best Value
                            </div>
                        </div>

                        <div class="flex items-baseline gap-3 mb-1">
                            <span class="text-5xl font-extrabold text-gray-900">$99</span>
                            <span class="text-gray-500">USD / one-time</span>
                        </div>
                        <div class="text-sm text-gray-400 mb-6">
                            <span class="price-strike">Regular €108/year</span> — Never pay subscriptions again
                        </div>

                        <ul class="space-y-3 mb-6 text-sm">
                            <li class="flex items-center gap-2 text-gray-700">
                                <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                Lifetime access with all updates
                            </li>
                            <li class="flex items-center gap-2 text-gray-700">
                                <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                Unlimited invoices &amp; clients
                            </li>
                            <li class="flex items-center gap-2 text-gray-700">
                                <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                VAT &amp; tax tools built in
                            </li>
                            <li class="flex items-center gap-2 text-gray-700">
                                <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                50+ currencies supported
                            </li>
                        </ul>

                        @guest
                            <a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'LIFETIME99']) }}"
                                class="block w-full text-center px-6 py-3.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold transition hover:-translate-y-0.5 shadow-sm">
                                Get Lifetime Access for $99
                            </a>
                            <p class="text-xs text-center text-gray-400 mt-3">Single payment of 99 USD. Includes 30-day money-back guarantee.</p>
                        @endguest
                    </div>

                    <div class="absolute -top-4 -right-4 glass-card rounded-xl px-4 py-3 shadow-lg border border-white/50 float-animation float-delay-1" aria-hidden="true">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center">
                                <span class="emoji text-base">♾️</span>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Subscription</div>
                                <div class="text-sm font-semibold text-gray-900">$0 Forever</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Trust stats --}}
    <section class="py-14 bg-white border-b border-gray-100" aria-label="LeapInvoice usage statistics">
        <div class="max-w-5xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center" data-aos="fade-up" data-aos-duration="600">
                <div>
                    <div class="text-3xl sm:text-4xl font-extrabold stat-number">10k+</div>
                    <div class="text-sm text-gray-500 mt-1">Invoices created</div>
                </div>
                <div>
                    <div class="text-3xl sm:text-4xl font-extrabold stat-number">6</div>
                    <div class="text-sm text-gray-500 mt-1">Languages supported</div>
                </div>
                <div>
                    <div class="text-3xl sm:text-4xl font-extrabold stat-number">50+</div>
                    <div class="text-sm text-gray-500 mt-1">Currencies</div>
                </div>
                <div>
                    <div class="text-3xl sm:text-4xl font-extrabold stat-number">$99</div>
                    <div class="text-sm text-gray-500 mt-1">Single lifetime payment</div>
                </div>
            </div>
        </div>
    </section>

    {{-- The Offer, broken down --}}
    <section id="offer" class="py-20 lg:py-28 bg-gray-50/50" aria-labelledby="offer-heading">
        <div class="max-w-5xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 id="offer-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    How the $99 USD Lifetime Offer works
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    Straightforward and transparent — here is how you lock in lifetime access.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm text-center" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-14 h-14 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <span class="text-2xl font-extrabold text-teal-600" aria-hidden="true">1</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Create your account</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Sign up in under 2 minutes to lock in your lifetime deal activation link.</p>
                </div>
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <span class="text-2xl font-extrabold text-teal-600" aria-hidden="true">2</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Pay $99 USD once</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Complete a single checkout of 99 USD. No hidden costs or renewal charges.</p>
                </div>
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <span class="text-2xl font-extrabold text-teal-600" aria-hidden="true">3</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Enjoy Pro forever</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Gain immediate access to all current and future Pro features for life.</p>
                </div>
            </div>

            {{-- Price comparison table --}}
            <div class="mt-16 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up">
                <div class="grid sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-100">
                    <div class="p-8 text-center">
                        <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Free plan</div>
                        <div class="text-3xl font-extrabold text-gray-900">€0<span class="text-base font-medium text-gray-400">/mo</span></div>
                        <p class="text-sm text-gray-500 mt-2">Basic invoicing, limited features</p>
                    </div>
                    <div class="p-8 text-center bg-teal-50">
                        <div class="text-sm font-semibold text-teal-600 uppercase tracking-wider mb-2">Lifetime Access</div>
                        <div class="text-3xl font-extrabold text-teal-700">$99<span class="text-base font-medium text-teal-500"> USD</span></div>
                        <p class="text-sm text-teal-600 mt-2 font-medium">Single payment • Own forever</p>
                    </div>
                    <div class="p-8 text-center">
                        <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Standard Pro</div>
                        <div class="text-3xl font-extrabold text-gray-900">€9<span class="text-base font-medium text-gray-400">/mo</span></div>
                        <p class="text-sm text-gray-500 mt-2">Recurring subscription pricing</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- What's included --}}
    <section id="included" class="py-20 lg:py-28 bg-white" aria-labelledby="included-heading">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 id="included-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    Everything in Pro, yours forever
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    The $99 USD deal gives you unrestricted access to the complete LeapInvoice Pro suit without ongoing costs.
                </p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card bg-gray-50/60 rounded-2xl p-8 border border-gray-100" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-12 h-12 bg-teal-100/80 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Unlimited Invoices & Clients</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Bill as many clients as you need with zero caps or monthly restrictions. Create, send, and manage invoices effortessly.</p>
                </div>

                <div class="feature-card bg-gray-50/60 rounded-2xl p-8 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-12 h-12 bg-teal-100/80 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">VAT & Tax Ready</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Automatic VAT calculations, localized tax compliance tools, and clear summaries that keep your accounting clean.</p>
                </div>

                <div class="feature-card bg-gray-50/60 rounded-2xl p-8 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 bg-teal-100/80 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">50+ Currencies</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Invoice international clients in their local currency with automated exchange rate tracking and clean layout presentation.</p>
                </div>

                <div class="feature-card bg-gray-50/60 rounded-2xl p-8 border border-gray-100" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-12 h-12 bg-teal-100/80 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Branded PDF Exports</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Customize PDF layouts with your business logo, custom brand colors, and personalized payment notes.</p>
                </div>

                <div class="feature-card bg-gray-50/60 rounded-2xl p-8 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-12 h-12 bg-teal-100/80 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Expense Tracking</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Track company expenses alongside incoming client invoices so you always have an accurate profit view.</p>
                </div>

                <div class="feature-card bg-gray-50/60 rounded-2xl p-8 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 bg-teal-100/80 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Future Updates Included</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Your 99 USD single purchase grants you all future Pro features, security patches, and app improvements.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ Section --}}
    <section id="faq" class="py-20 lg:py-28 bg-gray-50/50" aria-labelledby="faq-heading">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 id="faq-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    Frequently Asked Questions
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    Everything you need to know about the LeapInvoice $99 USD lifetime offer.
                </p>
            </div>

            <div class="space-y-4" data-aos="fade-up">
                <details class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm group">
                    <summary class="flex justify-between items-center font-bold text-lg text-gray-900 cursor-pointer">
                        What does the lifetime access for 99 USD offer include?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                        You get full, unlimited access to every LeapInvoice Pro feature — unlimited invoices, VAT-ready tax tools, multi-currency support, expense tracking, and branded PDF exports for life for a one-time payment of $99 USD with no recurring fees.
                    </p>
                </details>

                <details class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm group">
                    <summary class="flex justify-between items-center font-bold text-lg text-gray-900 cursor-pointer">
                        Are there any hidden or recurring fees after I buy?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                        No. You pay 99 USD once and you own lifetime access to LeapInvoice Pro forever. There are no monthly or annual subscription charges.
                    </p>
                </details>

                <details class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm group">
                    <summary class="flex justify-between items-center font-bold text-lg text-gray-900 cursor-pointer">
                        Do I get future updates with the lifetime deal?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                        Yes! The $99 USD lifetime deal includes all future core Pro updates and enhancements.
                    </p>
                </details>

                <details class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm group">
                    <summary class="flex justify-between items-center font-bold text-lg text-gray-900 cursor-pointer">
                        Is there a money-back guarantee?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                        Yes, we offer a 30-day money-back guarantee. If LeapInvoice isn’t right for you within the first 30 days, contact us for a full refund.
                    </p>
                </details>
            </div>
        </div>
    </section>

    {{-- Final Call to Action Section --}}
    <section class="py-20 lg:py-28 cta-gradient text-white relative overflow-hidden">
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10" data-aos="zoom-in">
            <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-6">
                Lock in lifetime access for 99 USD today
            </h2>
            <p class="text-lg sm:text-xl text-teal-100 max-w-2xl mx-auto mb-8 leading-relaxed">
                Stop paying recurring monthly fees for software. Get every Pro feature for life for a one-time payment of $99 USD.
            </p>

            @guest
                <a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'LIFETIME99']) }}"
                    class="inline-block px-9 py-4 bg-white text-teal-800 hover:bg-teal-50 rounded-xl font-bold text-lg shadow-xl transition hover:-translate-y-0.5">
                    Claim Lifetime Access for $99
                </a>
            @else
                <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                    class="inline-block px-9 py-4 bg-white text-teal-800 hover:bg-teal-50 rounded-xl font-bold text-lg shadow-xl transition hover:-translate-y-0.5">
                    {{ __('welcome.go_dashboard') }}
                </a>
            @endguest

            <p class="text-xs text-teal-200 mt-4">
                30-day money-back guarantee • No hidden fees • One-time checkout
            </p>
        </div>
    </section>
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-400 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm">
            <p>&copy; {{ date('Y') }} LeapInvoice. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                once: true,
                duration: 700,
                easing: 'ease-out-cubic'
            });
        });
    </script>
</body>
</html>