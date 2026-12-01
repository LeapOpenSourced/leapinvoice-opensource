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

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 rounded-md bg-red-50 p-4 text-red-700 border border-red-200">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('modes.store', ['locale' => app()->getLocale()]) }}"
                        class="space-y-6">
                        @csrf

                        {{-- Name --}}
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="name">
                                    {{ __('payment_modes_create.name') }}
                                    <span class="text-red-500">*</span>
                                </x-input-label>

                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                    :value="old('name')" required />

                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>
                        </div>

                        {{-- Description --}}
                        <div>
                            <x-input-label for="description">
                                {{ __('payment_modes_create.description_optional') }}
                            </x-input-label>

                            <textarea id="description" name="description" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>

                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        {{-- Default --}}
                        <div>
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="is_default" value="1"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                    {{ old('is_default') ? 'checked' : '' }}>
                                <span class="text-sm text-gray-700">
                                    {{ __('payment_modes_create.set_default') }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    {{ __('payment_modes_create.default_hint') }}
                                </span>
                            </label>

                            <x-input-error class="mt-2" :messages="$errors->get('is_default')" />
                        </div>

                        {{-- Submit --}}
                        <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('payment_modes_create.create') }}
                            </x-primary-button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
