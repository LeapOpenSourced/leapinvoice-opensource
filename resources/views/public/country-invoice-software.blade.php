<x-layouts.seo-layout
    :title="$title"
    :description="$description"
    :canonical="$canonical"
    :structuredData="$structuredData"
    :robots="$robots">

    <section class="bg-gradient-to-b from-teal-50/60 via-white to-white pt-20 pb-16">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-teal-50 border border-teal-200 rounded-full text-teal-700 text-xs font-semibold mb-6">
                {{ $isIndexable ? 'Country-specific guide' : 'General guide · local requirements unverified' }} · {{ $country }}
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 leading-tight">
                {{ $type === 'free' ? 'Top free invoicing software' : 'Best invoicing software' }}
                <span class="text-teal-600">in {{ $country }}</span>
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                {{ $type === 'free'
                    ? "Compare free invoicing options for freelancers and small businesses in {$country}, including what to check before choosing a plan."
                    : "A straightforward guide to choosing invoicing software for your business in {$country} — with practical features to compare and local requirements to verify." }}
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('register', ['locale' => 'en']) }}"
                    class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition">
                    Try LeapInvoice free
                </a>
                <a href="{{ route('public.invoices.create', ['locale' => 'en']) }}"
                    class="px-6 py-3 bg-white hover:bg-gray-50 text-gray-700 rounded-xl font-semibold border border-gray-200 shadow-sm transition">
                    Create an invoice without an account
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-6">
                What to compare in {{ $type === 'free' ? 'free ' : '' }}invoice software in {{ $country }}
            </h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="p-6 bg-gray-50 rounded-2xl border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-2">The essentials</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Check whether the plan covers the number of invoices and clients you need, downloadable PDFs, your preferred currencies, recurring invoices, and the ability to export your records. For a free plan, check for usage caps, trial expiry, watermarks, and paid-only features before you commit.
                    </p>
                </div>
                <div class="p-6 bg-gray-50 rounded-2xl border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-2">Local rules matter</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Invoice software should match your business’s tax and record-keeping obligations in {{ $country }}. Requirements can depend on business type, turnover, customer location, and registration status; a generic VAT field is not the same as tax-authority e-reporting.
                    </p>
                </div>
            </div>

            <div class="mt-8 p-6 border border-amber-200 bg-amber-50 rounded-2xl">
                <h3 class="font-bold text-gray-900 mb-2">Check tax-authority compatibility</h3>
                <p class="text-gray-700 leading-relaxed">{{ $localCompliance }}</p>
                @if ($country === 'Hungary')
                    <a href="https://onlineszamla.nav.gov.hu/" rel="noopener noreferrer" class="inline-block mt-3 text-sm font-medium text-teal-800 underline">
                        Visit NAV Online Számla
                    </a>
                @endif
            </div>
        </div>
    </section>

    @if ($country === 'Hungary')
        <section class="py-16 bg-white">
            <div class="max-w-4xl mx-auto px-6">
                <h2 class="text-3xl font-extrabold text-gray-900 mb-6">LeapInvoice for businesses in Hungary</h2>
                <div class="grid md:grid-cols-3 gap-5">
                    <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-2">NAV reporting</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            The NAV Online Számla integration is available on Pro, not on the free plan. Connect and configure your NAV account before relying on reporting from the app.
                        </p>
                    </div>
                    <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-2">Free plan</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Create invoices, manage clients, export PDFs, and use supported currencies without a paid subscription. The free plan does not include NAV submission.
                        </p>
                    </div>
                    <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-2">Who it may suit</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            Freelancers and small businesses looking for invoicing and client management, with the option to add NAV reporting through Pro.
                        </p>
                    </div>
                </div>
                <p class="mt-6 text-sm text-gray-500 leading-relaxed">
                    This is product information, not tax advice. Confirm applicable rules and successful NAV account setup directly with NAV or your accountant.
                </p>
            </div>
        </section>
    @endif

    <section class="py-16 bg-gray-50/50">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-6">Where LeapInvoice fits</h2>
            <p class="text-gray-700 leading-relaxed">
                LeapInvoice provides web-based invoicing with PDF export, multi-currency support, and a free plan. The free plan is intended for businesses that want to create and manage invoices without starting with a paid subscription. Features and integrations can vary by plan, so review the current
                <a href="{{ url('/en/pricing') }}" class="text-teal-700 underline">pricing details</a>
                before choosing.
            </p>
            <p class="mt-4 text-gray-700 leading-relaxed">
                If you need to get a single invoice out quickly, use the
                <a href="{{ route('public.invoices.create', ['locale' => 'en']) }}" class="text-teal-700 underline">free invoice generator</a>.
                To compare the broader market, see our
                <a href="{{ url('/en/' . ($type === 'free' ? 'free-invoice-software' : 'best-invoice-software')) }}" class="text-teal-700 underline">
                    {{ $type === 'free' ? 'free invoice software guide' : 'invoice software comparison' }}
                </a>.
            </p>
            @if (! $isIndexable)
                <p class="mt-4 text-sm text-gray-500 leading-relaxed">
                    This country page is a general guide and is not currently included in our indexable country resources. We’ll add local recommendations when they have been verified.
                </p>
            @endif
        </div>
    </section>
</x-layouts.seo-layout>
