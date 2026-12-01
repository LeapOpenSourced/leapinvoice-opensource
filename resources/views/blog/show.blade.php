<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.analytics')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0d9488">

    <title>{{ $post['title'] }} | LeapInvoice</title>
    @if ($post['description'])
        <meta name="description" content="{{ $post['description'] }}">
    @endif
    <link rel="canonical" href="{{ route('blog.show', ['slug' => $post['slug']]) }}" />

    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post['title'] }}">
    @if ($post['description'])
        <meta property="og:description" content="{{ $post['description'] }}">
    @endif
    <meta property="og:url" content="{{ route('blog.show', ['slug' => $post['slug']]) }}">
    @if ($post['date'])
        <meta property="article:published_time" content="{{ $post['date'] }}">
    @endif
    @if ($post['author'])
        <meta property="article:author" content="{{ $post['author'] }}">
    @endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $post['title'] }}">
    @if ($post['description'])
        <meta name="twitter:description" content="{{ $post['description'] }}">
    @endif

    @php
        $blogPostUrl = route('blog.show', ['slug' => $post['slug']]);
        $structured = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('landing', ['locale' => app()->getLocale()])],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => url('/blog')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $blogPostUrl],
                    ],
                ],
                array_filter([
                    '@type' => 'Article',
                    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $blogPostUrl],
                    'headline' => $post['title'],
                    'description' => $post['description'],
                    'datePublished' => $post['date'],
                    'dateModified' => $post['date'],
                    'author' => $post['author'] ? ['@type' => 'Organization', 'name' => $post['author']] : null,
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'LeapInvoice',
                        'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo.png')],
                    ],
                    'image' => asset('images/og-image.png'),
                    'url' => $blogPostUrl,
                    'inLanguage' => app()->getLocale(),
                ]),
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($structured, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .blog-body { color: #374151; line-height: 1.75; }
        .blog-body > * + * { margin-top: 1.25rem; }
        .blog-body h1 { font-size: 2rem; font-weight: 700; color: #111827; margin-top: 2.5rem; }
        .blog-body h2 { font-size: 1.5rem; font-weight: 700; color: #111827; margin-top: 2.5rem; }
        .blog-body h3 { font-size: 1.25rem; font-weight: 600; color: #111827; margin-top: 2rem; }
        .blog-body a { color: #0d9488; text-decoration: underline; text-underline-offset: 2px; }
        .blog-body a:hover { color: #0f766e; }
        .blog-body ul { list-style: disc; padding-left: 1.5rem; }
        .blog-body ol { list-style: decimal; padding-left: 1.5rem; }
        .blog-body li + li { margin-top: 0.5rem; }
        .blog-body blockquote { border-left: 4px solid #14b8a6; padding-left: 1rem; color: #4b5563; font-style: italic; }
        .blog-body code { background: #f3f4f6; padding: 0.15rem 0.4rem; border-radius: 0.35rem; font-size: 0.9em; }
        .blog-body pre { background: #0f172a; color: #f8fafc; padding: 1rem 1.25rem; border-radius: 0.75rem; overflow-x: auto; }
        .blog-body pre code { background: transparent; padding: 0; color: inherit; }
        .blog-body img { border-radius: 0.75rem; max-width: 100%; height: auto; }
        .blog-body hr { border: 0; border-top: 1px solid #e5e7eb; margin: 2rem 0; }
        .blog-body table { width: 100%; border-collapse: collapse; }
        .blog-body th, .blog-body td { border: 1px solid #e5e7eb; padding: 0.5rem 0.75rem; text-align: left; }
        .blog-body th { background: #f9fafb; }
    </style>
</head>

<body class="antialiased text-gray-900 bg-gradient-to-b from-white via-teal-50/40 to-white min-h-screen">

    <nav class="border-b border-gray-100 bg-white/80 backdrop-blur-lg sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}"
                class="text-2xl font-bold text-gray-900 hover:opacity-80 transition">
                Leap<span class="text-teal-600">Invoice</span>
            </a>
            <div class="flex items-center gap-6">
                <a href="{{ url('/blog') }}" class="text-sm font-semibold text-gray-600 hover:text-teal-600 transition">Blog</a>
                @auth
                    <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                        class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-sm font-medium shadow-sm transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                        class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-sm font-medium shadow-sm transition">
                        Get started
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-16">
        <a href="{{ url('/blog') }}" class="inline-flex items-center text-sm font-medium text-teal-600 hover:text-teal-700 transition">
            ← All posts
        </a>

        <article class="mt-8">
            <header class="mb-10 border-b border-gray-100 pb-8">
                @if ($post['date'])
                    <time datetime="{{ $post['date'] }}" class="text-xs uppercase tracking-wider text-teal-600 font-semibold">
                        {{ \Illuminate\Support\Carbon::parse($post['date'])->format('M j, Y') }}
                    </time>
                @endif
                <h1 class="mt-3 text-4xl sm:text-5xl font-bold tracking-tight text-gray-900">
                    {{ $post['title'] }}
                </h1>
                @if ($post['description'])
                    <p class="mt-4 text-lg text-gray-600 leading-relaxed">{{ $post['description'] }}</p>
                @endif
                @if ($post['author'])
                    <p class="mt-4 text-sm text-gray-500">By {{ $post['author'] }}</p>
                @endif
            </header>

            <div class="blog-body">
                {!! $post['html'] !!}
            </div>
        </article>
    </main>

    <footer class="max-w-5xl mx-auto px-6 py-10 text-center text-sm text-gray-500">
        © {{ date('Y') }} LeapInvoice
    </footer>
</body>

</html>
