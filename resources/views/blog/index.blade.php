<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.analytics')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0d9488">

    <title>Blog — LeapInvoice</title>
    <meta name="description" content="Guides, updates and stories from the LeapInvoice team.">
    <link rel="canonical" href="{{ url('/blog') }}" />

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased text-gray-900 bg-gradient-to-b from-white via-teal-50/40 to-white min-h-screen">

    <nav class="border-b border-gray-100 bg-white/80 backdrop-blur-lg sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}"
                class="text-2xl font-bold text-gray-900 hover:opacity-80 transition">
                Leap<span class="text-teal-600">Invoice</span>
            </a>
            <div class="flex items-center gap-6">
                <a href="{{ url('/blog') }}" class="text-sm font-semibold text-teal-600">Blog</a>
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

    <main class="max-w-5xl mx-auto px-6 py-16">
        <header class="mb-14 text-center">
            <h1 class="text-4xl sm:text-5xl font-bold tracking-tight text-gray-900">Blog</h1>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Guides, updates and stories from the LeapInvoice team.
            </p>
        </header>

        @if ($posts->isEmpty())
            <div class="text-center text-gray-500 py-20">
                <p>No posts yet. Add a markdown file to <code class="px-2 py-0.5 bg-gray-100 rounded">public/blog/</code> to get started.</p>
            </div>
        @else
            <ul class="grid gap-6 sm:grid-cols-2">
                @foreach ($posts as $post)
                    <li>
                        <a href="{{ route('blog.show', ['slug' => $post['slug']]) }}"
                            class="group block h-full p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                            @if ($post['date'])
                                <time datetime="{{ $post['date'] }}" class="text-xs uppercase tracking-wider text-teal-600 font-semibold">
                                    {{ \Illuminate\Support\Carbon::parse($post['date'])->format('M j, Y') }}
                                </time>
                            @endif
                            <h2 class="mt-2 text-xl font-semibold text-gray-900 group-hover:text-teal-700 transition">
                                {{ $post['title'] }}
                            </h2>
                            @if ($post['description'])
                                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                    {{ $post['description'] }}
                                </p>
                            @endif
                            <span class="inline-flex items-center mt-4 text-sm font-medium text-teal-600 group-hover:translate-x-0.5 transition">
                                Read post →
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </main>

    <footer class="max-w-5xl mx-auto px-6 py-10 text-center text-sm text-gray-500">
        © {{ date('Y') }} LeapInvoice
    </footer>
</body>

</html>
