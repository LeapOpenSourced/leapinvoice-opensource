<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0d9488">

    {{--
        SEO NOTE:
        Title + H1 + first paragraph all target the phrase "get pro for 1 USD for 3 months"
        (and close variants: "$1 for 3 months", "1 dollar for 3 months") because that's the
        exact query this page is built to rank for. Keep that phrase intact in at least the
        <title>, meta description, H1, and one FAQ answer if you edit this later.
    --}}
    <title>Get LeapInvoice Pro for $1 for 3 Months — Limited-Time Offer</title>
    <meta name="description" content="Get LeapInvoice Pro for just $1 for 3 months. Unlimited invoices, VAT-ready tax tools, and multi-currency support — no long-term contract, cancel anytime. Claim your $1 trial today.">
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
    <meta property="og:title" content="Get LeapInvoice Pro for $1 for 3 Months — Limited-Time Offer">
    <meta property="og:description" content="Unlimited invoices, VAT-ready tax tools, and multi-currency support for just $1 for 3 months. No contract. Cancel anytime.">
    <meta property="og:url" content="{{ route('promo.pro-1-usd-3-months', ['locale' => app()->getLocale()]) }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
    <meta property="og:image" content="{{ asset('images/og-image-promo.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Get LeapInvoice Pro for $1 for 3 Months">
    <meta name="twitter:description" content="Unlimited invoices, VAT-ready tax tools, and multi-currency support for just $1 for 3 months. No contract. Cancel anytime.">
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
                    '@id' => route('promo.pro-1-usd-3-months', ['locale' => app()->getLocale()]) . '#organization',
                    'name' => 'LeapInvoice',
                    'url' => route('landing', ['locale' => app()->getLocale()]),
                    'logo' => asset('images/logo.png'),
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => route('promo.pro-1-usd-3-months', ['locale' => app()->getLocale()]) . '#webpage',
                    'name' => 'Get LeapInvoice Pro for $1 for 3 Months',
                    'url' => route('promo.pro-1-usd-3-months', ['locale' => app()->getLocale()]),
                    'isPartOf' => ['@id' => route('landing', ['locale' => app()->getLocale()]) . '#website'],
                    'inLanguage' => app()->getLocale(),
                ],
                [
                    '@type' => 'Product',
                    'name' => 'LeapInvoice Pro',
                    'brand' => ['@type' => 'Brand', 'name' => 'LeapInvoice'],
                    'offers' => [
                        '@type' => 'Offer',
                        'name' => 'LeapInvoice Pro — $1/month for 3 months',
                        'price' => '1',
                        'priceCurrency' => 'USD',
                        'availability' => 'https://schema.org/InStock',
                        'url' => route('promo.pro-1-usd-3-months', ['locale' => app()->getLocale()]),
                        'priceValidUntil' => now()->addMonths(3)->toDateString(),
                        'eligibleDuration' => [
                            '@type' => 'QuantitativeValue',
                            'value' => 3,
                            'unitCode' => 'MON',
                        ],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'What does the $1 for 3 months offer include?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'You get full access to every LeapInvoice Pro feature — unlimited invoices, VAT-ready tax tools, multi-currency support, expense tracking, and branded PDF exports — for $1 a month, billed for 3 months.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'What happens after the 3 months end?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'After your 3rd $1 payment, your subscription renews at the standard Pro price shown on our pricing page. You can cancel any time before then and keep the Free plan instead.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can I cancel the $1 Pro trial anytime?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. You can cancel from your account settings at any point during the 3 months, and you will not be charged again after cancelling.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Is this offer available to existing LeapInvoice users?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'This promo is intended for new LeapInvoice accounts upgrading to Pro for the first time. Existing Pro subscribers should check the pricing page for current plan options.',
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
        Limited-time offer: LeapInvoice Pro for <strong>$1/month for 3 months</strong> — new accounts only.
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
                <a href="#offer" class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">The Offer</a>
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
                        <a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'PRO1USD3MO']) }}"
                            class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-medium shadow-sm transition hover:-translate-y-0.5">
                            Claim $1 Offer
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
                <a href="#offer" @click="mobileMenu = false" class="block py-2 text-gray-600 hover:text-teal-600 font-medium">The Offer</a>
                <a href="#included" @click="mobileMenu = false" class="block py-2 text-gray-600 hover:text-teal-600 font-medium">What's Included</a>
                <a href="#faq" @click="mobileMenu = false" class="block py-2 text-gray-600 hover:text-teal-600 font-medium">FAQ</a>
                <hr class="border-gray-200">
                @auth
                    <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}" class="block py-2 text-teal-600 font-semibold">{{ __('welcome.go_dashboard') }}</a>
                @else
                    <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="block py-2 text-gray-600 font-medium">{{ __('welcome.sign_in') }}</a>
                    <a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'PRO1USD3MO']) }}"
                        class="block w-full text-center py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold">
                        Claim $1 Offer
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
                        New accounts only — offer ends soon
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                        Get LeapInvoice
                        <span class="text-teal-600">Pro for $1</span>
                        for 3 months
                    </h1>

                    <p class="text-lg sm:text-xl text-gray-600 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        Unlimited invoices, VAT-ready tax tools, multi-currency support, and branded PDF exports —
                        all of LeapInvoice Pro, for just $1 a month over your first 3 months. No long-term contract,
                        cancel anytime.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-2">
                        @auth
                            <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                                class="px-8 py-4 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition hover:-translate-y-0.5 text-center">
                                {{ __('welcome.go_dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'PRO1USD3MO']) }}"
                                class="px-8 py-4 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition hover:-translate-y-0.5 text-center">
                                Claim $1 Pro Offer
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
                            No setup fees
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Cancel anytime
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            2-minute setup
                        </div>
                    </div>
                </div>

                {{-- Right: Pricing callout card --}}
                <div class="relative" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                    <div class="invoice-preview p-8 max-w-md mx-auto float-animation">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <div class="text-sm font-semibold text-teal-600 uppercase tracking-wider mb-1">LeapInvoice Pro</div>
                                <div class="text-xl font-bold text-gray-900">3-Month Intro Offer</div>
                            </div>
                            <div class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-semibold rounded-full">
                                Save 89%
                            </div>
                        </div>

                        <div class="flex items-baseline gap-3 mb-1">
                            <span class="text-5xl font-extrabold text-gray-900">$1</span>
                            <span class="text-gray-500">/month</span>
                        </div>
                        <div class="text-sm text-gray-400 mb-6">
                            <span class="price-strike">Regular price €9/month</span> — for your first 3 months
                        </div>

                        <ul class="space-y-3 mb-6 text-sm">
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
                            <li class="flex items-center gap-2 text-gray-700">
                                <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                                Branded PDF invoices
                            </li>
                        </ul>

                        @guest
                            <a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'PRO1USD3MO']) }}"
                                class="block w-full text-center px-6 py-3.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold transition hover:-translate-y-0.5 shadow-sm">
                                Claim $1 Pro Offer
                            </a>
                            <p class="text-xs text-center text-gray-400 mt-3">Renews at standard Pro pricing after 3 months. Cancel anytime.</p>
                        @endguest
                    </div>

                    <div class="absolute -top-4 -right-4 glass-card rounded-xl px-4 py-3 shadow-lg border border-white/50 float-animation float-delay-1" aria-hidden="true">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center">
                                <span class="emoji text-base">⏳</span>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Offer ends</div>
                                <div class="text-sm font-semibold text-gray-900">Limited time</div>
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
                    <div class="text-3xl sm:text-4xl font-extrabold stat-number">$1</div>
                    <div class="text-sm text-gray-500 mt-1">Per month, 3 months</div>
                </div>
            </div>
        </div>
    </section>

    {{-- The Offer, broken down --}}
    <section id="offer" class="py-20 lg:py-28 bg-gray-50/50" aria-labelledby="offer-heading">
        <div class="max-w-5xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 id="offer-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    How the $1-for-3-months offer works
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    No fine print you have to dig for — here's exactly what you're signing up for.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm text-center" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-14 h-14 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <span class="text-2xl font-extrabold text-teal-600" aria-hidden="true">1</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Create your free account</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Sign up in under 2 minutes — no credit card required to get started.</p>
                </div>
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <span class="text-2xl font-extrabold text-teal-600" aria-hidden="true">2</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Upgrade to Pro at $1/month</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">The $1 pricing is applied automatically for your first 3 billing cycles.</p>
                </div>
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <span class="text-2xl font-extrabold text-teal-600" aria-hidden="true">3</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Use every Pro feature</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Full Pro access from day one. Cancel before month 4 if it's not for you.</p>
                </div>
            </div>

            {{-- Price comparison table --}}
            <div class="mt-16 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up">
                <div class="grid sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-100">
                    <div class="p-8 text-center">
                        <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Free plan</div>
                        <div class="text-3xl font-extrabold text-gray-900">€0<span class="text-base font-medium text-gray-400">/mo</span></div>
                        <p class="text-sm text-gray-500 mt-2">Basic invoicing, always free</p>
                    </div>
                    <div class="p-8 text-center bg-teal-50">
                        <div class="text-sm font-semibold text-teal-600 uppercase tracking-wider mb-2">Pro — first 3 months</div>
                        <div class="text-3xl font-extrabold text-teal-700">$1<span class="text-base font-medium text-teal-500">/mo</span></div>
                        <p class="text-sm text-teal-600 mt-2 font-medium">This offer</p>
                    </div>
                    <div class="p-8 text-center">
                        <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Pro — after month 3</div>
                        <div class="text-3xl font-extrabold text-gray-900">€9<span class="text-base font-medium text-gray-400">/mo</span></div>
                        <p class="text-sm text-gray-500 mt-2">Standard Pro pricing, cancel anytime before</p>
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
                    Everything in Pro, from day one
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    The $1 offer isn't a stripped-down trial — it's the full LeapInvoice Pro plan.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Unlimited invoicing</h3>
                    <p class="text-gray-600 leading-relaxed">Create and send as many invoices as you need — no monthly caps.</p>
                </div>

                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-12 h-12 bg-violet-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 002.25 2.25h10.5a2.25 2.25 0 002.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0012 2.25z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">VAT &amp; tax tools</h3>
                    <p class="text-gray-600 leading-relaxed">Automatic VAT calculation and tax-ready reports built into every invoice.</p>
                </div>

                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Multi-currency support</h3>
                    <p class="text-gray-600 leading-relaxed">Bill clients in 50+ currencies with automatic conversion.</p>
                </div>

                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Expense tracking</h3>
                    <p class="text-gray-600 leading-relaxed">Log and categorize business expenses alongside your invoices.</p>
                </div>

                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-12 h-12 bg-rose-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Branded PDF exports</h3>
                    <p class="text-gray-600 leading-relaxed">Send polished, branded PDF invoices straight from LeapInvoice.</p>
                </div>

                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Unlimited clients</h3>
                    <p class="text-gray-600 leading-relaxed">Manage every client relationship in one organized workspace.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ (mirrors the FAQPage schema above) --}}
    <section id="faq" class="py-20 lg:py-28 bg-gray-50/50" aria-labelledby="faq-heading">
        <div class="max-w-3xl mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 id="faq-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    Questions about the $1 offer
                </h2>
            </div>

            <div class="space-y-4" data-aos="fade-up" data-aos-delay="100">
                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex items-center justify-between cursor-pointer font-semibold text-gray-900">
                        What does the $1 for 3 months offer include?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        You get full access to every LeapInvoice Pro feature — unlimited invoices, VAT-ready tax
                        tools, multi-currency support, expense tracking, and branded PDF exports — for $1 a month,
                        billed for 3 months.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex items-center justify-between cursor-pointer font-semibold text-gray-900">
                        What happens after the 3 months end?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        After your 3rd $1 payment, your subscription renews at the standard Pro price. You can
                        cancel any time before then and keep the Free plan instead.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex items-center justify-between cursor-pointer font-semibold text-gray-900">
                        Can I cancel anytime during the $1 period?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        Yes. Cancel from your account settings whenever you like — you won't be charged again
                        after cancelling.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex items-center justify-between cursor-pointer font-semibold text-gray-900">
                        Is this offer available to existing LeapInvoice users?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        This promo is for new LeapInvoice accounts upgrading to Pro for the first time. Existing
                        Pro subscribers should check the pricing page for current plan options.
                    </p>
                </details>
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="py-20 lg:py-28" aria-label="Claim the $1 Pro offer">
        <div class="max-w-4xl mx-auto px-6">
            <div class="cta-gradient rounded-3xl p-10 lg:p-16 text-center text-white relative overflow-hidden" data-aos="zoom-in" data-aos-duration="600">
                <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2" aria-hidden="true"></div>
                <div class="absolute bottom-0 right-0 w-48 h-48 bg-white/5 rounded-full translate-x-1/3 translate-y-1/3" aria-hidden="true"></div>

                <div class="relative">
                    <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">
                        Try Pro for $1 a month — 3 months, full access
                    </h2>
                    <p class="text-teal-100 text-lg max-w-xl mx-auto mb-8">
                        No contracts. No surprise fees. Cancel anytime before month 4.
                    </p>
                    @guest
                        <a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'PRO1USD3MO']) }}"
                            class="inline-flex px-8 py-4 bg-white text-teal-700 hover:bg-teal-50 rounded-xl font-semibold text-lg transition hover:-translate-y-0.5 shadow-lg">
                            Claim $1 Pro Offer
                        </a>
                    @else
                        <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                            class="inline-flex px-8 py-4 bg-white text-teal-700 hover:bg-teal-50 rounded-xl font-semibold text-lg transition hover:-translate-y-0.5 shadow-lg">
                            {{ __('welcome.go_dashboard') }}
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-400">
        <div class="max-w-7xl mx-auto px-6 py-12 lg:py-16">
            <div class="grid md:grid-cols-4 gap-8 mb-12">
                <div class="md:col-span-2">
                    <div class="text-2xl font-bold text-white mb-4">
                        Leap<span class="text-teal-400">Invoice</span>
                    </div>
                    <p class="text-gray-400 max-w-sm leading-relaxed">
                        Simple, fast invoicing for freelancers and small businesses.
                    </p>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">Offer</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#offer" class="hover:text-teal-400 transition">How It Works</a></li>
                        <li><a href="#included" class="hover:text-teal-400 transition">What's Included</a></li>
                        <li><a href="#faq" class="hover:text-teal-400 transition">FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4">Account</h4>
                    <ul class="space-y-2 text-sm">
                        @auth
                            <li><a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}" class="hover:text-teal-400 transition">{{ __('welcome.go_dashboard') }}</a></li>
                        @else
                            <li><a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="hover:text-teal-400 transition">{{ __('welcome.sign_in') }}</a></li>
                            <li><a href="{{ route('register', ['locale' => app()->getLocale(), 'promo' => 'PRO1USD3MO']) }}" class="hover:text-teal-400 transition">Claim $1 Offer</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-sm text-center text-gray-500">
                &copy; {{ date('Y') }} LeapInvoice. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({ once: true, duration: 600, offset: 80 });

            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });
        });
    </script>
</body>

</html>