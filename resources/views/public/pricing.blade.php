<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0d9488">

    {{--
        SEO NOTE:
        Title + H1 + first paragraph all target the phrase "invoicing pricing" / "invoice
        software pricing" / "LeapInvoice pricing plans" because that's the exact query this
        page is built to rank for. Keep that phrase intact in the <title>, meta description,
        H1, and at least one FAQ answer if you edit this later.
    --}}
    <title>LeapInvoice Pricing — Simple, Transparent Invoicing Plans</title>
    <meta name="description" content="Compare LeapInvoice pricing plans. Start free with Starter, or unlock unlimited invoices, VAT & tax reports, and multi-currency support with Professional at €9/month. No hidden fees, cancel anytime.">
    <meta name="author" content="LeapInvoice">

    {{-- Canonical + hreflang alternates for multi-language SEO --}}
    <link rel="canonical" href="{{ route('pricing.show', ['locale' => app()->getLocale()]) }}" />
    @php
        $availableLocales = config('app.available_locales', ['en', 'da', 'de', 'fr', 'es', 'nl']);
    @endphp
    @foreach ($availableLocales as $loc)
        <link rel="alternate" hreflang="{{ $loc }}"
            href="{{ route('pricing.show', ['locale' => $loc]) }}" />
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ route('pricing.show', ['locale' => config('app.fallback_locale', 'en')]) }}" />

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="LeapInvoice">
    <meta property="og:title" content="LeapInvoice Pricing — Simple, Transparent Invoicing Plans">
    <meta property="og:description" content="Start free with Starter, or go Professional for €9/month with unlimited invoices, VAT & tax reports, and multi-currency support.">
    <meta property="og:url" content="{{ route('pricing.show', ['locale' => app()->getLocale()]) }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
    <meta property="og:image" content="{{ asset('images/og-image-pricing.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="LeapInvoice Pricing — Simple, Transparent Invoicing Plans">
    <meta name="twitter:description" content="Start free with Starter, or go Professional for €9/month with unlimited invoices, VAT & tax reports, and multi-currency support.">
    <meta name="twitter:image" content="{{ asset('images/og-image-pricing.png') }}">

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
        Structured data: Organization + WebSite + a Product with two Offers (Starter, free;
        Professional, €9/mo) so both plans are eligible for price rich results, plus
        FAQPage markup (pulled from the FAQ section below).
    --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => route('pricing.show', ['locale' => app()->getLocale()]) . '#organization',
                    'name' => 'LeapInvoice',
                    'url' => route('landing', ['locale' => app()->getLocale()]),
                    'logo' => asset('images/logo.png'),
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => route('pricing.show', ['locale' => app()->getLocale()]) . '#webpage',
                    'name' => 'LeapInvoice Pricing',
                    'url' => route('pricing.show', ['locale' => app()->getLocale()]),
                    'isPartOf' => ['@id' => route('landing', ['locale' => app()->getLocale()]) . '#website'],
                    'inLanguage' => app()->getLocale(),
                ],
                [
                    '@type' => 'Product',
                    'name' => 'LeapInvoice',
                    'brand' => ['@type' => 'Brand', 'name' => 'LeapInvoice'],
                    'offers' => [
                        [
                            '@type' => 'Offer',
                            'name' => 'LeapInvoice Starter',
                            'price' => '0',
                            'priceCurrency' => 'EUR',
                            'availability' => 'https://schema.org/InStock',
                            'url' => route('pricing.show', ['locale' => app()->getLocale()]),
                            'category' => 'Free plan',
                        ],
                        [
                            '@type' => 'Offer',
                            'name' => 'LeapInvoice Professional',
                            'price' => '9',
                            'priceCurrency' => 'EUR',
                            'availability' => 'https://schema.org/InStock',
                            'url' => route('pricing.show', ['locale' => app()->getLocale()]),
                            'category' => 'Subscription plan',
                            'priceSpecification' => [
                                '@type' => 'UnitPriceSpecification',
                                'price' => '9',
                                'priceCurrency' => 'EUR',
                                'billingIncrement' => 1,
                                'unitCode' => 'MON',
                            ],
                        ],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'How much does LeapInvoice cost?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'LeapInvoice offers a free Starter plan for up to 5 invoices a month, and a Professional plan at €9 per month for unlimited invoices, VAT and tax reports, multi-currency support, custom templates, and priority support.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can I switch plans later?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. You can upgrade from Starter to Professional, or downgrade back to Starter, at any time from your account settings. Changes apply immediately and billing is prorated.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Is there a free trial for the Professional plan?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes, new accounts can start a free trial of the Professional plan with no credit card required. You will be notified before any charge is made.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can I cancel my LeapInvoice subscription anytime?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. You can cancel your Professional subscription at any time from your account settings and you will not be charged again after cancelling.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Are there any hidden fees?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'No. LeapInvoice pricing is fully transparent — the price you see is the price you pay, with no setup fees or hidden charges on either plan.',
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

        .feature-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px -12px rgba(13, 148, 136, 0.15);
        }

        .plan-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .plan-card:hover {
            transform: translateY(-4px);
        }

        .plan-card-featured {
            box-shadow: 0 25px 50px -12px rgba(13, 148, 136, 0.25);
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

        .popular-badge {
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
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
                <a href="#plans" class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">Plans</a>
                <a href="#compare" class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">Compare</a>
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
                        <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                            class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-medium shadow-sm transition hover:-translate-y-0.5">
                            Get Started Free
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
                <a href="#plans" @click="mobileMenu = false" class="block py-2 text-gray-600 hover:text-teal-600 font-medium">Plans</a>
                <a href="#compare" @click="mobileMenu = false" class="block py-2 text-gray-600 hover:text-teal-600 font-medium">Compare</a>
                <a href="#faq" @click="mobileMenu = false" class="block py-2 text-gray-600 hover:text-teal-600 font-medium">FAQ</a>
                <hr class="border-gray-200">
                @auth
                    <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}" class="block py-2 text-teal-600 font-semibold">{{ __('welcome.go_dashboard') }}</a>
                @else
                    <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="block py-2 text-gray-600 font-medium">{{ __('welcome.sign_in') }}</a>
                    <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                        class="block w-full text-center py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold">
                        Get Started Free
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
    {{-- Hero Section --}}
    <section class="hero-gradient relative pt-16 pb-16 lg:pt-20 lg:pb-20 overflow-hidden">
        <div class="absolute top-20 left-10 w-72 h-72 bg-teal-200/30 rounded-full blur-3xl" aria-hidden="true"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-teal-100/40 rounded-full blur-3xl" aria-hidden="true"></div>

        <div class="relative max-w-4xl mx-auto px-6 text-center" data-aos="fade-up" data-aos-duration="800">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-teal-50 border border-teal-200 rounded-full text-teal-700 text-sm font-medium">
                <span aria-hidden="true">💶</span>
                Simple, transparent invoicing pricing
            </div>

            <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                Pricing that scales
                <span class="text-teal-600">with your business</span>
            </h1>

            <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Start invoicing for free, then upgrade to Professional whenever you need unlimited invoices,
                VAT-ready tax tools, and multi-currency support. No hidden fees, no long-term contract —
                cancel anytime.
            </p>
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
                    <div class="text-3xl sm:text-4xl font-extrabold stat-number">€0</div>
                    <div class="text-sm text-gray-500 mt-1">To get started</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Pricing Plans --}}
    <section id="plans" class="py-20 lg:py-28 bg-gray-50/50" aria-labelledby="plans-heading">
        <div class="max-w-5xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 id="plans-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    Two plans. No confusing tiers.
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    Whether you're sending your first invoice or your thousandth, there's a LeapInvoice plan
                    priced for where you are.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto items-start">
                {{-- Starter plan --}}
                <div class="plan-card bg-white rounded-3xl p-8 lg:p-10 border border-gray-100 shadow-sm" data-aos="fade-up" data-aos-delay="0">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Starter</h3>
                    <div class="flex items-baseline gap-2 mt-4 mb-2">
                        <span class="text-5xl font-extrabold text-gray-900">€0</span>
                        <span class="text-gray-500">/month</span>
                    </div>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        Everything you need to get started with invoicing.
                    </p>

                    <ul class="space-y-3 mb-8 text-sm">
                        <li class="flex items-center gap-2 text-gray-700">
                            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Up to 5 invoices per month
                        </li>
                        <li class="flex items-center gap-2 text-gray-700">
                            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Expense tracking
                        </li>
                        <li class="flex items-center gap-2 text-gray-700">
                            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Client management
                        </li>
                        <li class="flex items-center gap-2 text-gray-700">
                            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            PDF export
                        </li>
                    </ul>

                    @guest
                        <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                            class="block w-full text-center px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-900 rounded-xl font-semibold transition">
                            Get Started Free
                        </a>
                    @else
                        <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                            class="block w-full text-center px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-900 rounded-xl font-semibold transition">
                            {{ __('welcome.go_dashboard') }}
                        </a>
                    @endguest
                </div>

                {{-- Professional plan --}}
                <div class="plan-card plan-card-featured relative bg-white rounded-3xl p-8 lg:p-10 border-2 border-teal-500" data-aos="fade-up" data-aos-delay="100">
                    <div class="popular-badge absolute -top-4 left-1/2 -translate-x-1/2 px-4 py-1.5 rounded-full text-white text-xs font-semibold shadow-md whitespace-nowrap">
                        Most Popular
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-1 mt-2">Professional</h3>
                    <div class="flex items-baseline gap-2 mt-4 mb-2">
                        <span class="text-5xl font-extrabold text-gray-900">€9</span>
                        <span class="text-gray-500">/month</span>
                    </div>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        For growing businesses that need more power.
                    </p>

                    <ul class="space-y-3 mb-8 text-sm">
                        <li class="flex items-center gap-2 text-gray-700">
                            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Unlimited invoices
                        </li>
                        <li class="flex items-center gap-2 text-gray-700">
                            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            VAT &amp; tax reports
                        </li>
                        <li class="flex items-center gap-2 text-gray-700">
                            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Multi-currency support
                        </li>
                        <li class="flex items-center gap-2 text-gray-700">
                            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Custom invoice templates
                        </li>
                        <li class="flex items-center gap-2 text-gray-700">
                            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Priority support
                        </li>
                    </ul>

                    <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                        class="block w-full text-center px-6 py-3.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold transition hover:-translate-y-0.5 shadow-sm">
                        Start Free Trial
                    </a>
                    <p class="text-xs text-center text-gray-400 mt-3">No credit card required to start.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Plan comparison table --}}
    <section id="compare" class="py-20 lg:py-28 bg-white" aria-labelledby="compare-heading">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 id="compare-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    Compare Starter vs Professional
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    A closer look at what's included in each LeapInvoice plan.
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up">
                <div class="grid grid-cols-3 text-sm">
                    <div class="p-4 sm:p-6 font-semibold text-gray-500 border-b border-gray-100">Feature</div>
                    <div class="p-4 sm:p-6 font-semibold text-gray-900 text-center border-b border-gray-100">Starter</div>
                    <div class="p-4 sm:p-6 font-semibold text-teal-700 text-center border-b border-gray-100 bg-teal-50">Professional</div>

                    <div class="p-4 sm:p-6 text-gray-600 border-b border-gray-100">Monthly invoices</div>
                    <div class="p-4 sm:p-6 text-center text-gray-700 border-b border-gray-100">5</div>
                    <div class="p-4 sm:p-6 text-center text-teal-700 font-medium border-b border-gray-100 bg-teal-50/50">Unlimited</div>

                    <div class="p-4 sm:p-6 text-gray-600 border-b border-gray-100">Expense tracking</div>
                    <div class="p-4 sm:p-6 text-center border-b border-gray-100">
                        <svg class="w-5 h-5 text-teal-500 mx-auto" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                    </div>
                    <div class="p-4 sm:p-6 text-center border-b border-gray-100 bg-teal-50/50">
                        <svg class="w-5 h-5 text-teal-500 mx-auto" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                    </div>

                    <div class="p-4 sm:p-6 text-gray-600 border-b border-gray-100">Client management</div>
                    <div class="p-4 sm:p-6 text-center border-b border-gray-100">
                        <svg class="w-5 h-5 text-teal-500 mx-auto" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                    </div>
                    <div class="p-4 sm:p-6 text-center border-b border-gray-100 bg-teal-50/50">
                        <svg class="w-5 h-5 text-teal-500 mx-auto" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                    </div>

                    <div class="p-4 sm:p-6 text-gray-600 border-b border-gray-100">PDF export</div>
                    <div class="p-4 sm:p-6 text-center border-b border-gray-100">
                        <svg class="w-5 h-5 text-teal-500 mx-auto" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                    </div>
                    <div class="p-4 sm:p-6 text-center border-b border-gray-100 bg-teal-50/50">
                        <svg class="w-5 h-5 text-teal-500 mx-auto" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                    </div>

                    <div class="p-4 sm:p-6 text-gray-600 border-b border-gray-100">VAT &amp; tax reports</div>
                    <div class="p-4 sm:p-6 text-center text-gray-300 border-b border-gray-100">—</div>
                    <div class="p-4 sm:p-6 text-center border-b border-gray-100 bg-teal-50/50">
                        <svg class="w-5 h-5 text-teal-500 mx-auto" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                    </div>

                    <div class="p-4 sm:p-6 text-gray-600 border-b border-gray-100">Multi-currency support</div>
                    <div class="p-4 sm:p-6 text-center text-gray-300 border-b border-gray-100">—</div>
                    <div class="p-4 sm:p-6 text-center border-b border-gray-100 bg-teal-50/50">
                        <svg class="w-5 h-5 text-teal-500 mx-auto" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                    </div>

                    <div class="p-4 sm:p-6 text-gray-600 border-b border-gray-100">Custom invoice templates</div>
                    <div class="p-4 sm:p-6 text-center text-gray-300 border-b border-gray-100">—</div>
                    <div class="p-4 sm:p-6 text-center border-b border-gray-100 bg-teal-50/50">
                        <svg class="w-5 h-5 text-teal-500 mx-auto" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                    </div>

                    <div class="p-4 sm:p-6 text-gray-600">Support</div>
                    <div class="p-4 sm:p-6 text-center text-gray-700">Standard</div>
                    <div class="p-4 sm:p-6 text-center text-teal-700 font-medium bg-teal-50/50">Priority</div>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ (mirrors the FAQPage schema above) --}}
    <section id="faq" class="py-20 lg:py-28 bg-gray-50/50" aria-labelledby="faq-heading">
        <div class="max-w-3xl mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 id="faq-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    Pricing questions, answered
                </h2>
            </div>

            <div class="space-y-4" data-aos="fade-up" data-aos-delay="100">
                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex items-center justify-between cursor-pointer font-semibold text-gray-900">
                        How much does LeapInvoice cost?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        LeapInvoice offers a free Starter plan for up to 5 invoices a month, and a Professional
                        plan at €9 per month for unlimited invoices, VAT and tax reports, multi-currency support,
                        custom templates, and priority support.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex items-center justify-between cursor-pointer font-semibold text-gray-900">
                        Can I switch plans later?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        Yes. You can upgrade from Starter to Professional, or downgrade back to Starter, at any
                        time from your account settings. Changes apply immediately and billing is prorated.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex items-center justify-between cursor-pointer font-semibold text-gray-900">
                        Is there a free trial for the Professional plan?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        Yes, new accounts can start a free trial of the Professional plan with no credit card
                        required. You'll be notified before any charge is made.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex items-center justify-between cursor-pointer font-semibold text-gray-900">
                        Can I cancel my subscription anytime?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        Yes. Cancel your Professional subscription anytime from your account settings — you
                        won't be charged again after cancelling.
                    </p>
                </details>

                <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <summary class="flex items-center justify-between cursor-pointer font-semibold text-gray-900">
                        Are there any hidden fees?
                        <svg class="faq-chevron w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        No. LeapInvoice pricing is fully transparent — the price you see is the price you pay,
                        with no setup fees or hidden charges on either plan.
                    </p>
                </details>
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="py-20 lg:py-28" aria-label="Get started with LeapInvoice">
        <div class="max-w-4xl mx-auto px-6">
            <div class="cta-gradient rounded-3xl p-10 lg:p-16 text-center text-white relative overflow-hidden" data-aos="zoom-in" data-aos-duration="600">
                <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2" aria-hidden="true"></div>
                <div class="absolute bottom-0 right-0 w-48 h-48 bg-white/5 rounded-full translate-x-1/3 translate-y-1/3" aria-hidden="true"></div>

                <div class="relative">
                    <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">
                        Ready to simplify your invoicing?
                    </h2>
                    <p class="text-teal-100 text-lg max-w-xl mx-auto mb-8">
                        Start free on Starter, or try Professional risk-free. No contracts, no surprise fees.
                    </p>
                    @guest
                        <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                            class="inline-flex px-8 py-4 bg-white text-teal-700 hover:bg-teal-50 rounded-xl font-semibold text-lg transition hover:-translate-y-0.5 shadow-lg">
                            Get Started Free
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
                    <h4 class="text-white font-semibold mb-4">Pricing</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#plans" class="hover:text-teal-400 transition">Plans</a></li>
                        <li><a href="#compare" class="hover:text-teal-400 transition">Compare</a></li>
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
                            <li><a href="{{ route('register', ['locale' => app()->getLocale()]) }}" class="hover:text-teal-400 transition">Get Started Free</a></li>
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