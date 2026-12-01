<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.analytics')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0d9488">

    <title>LeapInvoice — {{ __('welcome.meta_title') }}</title>
    <meta name="description" content="{{ __('welcome.meta_description') }}">
    <meta name="author" content="LeapInvoice">

    {{-- Canonical + hreflang alternates for multi-language SEO --}}
    <link rel="canonical" href="{{ route('landing', ['locale' => app()->getLocale()]) }}" />
    @php
        // Adjust this to match the locales actually configured in config/app.php
        $availableLocales = config('app.available_locales', ['en', 'da', 'de', 'fr', 'es', 'nl']);
    @endphp
    @foreach ($availableLocales as $loc)
        <link rel="alternate" hreflang="{{ $loc }}"
            href="{{ route('landing', ['locale' => $loc]) }}" />
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ route('landing', ['locale' => 'en']) }}" />

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="LeapInvoice">
    <meta property="og:title" content="LeapInvoice — {{ __('welcome.meta_title') }}">
    <meta property="og:description" content="{{ __('welcome.meta_description') }}">
    <meta property="og:url" content="{{ route('landing', ['locale' => app()->getLocale()]) }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="LeapInvoice — {{ __('welcome.meta_title') }}">
    <meta name="twitter:description" content="{{ __('welcome.meta_description') }}">
    <meta name="twitter:image" content="{{ asset('images/og-image.png') }}">

    {{-- Favicons --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    @if (config('app.analytics.google_site_verification'))
    <meta name="google-site-verification" content="{{ config('app.analytics.google_site_verification') }}" />
    @endif

    {{-- Performance: establish early connection to third-party origin --}}
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="dns-prefetch" href="https://unpkg.com">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- Structured data: helps search engines understand the product and show rich results --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => route('landing', ['locale' => app()->getLocale()]) . '#organization',
                    'name' => 'LeapInvoice',
                    'url' => route('landing', ['locale' => app()->getLocale()]),
                    'logo' => asset('images/logo.png'),
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => route('landing', ['locale' => app()->getLocale()]) . '#website',
                    'name' => 'LeapInvoice',
                    'url' => route('landing', ['locale' => app()->getLocale()]),
                    'publisher' => ['@id' => route('landing', ['locale' => app()->getLocale()]) . '#organization'],
                    'inLanguage' => app()->getLocale(),
                ],
                [
                    '@type' => 'SoftwareApplication',
                    'name' => 'LeapInvoice',
                    'applicationCategory' => 'FinanceApplication',
                    'operatingSystem' => 'Web',
                    'description' => __('welcome.meta_description'),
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

        .float-delay-3 {
            animation-delay: 3s;
        }

        .feature-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px -12px rgba(13, 148, 136, 0.15);
        }

        .step-line::after {
            content: '';
            position: absolute;
            top: 2.5rem;
            left: 50%;
            width: 2px;
            height: calc(100% - 2.5rem);
            background: linear-gradient(to bottom, #99f6e4, #f0fdfa);
        }

        @media (min-width: 768px) {
            .step-line::after {
                display: none;
            }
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
    </style>
</head>

<body class="relative overflow-x-hidden antialiased text-gray-900" x-data="{ mobileMenu: false }">

    {{-- Navigation --}}
    <nav aria-label="{{ __('welcome.nav_features') }}" class="fixed top-0 inset-x-0 z-50 transition-all duration-300" x-data="{ scrolled: false }"
        x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 20)"
        :class="scrolled ? 'bg-white/80 backdrop-blur-lg shadow-sm' : 'bg-transparent'">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}"
                class="text-2xl sm:text-3xl font-bold text-gray-900 hover:opacity-80 transition" aria-label="LeapInvoice home">
                Leap<span class="text-teal-600">Invoice</span>
            </a>

            {{-- Desktop nav links --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="#features"
                    class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">{{ __('welcome.nav_features') }}</a>
                <a href="#how-it-works"
                    class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">{{ __('welcome.nav_how_it_works') }}</a>
                <a href="#pricing"
                    class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">{{ __('welcome.nav_pricing') }}</a>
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
                        <a href="{{ route('register.partner', ['locale' => app()->getLocale()]) }}"
                            class="px-4 py-2 text-sm font-semibold text-teal-700 bg-teal-50 border border-teal-200 rounded-xl hover:bg-teal-100 transition">
                            <span aria-hidden="true">🤝</span> Become a Partner
                        </a>
                        <a href="{{ route('login', ['locale' => app()->getLocale()]) }}"
                            class="px-5 py-2.5 text-gray-600 hover:text-teal-600 font-medium transition">
                            {{ __('welcome.sign_in') }}
                        </a>
                        <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                            class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-medium shadow-sm transition hover:-translate-y-0.5">
                            {{ __('welcome.get_started') }}
                        </a>
                    @endauth
                </div>

                {{-- Mobile hamburger --}}
                <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition"
                    aria-label="Toggle navigation menu" :aria-expanded="mobileMenu.toString()">
                    <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div x-show="mobileMenu" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden bg-white/95 backdrop-blur-lg border-t border-gray-100 shadow-lg">
            <div class="px-6 py-4 space-y-3">
                <a href="#features" @click="mobileMenu = false"
                    class="block py-2 text-gray-600 hover:text-teal-600 font-medium">{{ __('welcome.nav_features') }}</a>
                <a href="#how-it-works" @click="mobileMenu = false"
                    class="block py-2 text-gray-600 hover:text-teal-600 font-medium">{{ __('welcome.nav_how_it_works') }}</a>
                <a href="#pricing" @click="mobileMenu = false"
                    class="block py-2 text-gray-600 hover:text-teal-600 font-medium">{{ __('welcome.nav_pricing') }}</a>
                <hr class="border-gray-200">
                @auth
                    <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                        class="block py-2 text-teal-600 font-semibold">{{ __('welcome.go_dashboard') }}</a>
                @else
                    <a href="{{ route('login', ['locale' => app()->getLocale()]) }}"
                        class="block py-2 text-gray-600 font-medium">{{ __('welcome.sign_in') }}</a>
                    <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                        class="block w-full text-center py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold">
                        {{ __('welcome.get_started') }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
    {{-- Hero Section --}}
    <section class="hero-gradient relative pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden">
        {{-- Decorative blobs --}}
        <div class="absolute top-20 left-10 w-72 h-72 bg-teal-200/30 rounded-full blur-3xl" aria-hidden="true"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-teal-100/40 rounded-full blur-3xl" aria-hidden="true"></div>

        <div class="relative max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                {{-- Left: Copy --}}
                <div class="text-center lg:text-left space-y-6" data-aos="fade-right" data-aos-duration="800">
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 bg-teal-50 border border-teal-200 rounded-full text-teal-700 text-sm font-medium">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        {{ __('welcome.badge') }}
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                        {{ __('welcome.hero_title_1') }}
                        <span class="text-teal-600">{{ __('welcome.hero_title_highlight') }}</span>
                        {{ __('welcome.hero_title_2') }}
                    </h1>

                    <p class="text-lg sm:text-xl text-gray-600 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        {{ __('welcome.subtitle') }}
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-2">
                        @auth
                            <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                                class="px-8 py-4 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition hover:-translate-y-0.5 text-center">
                                {{ __('welcome.go_dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                                class="px-8 py-4 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition hover:-translate-y-0.5 text-center">
                                {{ __('welcome.get_started') }}
                            </a>
                            <a href="#features"
                                class="px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 rounded-xl font-semibold border border-gray-200 shadow-sm transition hover:-translate-y-0.5 text-center">
                                {{ __('welcome.learn_more') }}
                            </a>
                        @endauth
                    </div>

                    <div class="flex items-center gap-6 justify-center lg:justify-start pt-4 text-sm text-gray-500">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ __('welcome.hero_check_1') }}
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ __('welcome.hero_check_2') }}
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ __('welcome.hero_check_3') }}
                        </div>
                    </div>
                </div>

                {{-- Right: Invoice preview mockup --}}
                <div class="relative hidden lg:block" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200" role="img" aria-label="Sample paid invoice preview showing a €3,800.00 total">
                    <div class="invoice-preview p-8 max-w-md mx-auto float-animation">
                        {{-- Invoice header --}}
                        <div class="flex justify-between items-start mb-8">
                            <div>
                                <div class="text-xl font-bold text-gray-900">{{ __('welcome.invoice_preview') }}</div>
                                <div class="text-sm text-gray-400 mt-1">#INV-2024-0042</div>
                            </div>
                            <div class="px-3 py-1 bg-emerald-50 text-emerald-600 text-xs font-semibold rounded-full">
                                {{ __('welcome.invoice_paid') }}
                            </div>
                        </div>

                        {{-- Invoice details --}}
                        <div class="grid grid-cols-2 gap-4 mb-8 text-sm">
                            <div>
                                <div class="text-gray-400 text-xs uppercase tracking-wider mb-1">
                                    {{ __('welcome.invoice_from') }}
                                </div>
                                <div class="font-medium text-gray-700">LeapInvoice ApS</div>
                            </div>
                            <div>
                                <div class="text-gray-400 text-xs uppercase tracking-wider mb-1">
                                    {{ __('welcome.invoice_to') }}
                                </div>
                                <div class="font-medium text-gray-700">Acme Corp</div>
                            </div>
                            <div>
                                <div class="text-gray-400 text-xs uppercase tracking-wider mb-1">
                                    {{ __('welcome.invoice_date') }}
                                </div>
                                <div class="font-medium text-gray-700">{{ now()->format('M d, Y') }}</div>
                            </div>
                            <div>
                                <div class="text-gray-400 text-xs uppercase tracking-wider mb-1">
                                    {{ __('welcome.invoice_due') }}
                                </div>
                                <div class="font-medium text-gray-700">{{ now()->addDays(14)->format('M d, Y') }}</div>
                            </div>
                        </div>

                        {{-- Line items --}}
                        <div class="border-t border-gray-100 pt-4 space-y-3 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Web Development</span>
                                <span class="font-medium">€2,400.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">UI/UX Design</span>
                                <span class="font-medium">€800.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Consulting</span>
                                <span class="font-medium">€600.00</span>
                            </div>
                        </div>

                        {{-- Total --}}
                        <div class="border-t-2 border-gray-200 pt-4 flex justify-between items-center">
                            <span
                                class="text-sm font-medium text-gray-500 uppercase tracking-wider">{{ __('welcome.invoice_total') }}</span>
                            <span class="text-2xl font-bold text-gray-900">€3,800.00</span>
                        </div>
                    </div>

                    {{-- Floating accent cards --}}
                    <div
                        class="absolute -top-4 -right-4 glass-card rounded-xl px-4 py-3 shadow-lg border border-white/50 float-animation float-delay-1" aria-hidden="true">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">{{ __('welcome.float_payment') }}</div>
                                <div class="text-sm font-semibold text-gray-900">€3,800.00</div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="absolute -bottom-4 -left-4 glass-card rounded-xl px-4 py-3 shadow-lg border border-white/50 float-animation float-delay-2" aria-hidden="true">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">{{ __('welcome.float_this_month') }}</div>
                                <div class="text-sm font-semibold text-gray-900">+24%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Social proof / stats --}}
    <section class="py-16 bg-white border-b border-gray-100" aria-label="LeapInvoice usage statistics">
        <div class="max-w-5xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center" data-aos="fade-up" data-aos-duration="600">
                <div>
                    <div class="text-3xl sm:text-4xl font-extrabold stat-number">10k+</div>
                    <div class="text-sm text-gray-500 mt-1">{{ __('welcome.stat_invoices') }}</div>
                </div>
                <div>
                    <div class="text-3xl sm:text-4xl font-extrabold stat-number">6</div>
                    <div class="text-sm text-gray-500 mt-1">{{ __('welcome.stat_languages') }}</div>
                </div>
                <div>
                    <div class="text-3xl sm:text-4xl font-extrabold stat-number">50+</div>
                    <div class="text-sm text-gray-500 mt-1">{{ __('welcome.stat_currencies') }}</div>
                </div>
                <div>
                    <div class="text-3xl sm:text-4xl font-extrabold stat-number">99.9%</div>
                    <div class="text-sm text-gray-500 mt-1">{{ __('welcome.stat_uptime') }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="py-20 lg:py-28 bg-gray-50/50" aria-labelledby="features-heading">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 id="features-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    {{ __('welcome.features_title') }}
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    {{ __('welcome.features_subtitle') }}
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Feature 1: Invoicing --}}
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="0">
                    <div class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('welcome.feature_invoicing_title') }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ __('welcome.feature_invoicing_desc') }}</p>
                </div>

                {{-- Feature 2: Expense Tracking --}}
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="100">
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('welcome.feature_expenses_title') }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ __('welcome.feature_expenses_desc') }}</p>
                </div>

                {{-- Feature 3: Client Management --}}
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="200">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('welcome.feature_clients_title') }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ __('welcome.feature_clients_desc') }}</p>
                </div>

                {{-- Feature 4: VAT & Tax --}}
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="0">
                    <div class="w-12 h-12 bg-violet-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V13.5zm0 2.25h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 002.25 2.25h10.5a2.25 2.25 0 002.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0012 2.25z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('welcome.feature_vat_title') }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ __('welcome.feature_vat_desc') }}</p>
                </div>

                {{-- Feature 5: Multi-Currency --}}
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="100">
                    <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('welcome.feature_currency_title') }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ __('welcome.feature_currency_desc') }}</p>
                </div>

                {{-- Feature 6: PDF & Email --}}
                <div class="feature-card bg-white rounded-2xl p-8 border border-gray-100 shadow-sm" data-aos="fade-up"
                    data-aos-delay="200">
                    <div class="w-12 h-12 bg-rose-50 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('welcome.feature_pdf_title') }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ __('welcome.feature_pdf_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section id="how-it-works" class="py-20 lg:py-28 bg-white" aria-labelledby="how-it-works-heading">
        <div class="max-w-5xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 id="how-it-works-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    {{ __('welcome.how_title') }}
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    {{ __('welcome.how_subtitle') }}
                </p>
            </div>

            <ol class="grid md:grid-cols-3 gap-8 md:gap-12 list-none">
                {{-- Step 1 --}}
                <li class="relative text-center step-line" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-16 h-16 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <span class="text-2xl font-extrabold text-teal-600" aria-hidden="true">1</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('welcome.step1_title') }}</h3>
                    <p class="text-gray-600">{{ __('welcome.step1_desc') }}</p>
                </li>

                {{-- Step 2 --}}
                <li class="relative text-center step-line" data-aos="fade-up" data-aos-delay="150">
                    <div class="w-16 h-16 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <span class="text-2xl font-extrabold text-teal-600" aria-hidden="true">2</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('welcome.step2_title') }}</h3>
                    <p class="text-gray-600">{{ __('welcome.step2_desc') }}</p>
                </li>

                {{-- Step 3 --}}
                <li class="relative text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <span class="text-2xl font-extrabold text-teal-600" aria-hidden="true">3</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('welcome.step3_title') }}</h3>
                    <p class="text-gray-600">{{ __('welcome.step3_desc') }}</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- Free Invoice Generator Section --}}
