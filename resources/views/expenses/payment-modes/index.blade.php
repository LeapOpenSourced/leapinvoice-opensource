<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        ['label' => __('breadcrumbs.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
        ['label' => __('breadcrumbs.payment_modes')],
    ]" />
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <a href="{{ route('modes.create', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center gap-2 rounded-lg bg-gray-800 px-5 py-2.5
                       text-sm font-semibold text-white shadow-sm hover:bg-gray-900 transition mb-5">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 4v16m8-8H4" />
                </svg>
                {{ __('payment_modes.new_mode') }}
            </a>

            <div class="overflow-hidden rounded-xl bg-white shadow-lg">
                <div class="p-6 space-y-6">

                    @if (session('status'))
                        <div class="rounded-md bg-green-50 p-3 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="rounded-md bg-red-50 p-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                        {{ __('payment_modes.table.name') }}
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                        {{ __('payment_modes.table.description') }}
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                        {{ __('payment_modes.table.default') }}
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">
                                        {{ __('payment_modes.table.actions') }}
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach ($payment_modes as $mode)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 text-sm font-medium">
                                            <a href="{{ route('modes.edit', ['locale' => app()->getLocale(), 'mode' => $mode->id]) }}"
                                                class="text-blue-600 hover:text-blue-900 font-semibold text-xs">
                                                {{ $mode->name ?? '-' }}
                                            </a>
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $mode->description ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3 text-sm">
                                            <span
                                                class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                                                            {{ $mode->selected_by_default ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                                {{ $mode->selected_by_default ? __('payment_modes.yes') : __('payment_modes.no') }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-sm text-right" x-data="{ open: false }">
                                            <button @click="open = true"
                                                class="text-red-600 hover:text-red-800 font-semibold text-xs">
                                                {{ __('payment_modes.remove') }}
                                            </button>

                                            <div x-show="open" x-cloak
                                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                                                <div @click.away="open = false"
                                                    class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6">
                                                    <h2 class="text-lg font-semibold">
                                                        {{ __('payment_modes.remove_modal_title') }}
                                                    </h2>

                                                    <p class="mt-2 text-sm text-gray-600">
                                                        {{ __('payment_modes.remove_modal_body', ['name' => $mode->name]) }}
                                                    </p>

                                                    <div class="mt-6 flex justify-end gap-3">
                                                        <button @click="open = false"
                                                            class="px-4 py-2 text-sm rounded-md border">
                                                            {{ __('payment_modes.cancel') }}
                                                        </button>

                                                        <form method="POST"
                                                            action="{{ route('modes.destroy', ['locale' => app()->getLocale(), 'mode' => $mode->id]) }}">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                class="px-4 py-2 text-sm rounded-md bg-red-600 text-white hover:bg-red-700">
                                                                {{ __('payment_modes.remove') }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $payment_modes->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>