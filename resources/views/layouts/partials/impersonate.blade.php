@if(session()->has('impersonator_id'))

    <div x-data="{ minimized: true }" class="fixed bottom-4 left-4 z-[9999]">

        <!-- EXPANDED CARD -->
        <div x-show="!minimized" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-3 scale-95"
            class="w-[380px] overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-teal-500/95 via-teal-500/95 to-emerald-500/95 text-white shadow-[0_20px_60px_-15px_rgba(20,184,166,0.65)] backdrop-blur-2xl">

            <!-- Glow -->
            <div
                class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.22),transparent_35%)]">
            </div>

            <!-- CONTENT -->
            <div class="relative p-5">

                <!-- TOP -->
                <div class="flex items-start justify-between gap-4">

                    <div class="flex items-start gap-4 min-w-0">

                        <!-- Status -->
                        <div
                            class="relative mt-1 flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/10 backdrop-blur">

                            <div class="h-3 w-3 rounded-full bg-white"></div>

                            <div class="absolute h-3 w-3 animate-ping rounded-full bg-white opacity-70">
                            </div>

                        </div>

                        <!-- TEXT -->
                        <div class="min-w-0">

                            <div class="flex items-center gap-2 flex-wrap">

                                <h3 class="text-base font-bold tracking-wide">
                                    {{__('impersonate.title')}}
                                </h3>

                                <span
                                    class="rounded-full border border-white/10 bg-white/15 px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.2em] text-white/90 backdrop-blur">
                                    {{ __('impersonate.sub') }}
                                </span>

                            </div>

                            <p class="mt-2 text-sm text-white/80">
                                {{ __('impersonate.signed_as') }}
                            </p>

                            <p class="truncate text-sm font-semibold text-white">
                                {{ auth()->user()->email }}
                            </p>

                        </div>

                    </div>

                    <!-- MINIMIZE -->
                    <button @click="minimized = true"
                        class="rounded-xl p-2 text-white/70 transition-all duration-200 hover:bg-white/10 hover:text-white">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" />
                        </svg>

                    </button>

                </div>

                <!-- ACTION -->
                <div class="mt-5">

                    <form method="POST" action="{{ route('clients.leave', ['locale' => app()->getLocale()]) }}">

                        @csrf

                        <button type="submit"
                            class="group inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-white px-4 py-3 text-sm font-semibold text-teal-600 shadow-lg shadow-black/10 transition-all duration-300 hover:-translate-y-0.5 hover:bg-teal-50 active:scale-[0.99]">

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor"
                                class="size-4 transition-transform duration-300 group-hover:-translate-x-0.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6A2.25 2.25 0 0 0 15.75 18.75V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>

                            {{ __('impersonate.return_admin') }}

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- MINIMIZED PILL -->
        <button x-show="minimized" x-cloak @click="minimized = false" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-3 scale-90"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90"
            class="group flex items-center gap-3 rounded-2xl border border-white/10 bg-gradient-to-r from-teal-500/95 to-emerald-500/95 px-4 py-3 text-white shadow-[0_20px_60px_-15px_rgba(20,184,166,0.65)] backdrop-blur-2xl transition-all duration-300 hover:-translate-y-0.5 hover:shadow-[0_25px_70px_-15px_rgba(20,184,166,0.8)] active:scale-[0.98]">

            <!-- Indicator -->
            <div class="relative flex items-center justify-center">

                <div class="h-3 w-3 rounded-full bg-white"></div>

                <div class="absolute h-3 w-3 animate-ping rounded-full bg-white opacity-70">
                </div>

            </div>

            <!-- Text -->
            <div class="flex flex-col items-start leading-none">

                <span class="text-[10px] uppercase tracking-[0.2em] text-white/70">
                    {{ __('impersonate.sub') }}
                </span>

                <span class="text-sm font-semibold whitespace-nowrap">
                    {{ __('impersonate.title') }}
                </span>

            </div>

        </button>

    </div>

@endif
