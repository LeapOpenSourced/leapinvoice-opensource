@php
    $targetUser = $client->user ?? $client;
@endphp

<div x-show="openManageModal" x-transition.opacity
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" style="display:none;">

    <!-- Modal Card -->
    <div @click.outside="openManageModal = false" x-transition
        class="w-full max-w-md rounded-3xl bg-white shadow-2xl overflow-hidden">


        <!-- Header -->
        <div class="bg-gradient-to-r from-teal-500 to-emerald-500 p-6 text-white">
            <div class="flex items-start gap-4 text-left">

                <!-- Avatar -->
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/20 backdrop-blur">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>

                <!-- Info -->
                <div class="flex flex-1 flex-col min-w-0 text-left">

                    <!-- Title Row -->
                    <div class="flex items-center gap-2 flex-wrap">

                        <h3 class="text-lg font-bold leading-none">
                            {{ __('clients.manage_client') }}
                        </h3>


                        @if($targetUser->is_pro)
                            <span
                                class="inline-flex items-center gap-1 rounded-full bg-white/20 px-2.5 py-1 text-[11px] font-semibold leading-none backdrop-blur">

                                <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>

                                {{ __('clients.pro') }}
                            </span>
                        @endif
                    </div>

                    <!-- Subtitle -->
                    <p class="mt-2 text-sm text-white/80 leading-relaxed">
                        {{ __('clients.choose_action') }}
                    </p>

                    <!-- Email -->
                    <div
                        class="mt-4 inline-flex w-fit max-w-full items-center gap-2 rounded-xl bg-white/10 px-3 py-2 backdrop-blur">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-4 shrink-0 text-white/80">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25H4.5a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5H4.5A2.25 2.25 0 0 0 2.25 6.75m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.909A2.25 2.25 0 0 1 2.25 6.993V6.75" />
                        </svg>

                        <p class="truncate text-sm font-medium text-white/90">
                            {{ $targetUser->email }}
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="p-6 space-y-3">

            <!-- Login As -->
            <form method="POST" action=" {{ auth()->user()->super_admin ? route('clients.admin.login', ['locale' => app()->getLocale(), 'targetUser' => $client]) :
    route('clients.login', ['locale' => app()->getLocale(), 'clientMember' => $client]) }}">
                @csrf

                <button type="submit"
                    class="w-full group flex items-center justify-between rounded-2xl
                                                                                                           border border-teal-100 bg-teal-50
                                                                                                           px-5 py-4 transition-all duration-200
                                                                                                           hover:bg-teal-500 hover:text-white">

                    <div class="flex items-center gap-3">

                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-100 group-hover:bg-white/20">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6A2.25 2.25 0 0 0 15.75 18.75V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                        </div>

                        <div class="text-left">
                            <p class="font-semibold">
                                {{ __('clients.login_as_client') }}
                            </p>

                            <p class="text-xs opacity-70">
                                {{ __('clients.login_as_client_desc') }}
                            </p>
                        </div>
                    </div>

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-4 opacity-60">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </form>

            @if(!auth()->user()->super_admin)
                <!-- Remove User -->
                <form method="POST"
                    action="{{ route('clients.destroy', ['locale' => app()->getLocale(), 'clientMember' => $client]) }}"
                    x-data="{ confirmDelete: false }">
                    @csrf
                    @method('DELETE')

                    <div class="rounded-2xl border border-red-100 bg-red-50 p-4">

                        <!-- Top -->
                        <div class="flex items-start gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-100">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="size-5 text-red-500">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>

                            </div>

                            <div class="flex-1">
                                <p class="font-semibold text-red-700 text-start">
                                    {{ __('clients.remove_access') }}
                                </p>

                                <p class="mt-1 text-xs text-red-600/80 text-start">
                                    {{ __('clients.remove_access_desc') }}
                                </p>
                            </div>
                        </div>

                        <!-- Confirmation -->
                        <label
                            class="mt-4 flex cursor-pointer items-center gap-3 rounded-xl border border-red-200 bg-white px-4 py-3 transition hover:bg-red-50">

                            <input type="checkbox" x-model="confirmDelete"
                                class="h-4 w-4 rounded border-red-300 text-red-600 focus:ring-red-500">

                            <span class="text-sm font-medium text-gray-700">
                                {{ __('clients.remove_access_desc_understand') }}
                            </span>
                        </label>

                        <!-- Submit -->
                        <button type="submit" :disabled="!confirmDelete"
                            :class="confirmDelete
                                                                                                                                        ? 'bg-red-500 hover:bg-red-600 text-white shadow-sm'
                                                                                                                                        : 'bg-gray-100 text-gray-400 cursor-not-allowed'"
                            class="mt-4 w-full rounded-xl px-4 py-3 text-sm font-semibold transition-all duration-200">

                            {{ __('clients.remove_access') }}
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <!-- Footer -->
        <div class="border-t border-gray-100 px-6 py-4 bg-gray-50">
            <button @click="openManageModal = false"
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5
                                                                                                       text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                {{ __('clients.close') }}
            </button>
        </div>

    </div>
</div>
