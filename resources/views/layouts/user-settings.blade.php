<div>

    <!-- Desktop Settings -->
    <div class="fixed top-0 right-0 z-40 hidden p-5 sm:flex sm:items-center" id="user-settings-button">

        <x-dropdown align="right" width="72">

            <!-- Trigger -->
            <x-slot name="trigger">

                <button
                    class="group relative flex items-center gap-3 rounded-2xl border border-slate-200/70 bg-white/90 px-3 py-2 shadow-xl shadow-slate-200/40 backdrop-blur-xl transition-all duration-300 hover:-translate-y-0.5 hover:shadow-2xl hover:shadow-slate-300/40 focus:outline-none">

                    <!-- Avatar -->
                    <div
                        class="relative flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-slate-800 to-slate-700 text-white shadow-inner">

                        {{-- Notification --}}
                        @if (auth()->user()->access_invitations()->exists())
                            <span class="absolute right-0.5 top-0.5 flex h-3 w-3">

                                <span
                                    class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75">
                                </span>

                                <span class="relative inline-flex h-3 w-3 rounded-full bg-red-500 ring-2 ring-white">
                                </span>

                            </span>
                        @endif

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-5 opacity-90">
                            <path fill-rule="evenodd"
                                d="M11.078 2.25c-.917 0-1.699.663-1.85 1.567L9.05 4.889c-.02.12-.115.26-.297.348a7.493 7.493 0 0 0-.986.57c-.166.115-.334.126-.45.083L6.3 5.508a1.875 1.875 0 0 0-2.282.819l-.922 1.597a1.875 1.875 0 0 0 .432 2.385l.84.692c.095.078.17.229.154.43a7.598 7.598 0 0 0 0 1.139c.015.2-.059.352-.153.43l-.841.692a1.875 1.875 0 0 0-.432 2.385l.922 1.597a1.875 1.875 0 0 0 2.282.818l1.019-.382c.115-.043.283-.031.45.082.312.214.641.405.985.57.182.088.277.228.297.35l.178 1.071c.151.904.933 1.567 1.85 1.567h1.844c.916 0 1.699-.663 1.85-1.567l.178-1.072c.02-.12.114-.26.297-.349.344-.165.673-.356.985-.57.167-.114.335-.125.45-.082l1.02.382a1.875 1.875 0 0 0 2.28-.819l.923-1.597a1.875 1.875 0 0 0-.432-2.385l-.84-.692c-.095-.078-.17-.229-.154-.43a7.614 7.614 0 0 0 0-1.139c-.016-.2.059-.352.153-.43l.84-.692c.708-.582.891-1.59.433-2.385l-.922-1.597a1.875 1.875 0 0 0-2.282-.818l-1.02.382c-.114.043-.282.031-.449-.083a7.49 7.49 0 0 0-.985-.57c-.183-.087-.277-.227-.297-.348l-.179-1.072a1.875 1.875 0 0 0-1.85-1.567h-1.843ZM12 15.75a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z"
                                clip-rule="evenodd" />
                        </svg>

                    </div>

                    <!-- User -->
                    <div class="hidden text-left lg:block">

                        <p class="max-w-[140px] truncate text-sm font-semibold text-slate-800">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="truncate text-xs text-slate-500">
                            {{ auth()->user()->email }}
                        </p>

                    </div>

                    <!-- Arrow -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-4 text-slate-400 transition group-hover:text-slate-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>

                </button>

            </x-slot>

            <!-- Dropdown -->
            <x-slot name="content">

                <div
                    class="overflow-hidden rounded-3xl border border-slate-200/70 bg-white/95 shadow-2xl shadow-slate-200/50 backdrop-blur-xl">

                    <!-- Top User Card -->
                    <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-5 py-4">

                        <div class="flex items-center gap-3">

                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-500 text-white shadow-lg shadow-teal-500/30">

                                <span class="text-sm font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>

                            </div>

                            <div class="min-w-0">

                                <p class="truncate font-semibold text-slate-900">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="truncate text-sm text-slate-500">
                                    {{ auth()->user()->email }}
                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- Links -->
                    <div class="p-2">

                        <x-dropdown-link
                            class="group flex items-center rounded-2xl px-4 py-3 text-slate-700 transition hover:bg-slate-100 hover:text-slate-900"
                            :href="route('profile.edit', ['locale' => app()->getLocale()])">

                            {{ __('nav.profile') }}

                        </x-dropdown-link>

                        @if (!auth()->user()->is_partner)
                            <x-dropdown-link
                                class="group flex items-center justify-between rounded-2xl px-4 py-3 text-slate-700 transition hover:bg-slate-100 hover:text-slate-900"
                                :href="route('invitations.index', ['locale' => app()->getLocale()])">

                                <span>{{ __('invitations.title') }}</span>

                                @if (auth()->user()->access_invitations()->exists())
                                    <span class="flex h-2.5 w-2.5 rounded-full bg-red-500">
                                    </span>
                                @endif

                            </x-dropdown-link>

                            <x-dropdown-link
                                class="relative group flex items-center justify-between rounded-2xl px-4 py-3 text-slate-700 transition hover:bg-slate-100 hover:text-slate-900"
                                :href="route('invitations.partner.index', ['locale' => app()->getLocale()])">

                                <span>{{ __('invitations.partner_invitations') }}</span>

                                @if (auth()->user()->partner_invitations()->exists())
                                    <span class="absolute right-2 top-2 flex h-3 w-3">

                                        <span
                                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75">
                                        </span>

                                        <span class="relative inline-flex h-3 w-3 rounded-full bg-red-500">
                                        </span>

                                    </span>
                                @endif
                                <x-dropdown-link
                                    class="rounded-2xl px-4 py-3 text-slate-700 transition hover:bg-slate-100 hover:text-slate-900"
                                    :href="route('modes.index', ['locale' => app()->getLocale()])">

                                    {{ __('nav.payment_modes') }}

                                </x-dropdown-link>

                                <x-dropdown-link
                                    class="rounded-2xl px-4 py-3 text-slate-700 transition hover:bg-slate-100 hover:text-slate-900"
                                    :href="route('expense.categories.index', ['locale' => app()->getLocale()])">

                                    {{ __('nav.expense_categories') }}

                                </x-dropdown-link>

                                <x-dropdown-link
                                    class="rounded-2xl px-4 py-3 text-slate-700 transition hover:bg-slate-100 hover:text-slate-900"
                                    :href="route('tax.index', ['locale' => app()->getLocale()])">

                                    {{ __('nav.tax') }}

                                </x-dropdown-link>
                            </x-dropdown-link>
                        @endif
                    </div>

                    <!-- Bottom Actions -->
                    <div class="border-t border-slate-100 p-2">

                        @if (session()->has('impersonator_id'))
                            <!-- Return Instead of Logout -->
                            <form method="POST"
                                action="{{ route('clients.leave', ['locale' => app()->getLocale()]) }}  ">
                                @csrf

                                <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-teal-500 to-emerald-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-500/20 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl">

                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6A2.25 2.25 0 0 0 15.75 18.75V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>

                                    {{ __('impersonate.return_admin') }}

                                </button>
                            </form>
                        @else
                            <!-- Normal Logout -->
                            <form method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}">

                                @csrf

                                <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl px-4 py-3 text-sm font-semibold text-red-500 transition-all duration-200 hover:bg-red-50 hover:text-red-600">

                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6A2.25 2.25 0 0 0 15.75 18.75V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>

                                    {{ __('nav.logout') }}

                                </button>

                            </form>
                        @endif

                    </div>

                </div>

            </x-slot>

        </x-dropdown>

    </div>

</div>
