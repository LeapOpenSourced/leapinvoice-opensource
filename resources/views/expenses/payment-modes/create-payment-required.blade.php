<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        [
            'label' => __('payment_modes_create.breadcrumb_dashboard'),
            'url' => route('dashboard', ['locale' => app()->getLocale()]),
        ],
        [
            'label' => __('payment_modes_create.breadcrumb_index'),
            'url' => route('modes.index', ['locale' => app()->getLocale()]),
        ],
        [
            'label' => __('payment_modes_create.breadcrumb_new'),
        ],
    ]" />
        </div>
    </x-slot>

    {{-- BACKDROP STYLE FEEL (OPTIONAL) --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-md p-3">

        <div class="w-full max-w-xl max-h-[88vh] overflow-y-auto rounded-2xl bg-white shadow-2xl ring-1 ring-black/5">

            <div class="rounded-2xl bg-white shadow-xl ring-1 ring-black/5 overflow-hidden">

                {{-- TOP BAR --}}
                <div class="h-1 bg-gradient-to-r from-indigo-500 via-blue-500 to-purple-500"></div>

                <div class="p-6 sm:p-7">

                    {{-- STATUS --}}
                    @if (session('status'))
                        <div class="mb-3 rounded-lg bg-green-50 border border-green-200 px-3 py-2 text-xs text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- ERROR --}}
                    @if (session('error'))
                        <div class="mb-3 rounded-lg bg-red-50 border border-red-200 px-3 py-2 text-xs text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- TITLE --}}
                    <h2 class="text-lg font-semibold text-gray-900">
                        {{ __('payment_modes_create.breadcrumb_index') }}
                    </h2>

                    {{-- ONBOARDING --}}
                    <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2">
                        <p class="text-sm font-semibold text-amber-800">
                            {{ __('onboard.onboard_required') }}

                        </p>
                        <p class="text-xs text-amber-700 mt-1 leading-snug">
                                    {{ __('onboard.payment_modes_required') }}
                        </p>
                    </div>

                    {{-- FORM --}}
                    <form method="POST"
                        action="{{ route('modes.store', ['locale' => app()->getLocale()]) }}"
                        class="mt-4 space-y-4">
        @if ($from)
            <input type="hidden" name="from" value="{{ $from }}" />

        @endif
                        @csrf

                        {{-- NAME --}}
                        <div>
                            <x-input-label for="name">
                                {{ __('payment_modes_create.name') }}
                                <span class="text-red-500">*</span>
                            </x-input-label>

                            <x-text-input id="name" name="name"
                                class="mt-1 block w-full"
                                :value="old('name')" required />
                        </div>

                        {{-- DESCRIPTION --}}
                        <div>
                            <x-input-label for="description">
                                {{ __('payment_modes_create.description_optional') }}
                            </x-input-label>

                            <textarea id="description" name="description" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                {{ old('description') }}
                            </textarea>
                        </div>


                        {{-- ACTION --}}
                        <div class="flex justify-end pt-2">
                            <x-primary-button class="px-4 py-2 text-sm">
                                {{ __('payment_modes_create.create') }}
                            </x-primary-button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>
