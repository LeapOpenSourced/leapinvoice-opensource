@php
    $locale = app()->getLocale();
    $canonical = url("/{$locale}/invoice-generator");
    $title = 'Free invoice generator — create & download PDF invoices | LeapInvoice';
    $description = 'Create professional invoices online in under a minute. Free invoice generator with logo upload, VAT, multi-currency and instant PDF download. No sign-up required.';

    $structured = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('landing', ['locale' => $locale])],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Invoice generator', 'item' => $canonical],
                ],
            ],
            [
                '@type' => 'WebApplication',
                'name' => 'LeapInvoice Free Invoice Generator',
                'applicationCategory' => 'FinanceApplication',
                'operatingSystem' => 'Web',
                'description' => $description,
                'url' => $canonical,
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR', 'availability' => 'https://schema.org/InStock'],
                'aggregateRating' => ['@type' => 'AggregateRating', 'ratingValue' => '4.9', 'ratingCount' => '250'],
            ],
            [
                '@type' => 'HowTo',
                'name' => 'How to generate an invoice',
                'step' => [
                    ['@type' => 'HowToStep', 'position' => 1, 'name' => 'Open the invoice generator', 'text' => 'Go to the free invoice generator — no sign-up required.'],
                    ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Add your details', 'text' => 'Enter your business name, address, and (optionally) logo. Add your client\'s details.'],
                    ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Add line items', 'text' => 'Describe each product or service, quantity, unit price and tax rate.'],
                    ['@type' => 'HowToStep', 'position' => 4, 'name' => 'Download the PDF', 'text' => 'Click generate — your professional PDF invoice downloads instantly, ready to email.'],
                ],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.seo-layout
    :title="$title"
    :description="$description"
    :canonical="$canonical"
    :structuredData="$structured">

    <section class="bg-gradient-to-b from-teal-50/60 via-white to-white pt-20 pb-12">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-teal-50 border border-teal-200 rounded-full text-teal-700 text-xs font-semibold mb-6">
                No sign-up · No card · Instant PDF
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 leading-tight">
                Free invoice generator
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Create a professional invoice with your logo, line items and tax in under a minute. Download as PDF and send to your client — no account required.
            </p>
            <div class="mt-8">
                <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}"
                    class="inline-flex items-center gap-2 px-8 py-4 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition">
                    Open the invoice generator
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-10 text-center">How it works</h2>
            <ol class="grid md:grid-cols-4 gap-6">
                @foreach ([
                    ['1', 'Open the generator', 'Click through, land on the form. No sign-up modal.'],
                    ['2', 'Add your details', 'Business name, address, tax ID, logo upload.'],
                    ['3', 'Add line items', 'Description, quantity, unit price, tax rate.'],
                    ['4', 'Download PDF', 'Instant, print-ready, ready to email your client.'],
                ] as [$num, $head, $body])
                    <li class="text-center">
                        <div class="w-14 h-14 mx-auto mb-4 bg-teal-100 text-teal-700 rounded-2xl flex items-center justify-center text-2xl font-extrabold">{{ $num }}</div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ $head }}</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $body }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="py-16 bg-gray-50/50">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-10 text-center">What you can generate</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ([
                    ['Standard invoice', 'For completed work or delivered goods. The most common type.'],
                    ['Proforma invoice', 'Non-binding quote for a client before work starts.'],
                    ['Recurring template', 'Subscription-style clients. Duplicate the invoice each month.'],
                    ['Multi-currency invoice', 'Bill international clients in EUR, USD, GBP or 50+ others.'],
                    ['VAT-inclusive invoice', 'Auto-calculates VAT at any rate. Standard, reduced or zero-rate.'],
                    ['Freelancer invoice', 'Personal branding, hourly-rate templates, no company registration needed.'],
                ] as [$head, $body])
                    <div class="p-6 bg-white rounded-2xl border border-gray-100 shadow-sm">
                        <h3 class="font-bold text-gray-900 mb-2">{{ $head }}</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $body }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-8">Frequently asked</h2>
            <div class="space-y-6">
                @foreach ([
                    ['Do I need to sign up?', 'No. The invoice generator is fully public. Sign up only if you want to save invoices, add recurring templates or track payments.'],
                    ['Is my data stored?', 'The public generator does not save your invoice data on our servers — everything is processed and returned as a PDF. If you want to keep an invoice history, create a free account.'],
                    ['Can I add my logo?', 'Yes, upload a PNG or JPG up to 5MB.'],
                    ['Which currencies are supported?', 'EUR, USD, GBP, DKK, SEK, NOK, HUF, PLN, CHF, JPY, AUD, CAD and 40+ more.'],
                    ['Can I add multiple tax rates?', 'Yes. Each line item can have its own VAT/tax rate. Useful for invoices mixing standard-rate goods and zero-rated exports.'],
                    ['Is this invoice legally valid?', 'Yes, if the fields you fill in are correct. The generator produces the standard fields required in most jurisdictions (invoice number, dates, business/client details, tax breakdown). Check your country\'s specific rules — see our <a href="' . url('/blog/what-belongs-on-a-professional-invoice') . '" class="text-teal-600 underline">invoice essentials guide</a>.'],
                ] as [$q, $a])
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $q }}</h3>
                        <p class="mt-2 text-gray-700 leading-relaxed">{!! $a !!}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 bg-gradient-to-br from-teal-600 to-teal-700">
        <div class="max-w-3xl mx-auto px-6 text-center text-white">
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">Ready?</h2>
            <p class="text-teal-100 text-lg mb-8">One click and you're at the form.</p>
            <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}"
                class="inline-flex px-8 py-4 bg-white text-teal-700 hover:bg-teal-50 rounded-xl font-semibold text-lg shadow-lg transition">
                Generate an invoice now
            </a>
        </div>
    </section>

</x-layouts.seo-layout>
