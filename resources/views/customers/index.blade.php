<x-app-layout>
    <x-slot name="header">
        <div class="max-w-7xl mx-auto">
            <x-breadcrumbs :items="[
        ['label' => __('breadcrumbs.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
        ['label' => __('breadcrumbs.customers')],
    ]" />
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 mb-1">
                        {{ __('customers.title') }}
                    </h1>
                    <p class="text-slate-500">
                        {{ __('customers.subtitle') }}
                    </p>
                </div>

                <a href="{{ route('customers.create', ['locale' => app()->getLocale()]) }}" class="group inline-flex items-center gap-2
                      px-5 sm:px-6 py-2.5 sm:py-3
                      rounded-xl
                      bg-teal-500 text-white
                      hover:bg-teal-600
                      font-semibold text-sm sm:text-base
                      transition-all duration-300
                      shadow-md hover:shadow-lg
                      hover:scale-[1.03]">

                    <svg class="w-5 h-5 transition-transform duration-300
                           group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>

                    {{ __('customers.new_customer') }}
                </a>
            </div>

            <!-- Status Messages -->
            @if (session('status'))
                <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->has('crm'))
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first('crm') }}
                </div>
            @endif

            <!-- Empty State -->
            @if ($customers->isEmpty())
                <div class="bg-white rounded-xl shadow-sm p-16 text-center">
                    <p class="text-slate-500 text-sm">
                        {{ __('customers.no_customers') }}
                    </p>
                    <a href="{{ route('customers.create', ['locale' => app()->getLocale()]) }}" id="create-customer"
                        class="mt-4 inline-block text-sm font-semibold text-teal-600 hover:text-teal-800">
                        {{ __('customers.create_first_customer') }}
                    </a>
                </div>
            @else
                <!-- Table Card -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">
                                    {{ __('customers.company') }}
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">
                                    {{ __('customers.vat_number') }}
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">
                                    {{ __('customers.location') }}
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">
                                    {{ __('customers.currency') }}
                                </th>
                                <th class="px-6 py-4 text-right text-sm font-medium text-slate-500">
                                    {{ __('customers.actions') }}
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @foreach ($customers as $customer)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-medium text-slate-900">
                                        <a href="{{ route('customers.edit', ['locale' => app()->getLocale(), 'customer' => $customer->userid]) }}"
                                            class="text-teal-600 hover:text-teal-800">
                                            {{ $customer->company }}
                                        </a>
                                    </td>

                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $customer->vat ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $customer->city }}, {{ $customer->country_code }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center rounded-full bg-teal-100 px-3 py-1 text-xs font-semibold text-teal-700 font-bold">
                                            {{ $customer->currency_symbol }} {{ $customer->currency }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('customers.edit', ['locale' => app()->getLocale(), 'customer' => $customer->userid]) }}"
                                            class="text-sm font-semibold text-teal-600 hover:text-teal-800">
                                            {{ __('customers.edit') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $customers->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>