<section class="py-20 lg:py-28 bg-white" aria-labelledby="generator-heading">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
            <h2 id="generator-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                Need a Quick Invoice?
            </h2>
            <p class="mt-4 text-lg text-gray-600">
                Try our free invoice generator. No sign-up required. Create professional invoices in seconds.
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 items-center">
            {{-- Left: Features --}}
            <div class="space-y-6" data-aos="fade-right" data-aos-duration="800">
                <div class="flex gap-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-teal-500 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Instant Generation</h3>
                        <p class="mt-2 text-gray-600">Create professional invoices in seconds without any setup</p>
                    </div>
                </div>


                <div class="flex gap-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-teal-500 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Download as PDF</h3>
                        <p class="mt-2 text-gray-600">Export professional PDF invoices ready to send to clients</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-teal-500 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">100% Secure</h3>
                        <p class="mt-2 text-gray-600">Your data is never stored. Complete privacy guaranteed.</p>
                    </div>
                </div>

                <a href="{{ route('public.invoices.create', ['locale' => app()->getLocale()]) }}"
                    class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold transition hover:-translate-y-0.5 shadow-lg">
                    Try Free Generator
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>

            {{-- Right: Preview/Illustration --}}
            <div class="relative" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <div class="bg-gradient-to-br from-teal-50 to-emerald-50 rounded-2xl p-8 border border-teal-100">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-semibold text-gray-600">Invoice</div>
                            <div class="px-2 py-1 bg-emerald-100 text-emerald-700 text-xs rounded font-semibold">Ready</div>
                        </div>
                        <div class="space-y-3 bg-white p-4 rounded-lg">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Web Design</span>
                                <span class="font-semibold">€2,500</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Development</span>
                                <span class="font-semibold">€3,200</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Support</span>
                                <span class="font-semibold">€800</span>
                            </div>
                            <div class="border-t pt-3">
                                <div class="flex justify-between">
                                    <span class="font-semibold text-gray-900">Total</span>
                                    <span class="font-bold text-lg text-teal-600">€6,500</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    {{-- Pricing Teaser --}}
    <section id="pricing" class="py-20 lg:py-28 bg-gray-50/50" aria-labelledby="pricing-heading">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
                <h2 id="pricing-heading" class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                    {{ __('welcome.pricing_title') }}
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    {{ __('welcome.pricing_subtitle') }}
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up"
                data-aos-delay="100">
                <div class="grid md:grid-cols-2">
                    {{-- Free plan --}}
                    <div class="p-8 lg:p-10">
                        <div class="text-sm font-semibold text-teal-600 uppercase tracking-wider mb-2">
                            {{ __('welcome.plan_free_label') }}
                        </div>
                        <div class="flex items-baseline gap-1 mb-4">
                            <span class="text-5xl font-extrabold text-gray-900">€0</span>
                            <span class="text-gray-500">/{{ __('welcome.plan_month') }}</span>
                        </div>
                        <p class="text-gray-600 mb-6">{{ __('welcome.plan_free_desc') }}</p>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ __('welcome.plan_free_f1') }}
                            </li>
                            <li class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ __('welcome.plan_free_f2') }}
                            </li>
                            <li class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ __('welcome.plan_free_f3') }}
                            </li>
                            <li class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-5 h-5 text-teal-500 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ __('welcome.plan_free_f4') }}
                            </li>
                        </ul>
                        @guest
                            <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                                class="block w-full text-center px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold transition hover:-translate-y-0.5 shadow-sm">
                                {{ __('welcome.get_started') }}
                            </a>
                        @endguest
                    </div>

                    {{-- Pro plan --}}
                    <div class="p-8 lg:p-10 bg-gradient-to-br from-teal-600 to-teal-700 text-white relative">
                        <div
                            class="absolute top-4 right-4 px-3 py-1 bg-white/20 rounded-full text-xs font-semibold backdrop-blur-sm">
                            {{ __('welcome.plan_popular') }}
                        </div>
                        <div class="text-sm font-semibold text-teal-200 uppercase tracking-wider mb-2">
                            {{ __('welcome.plan_pro_label') }}
                        </div>
                        <div class="flex items-baseline gap-1 mb-4">
                            <span class="text-5xl font-extrabold">€9</span>
                            <span class="text-teal-200">/{{ __('welcome.plan_month') }}</span>
                        </div>
                        <p class="text-teal-100 mb-6">{{ __('welcome.plan_pro_desc') }}</p>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center gap-2 text-sm text-teal-50">
                                <svg class="w-5 h-5 text-teal-300 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ __('welcome.plan_pro_f1') }}
                            </li>
                            <li class="flex items-center gap-2 text-sm text-teal-50">
                                <svg class="w-5 h-5 text-teal-300 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ __('welcome.plan_pro_f2') }}
                            </li>
                            <li class="flex items-center gap-2 text-sm text-teal-50">
                                <svg class="w-5 h-5 text-teal-300 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ __('welcome.plan_pro_f3') }}
                            </li>
                            <li class="flex items-center gap-2 text-sm text-teal-50">
                                <svg class="w-5 h-5 text-teal-300 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ __('welcome.plan_pro_f4') }}
                            </li>
                            <li class="flex items-center gap-2 text-sm text-teal-50">
                                <svg class="w-5 h-5 text-teal-300 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ __('welcome.plan_pro_f5') }}
                            </li>
                        </ul>
                        @guest
                            <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                                class="block w-full text-center px-6 py-3 bg-white text-teal-700 hover:bg-teal-50 rounded-xl font-semibold transition hover:-translate-y-0.5 shadow-sm">
                                {{ __('welcome.plan_pro_cta') }}
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="py-20 lg:py-28" aria-label="{{ __('welcome.cta_title') }}">
        <div class="max-w-4xl mx-auto px-6">
            <div class="cta-gradient rounded-3xl p-10 lg:p-16 text-center text-white relative overflow-hidden"
                data-aos="zoom-in" data-aos-duration="600">
                {{-- Decorative elements --}}
                <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2" aria-hidden="true">
                </div>
                <div
                    class="absolute bottom-0 right-0 w-48 h-48 bg-white/5 rounded-full translate-x-1/3 translate-y-1/3" aria-hidden="true">
                </div>

                <div class="relative">
                    <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">
                        {{ __('welcome.cta_title') }}
                    </h2>
                    <p class="text-teal-100 text-lg max-w-xl mx-auto mb-8">
                        {{ __('welcome.cta_subtitle') }}
                    </p>
                    @guest
                        <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                            class="inline-flex px-8 py-4 bg-white text-teal-700 hover:bg-teal-50 rounded-xl font-semibold text-lg transition hover:-translate-y-0.5 shadow-lg">
                            {{ __('welcome.cta_button') }}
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
            <div class="grid md:grid-cols-5 gap-8 mb-12">
                {{-- Brand --}}
                <div class="md:col-span-2">
                    <div class="text-2xl font-bold text-white mb-4">
                        Leap<span class="text-teal-400">Invoice</span>
                    </div>
                    <p class="text-gray-400 max-w-sm leading-relaxed">
                        {{ __('welcome.footer_desc') }}
                    </p>
                </div>

                {{-- Product --}}
                <div>
                    <h4 class="text-white font-semibold mb-4">{{ __('welcome.footer_product') }}</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#features"
                                class="hover:text-teal-400 transition">{{ __('welcome.nav_features') }}</a></li>
                        <li><a href="#pricing"
                                class="hover:text-teal-400 transition">{{ __('welcome.nav_pricing') }}</a></li>
                        <li><a href="#how-it-works"
                                class="hover:text-teal-400 transition">{{ __('welcome.nav_how_it_works') }}</a></li>
                        <li><a href="{{ url('/' . app()->getLocale() . '/best-invoice-software') }}"
                                class="hover:text-teal-400 transition">Best invoice software</a></li>
                        <li><a href="{{ url('/' . app()->getLocale() . '/free-invoice-software') }}"
                                class="hover:text-teal-400 transition">Free invoice software</a></li>
                        <li><a href="{{ url('/blog') }}"
                                class="hover:text-teal-400 transition">Blog</a></li>
                    </ul>
                </div>

                {{-- Free tools --}}
                <div>
                    <h4 class="text-white font-semibold mb-4">Free tools</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('public.invoices.create', ['locale' => app()->getLocale()]) }}"
                                class="hover:text-teal-400 transition">Invoice generator</a></li>
                        <li><a href="{{ url('/' . app()->getLocale() . '/vat-calculator') }}"
                                class="hover:text-teal-400 transition">VAT calculator</a></li>
                        <li><a href="{{ url('/' . app()->getLocale() . '/late-payment-interest-calculator') }}"
                                class="hover:text-teal-400 transition">Late payment calculator</a></li>
                    </ul>
                </div>

                {{-- Account --}}
                <div>
                    <h4 class="text-white font-semibold mb-4">{{ __('welcome.footer_account') }}</h4>
                    <ul class="space-y-2 text-sm">
                        @auth
                            <li><a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                                    class="hover:text-teal-400 transition">{{ __('welcome.go_dashboard') }}</a></li>
                        @else
                            <li><a href="{{ route('login', ['locale' => app()->getLocale()]) }}"
                                    class="hover:text-teal-400 transition">{{ __('welcome.sign_in') }}</a></li>
                            <li><a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                                    class="hover:text-teal-400 transition">{{ __('welcome.get_started') }}</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            @guest
            <div class="border-t border-gray-800 pt-8 mb-8">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 rounded-2xl bg-white/5 px-6 py-5">
                    <div class="flex items-center gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-500/20 text-teal-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15a.75.75 0 0 1 .75.75v11.25a.75.75 0 0 1-.75.75h-15a.75.75 0 0 1-.75-.75V3.75A.75.75 0 0 1 4.5 3Zm3 18v-4.5h9V21" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">Want to become a partner?</p>
                            <p class="text-xs text-gray-400">Create a partner workspace and manage clients, invoices, and collaborations.</p>
                        </div>
                    </div>
                    <a href="{{ route('register.partner', ['locale' => app()->getLocale()]) }}"
                        class="shrink-0 rounded-xl bg-teal-500 hover:bg-teal-400 px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5">
                        🤝 Become a Partner
                    </a>
                </div>
            </div>
            @endguest

            <div class="border-t border-gray-800 pt-8 text-sm text-center text-gray-500">
                &copy; {{ date('Y') }} LeapInvoice. {{ __('welcome.footer_rights') }}
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({ once: true, duration: 600, offset: 80 });

            // Smooth scroll for anchor links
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