<x-app-layout>
    <x-slot name="header">
        <div class="max-w-7xl mx-auto">
            <x-breadcrumbs :items="[
        ['label' => __('breadcrumbs.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
        ['label' => __('breadcrumbs.clients')],
    ]" />
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 mb-1">
                        {{ __('clients.title') }}
                    </h1>
                    <p class="text-slate-500">
                        {{ __('clients.subtitle') }}
                    </p>
                </div>

                <div class="flex flex-row items-center gap-2">


                    <div>
                        <!-- Trigger -->
                        <a href="{{ route('clients.create', ['locale' => app()->getLocale()]) }}"
                            class="group inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500  px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200  hover:shadow-lg hover:scale-[1.02]  hover:from-teal-600 hover:to-emerald-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>

                            {{ __('clients.create') }}
                        </a>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Empty State -->
            @if ($clients->isEmpty())
                <div class="bg-white rounded-xl shadow-sm p-16 text-center">
                    <p class="text-slate-500 text-sm">
                        {{ __('clients.no_clients') }}
                    </p>
                    <a href="{{ route('clients.create', ['locale' => app()->getLocale()]) }}" id="create-customer"
                        class="mt-4 inline-block text-sm font-semibold text-teal-600 hover:text-teal-800">
                        {{ __('clients.create_your_first_client') }}
                    </a>
                </div>
            @else
                <!-- Table Card -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">
                                    {{ __('clients.client_name') }}
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">
                                    {{ __('clients.client_business') }}
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">
                                    {{ __('clients.client_email') }}
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">
                                    {{ __('clients.client_subscription') }}
                                </th>
                                <th class="px-6 py-4 text-right text-sm font-medium text-slate-500">
                                    {{ __('clients.actions') }}
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @foreach ($clients as $client)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-medium text-slate-900">
                                        <a href="" class="text-teal-600 hover:text-teal-800">
                                            {{ $client->name   }}
                                        </a>
                                    </td>

                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $client->business_name ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $client->email ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($client->is_pro)
                                            <div
                                                class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5">
                                                <div class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></div>

                                                <span class="text-sm font-semibold text-emerald-700">
                                                    {{ __('clients.subscribed') }}
                                                </span>
                                            </div>
                                        @else
                                            <div
                                                class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1.5">
                                                <div class="h-2 w-2 rounded-full bg-gray-400"></div>

                                                <span class="text-sm font-medium text-gray-600">
                                                    {{ __('clients.free_plan') }}
                                                </span>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right" x-data="{ openManageModal: false }">

                                        <!-- Manage Button -->
                                        <button @click="openManageModal = true"
                                            class="group inline-flex items-center gap-2 rounded-xl
                                                                                                                                                                                                                                                                                                           bg-gradient-to-r from-teal-500 to-emerald-500
                                                                                                                                                                                                                                                                                                           px-4 py-2 text-sm font-semibold text-white
                                                                                                                                                                                                                                                                                                           shadow-sm transition-all duration-200
                                                                                                                                                                                                                                                                                                           hover:shadow-lg hover:scale-[1.02]
                                                                                                                                                                                                                                                                                                           hover:from-teal-600 hover:to-emerald-600">

                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="size-4">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                            </svg>

                                            <span>{{ __('clients.manage') }}</span>
                                        </button>

                                        <!-- Modal -->
                                        @include('clients.partials.manage-modals')
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $clients->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
