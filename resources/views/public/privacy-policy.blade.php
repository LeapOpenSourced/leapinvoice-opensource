@php
    $locale = app()->getLocale();

    $canonical = url("/{$locale}/privacy-policy");

    $title = $content['title'] . ' | ' . config('branding.name');

    $description = $content['description']
        ?? 'Learn how ' . config('branding.name') . ' collects, uses, stores, and protects your personal information.';

    $structured = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'PrivacyPolicy',
        'name' => $content['title'],
        'description' => $description,
        'url' => $canonical,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.seo-layout
    :title="$title"
    :description="$description"
    :canonical="$canonical"
    :structuredData="$structured">

    <!-- Hero -->
    <section class="bg-gradient-to-b from-teal-50/70 via-white to-white border-b border-gray-100">
        <div class="max-w-4xl mx-auto px-6 py-20 lg:py-24 text-center">

            @if ($content['date'])
                <div class="inline-flex items-center rounded-full bg-teal-100 px-4 py-1.5 text-sm font-medium text-teal-700">
                    Last updated {{ \Carbon\Carbon::parse($content['date'])->format('F j, Y') }}
                </div>
            @endif

            <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
                {{ $content['title'] }}
            </h1>

            @if ($content['description'])
                <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-gray-600">
                    {{ $content['description'] }}
                </p>
            @endif

        </div>
    </section>

    <!-- Content -->
    <section class="py-16 lg:py-20">
        <div class="mx-auto max-w-4xl px-6">

            <div class="rounded-3xl border border-gray-200 bg-white p-8 shadow-sm lg:p-12">

                <article
                    class="
                        prose
                        prose-lg
                        prose-gray
                        max-w-none

                        prose-headings:scroll-mt-24
                        prose-headings:font-bold
                        prose-headings:text-gray-900

                        prose-h2:mt-14
                        prose-h2:mb-5
                        prose-h2:border-b
                        prose-h2:border-gray-200
                        prose-h2:pb-3

                        prose-h3:mt-10
                        prose-h3:mb-3

                        prose-p:leading-8
                        prose-p:text-gray-700

                        prose-ul:my-6
                        prose-ol:my-6
                        prose-li:my-2

                        prose-strong:text-gray-900

                        prose-a:text-teal-600
                        prose-a:font-medium
                        prose-a:no-underline
                        hover:prose-a:underline

                        prose-blockquote:border-teal-500
                        prose-blockquote:text-gray-600

                        prose-table:my-8
                        prose-th:text-gray-900
                    ">
                    {!! $content['html'] !!}
                </article>

            </div>

        </div>
    </section>

</x-layouts.seo-layout>