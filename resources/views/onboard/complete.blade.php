<x-app-layout>
<script>
  if (window.fbq) fbq('track', 'CompleteRegistration');
</script>
    <x-slot name="header"></x-slot>

    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-md p-3">

        {{-- ambient glow --}}
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-32 -left-32 h-96 w-96 rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="absolute -bottom-32 -right-32 h-96 w-96 rounded-full bg-teal-500/20 blur-3xl"></div>
        </div>

        {{-- CARD --}}
        <div class="relative w-full max-w-xl rounded-3xl
                    bg-white/90 backdrop-blur-xl
                    border border-white/20
                    shadow-2xl shadow-black/20
                    overflow-hidden">

            {{-- top accent --}}
            <div class="h-1 bg-gradient-to-r from-emerald-400 via-green-500 to-teal-500"></div>

            <div class="p-10 text-center">

                {{-- ICON (GLOW VERSION) --}}
                <div class="mx-auto mb-6">

                    <div class="relative h-20 w-20 mx-auto">

                        {{-- outer glow --}}
                        <div class="absolute inset-0 rounded-full bg-emerald-500/30 blur-xl"></div>

                        {{-- mid glow ring --}}
                        <div class="absolute inset-0 rounded-full bg-emerald-400/20 blur-md"></div>

                        {{-- main circle --}}
                        <div class="relative h-20 w-20 rounded-full
                    bg-emerald-500/10
                    backdrop-blur-md
                    flex items-center justify-center
                    ring-1 ring-emerald-300/40
                    shadow-lg shadow-emerald-500/20">

                            {{-- inner highlight --}}
                            <div class="absolute inset-2 rounded-full bg-white/10"></div>

                            <svg class="h-10 w-10 text-emerald-600 relative z-10 drop-shadow-sm" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7" />
                            </svg>

                        </div>

                    </div>
                </div>
                {{-- TITLE --}}
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                    {{__('onboard.onboard_complete')}}
                </h1>

                {{-- DESCRIPTION --}}
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    {{__('onboard.onboarding_complete_desc')}}
                </p>

                {{-- STATUS CHIPS --}}
                <div class="mt-8 flex flex-wrap justify-center gap-2">

                    <span class="px-3 py-1 text-xs rounded-full
                                 bg-emerald-50 text-emerald-700 border border-emerald-100">
                        {{__('onboard.customer_active')}}
                    </span>

                    <span class="px-3 py-1 text-xs rounded-full
                                 bg-sky-50 text-sky-700 border border-sky-100">
                        {{__('onboard.billing_enabled')}}
                    </span>

                    <span class="px-3 py-1 text-xs rounded-full
                                 bg-purple-50 text-purple-700 border border-purple-100">
                        {{__('onboard.system_ready')}}
                    </span>

                </div>

                {{-- CTA --}}
                <div class="mt-10">

                    <a href="{{ route('onboard.done', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl
                              bg-emerald-600 text-white text-sm font-semibold
                              shadow-lg shadow-emerald-600/20
                              hover:bg-emerald-500 hover:shadow-emerald-500/30
                              active:scale-[0.98] transition-all duration-200">

                        {{__('onboard.go_to_dashboard')}}

                        <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>

                {{-- FOOTNOTE --}}
                <p class="mt-6 text-xs text-slate-400">
                    {{__('onboard.update_anytime')}}
                </p>

            </div>
        </div>

    </div>

</x-app-layout>
