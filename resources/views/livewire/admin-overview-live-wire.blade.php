<div class="flex min-h-screen bg-gray-50">
    <!-- Main Content -->
    <main class="flex-1 p-6 sm:p-8">
        <div class="max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">
                        Super Admin Overview
                    </h1>

                    <p class="text-slate-500 mt-1">
                        Platform-wide monitoring, analytics, subscriptions, migrations, and financial integrations.
                    </p>
                </div>

            </div>

            {{-- Platform Health Banner --}}
            <div class="mb-8 rounded-2xl bg-gradient-to-r from-teal-600 to-emerald-600 text-white p-6 shadow-lg">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                    <div>
                        <p class="text-sm uppercase tracking-wide text-white/70 mb-2">
                            Platform Status
                        </p>

                        <h2 class="text-2xl font-bold mb-2">
                            All Systems Operational
                        </h2>

                        <p class="text-white/80 max-w-2xl">
                            Monitoring subscriptions, invoices, migration jobs, currency sync, bank statement parsing,
                            and partner onboarding across all tenants.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 min-w-[280px]">
                        <div class="bg-white/10 rounded-xl p-4 backdrop-blur">
                            <p class="text-sm text-white/70">Memory Usage</p>
                            <p class="text-2xl font-bold">{{ $stats['memory_usage'] ?? '-' }}%</p>
                        </div>

                        <div class="bg-white/10 rounded-xl p-4 backdrop-blur">
                            <p class="text-sm text-white/70">CPU Usage</p>
                            <p class="text-2xl font-bold">{{ $stats['cpu_usage'] ?? '-' }}%</p>
                        </div>

                        <div class="bg-white/10 rounded-xl p-4 backdrop-blur">
                            <p class="text-sm text-white/70">Disk Usage</p>
                            <p class="text-2xl font-bold">{{ $stats['disk_usage'] ?? '-' }}%</p>
                        </div>

                        <div class="bg-white/10 rounded-xl p-4 backdrop-blur">
                            <p class="text-sm text-white/70">Server OS</p>
                            <p class="text-2xl font-bold">{{ $stats['os'] ?? '-' }}</p>
                        </div>




                    </div>
                </div>
            </div>

            {{-- Main Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

                {{-- Total Users --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <p class="text-sm text-slate-500">Registered Users</p>
                            <h3 class="text-3xl font-bold text-slate-900 mt-2">
                                {{ $normal_count }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5V4H2v16h5m10 0v-4a4 4 0 10-8 0v4m8 0H9"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-emerald-600 font-medium">
                            {{  $normal_count > 0
    ? round(($users_this_month / $normal_count) * 100, 2)
    : 0 }}% this month
                        </span>

                        <span class="text-slate-400">
                            {{$users_this_month}} This Month
                        </span>
                    </div>
                </div>

                {{-- Subscribers --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <p class="text-sm text-slate-500">Subscribed Accounts</p>
                            <h3 class="text-3xl font-bold text-slate-900 mt-2">
                                {{ $subscribed_count }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 1.567-3 3.5S10.343 15 12 15s3-1.567 3-3.5S13.657 8 12 8z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.4 15a1.65 1.65 0 01.33 1.82l-.06.12a2 2 0 01-1.8 1.06H6.13a2 2 0 01-1.8-1.06l-.06-.12A1.65 1.65 0 014.6 15">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-emerald-600 font-medium">
                            {{  $subscribed_count > 0
    ? round(($subscribed_this_month / $subscribed_count) * 100, 2)
    : 0 }}% conversion
                        </span>

                        <span class="text-slate-400">
                            {{ $subscribed_this_month }} This Month
                        </span>
                    </div>
                </div>

                {{-- Partner Accounts --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <p class="text-sm text-slate-500">Partner Accounts</p>
                            <h3 class="text-3xl font-bold text-slate-900 mt-2">
                                {{ $partner_count }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-violet-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5V4H2v16h5m10 0v-4a4 4 0 10-8 0v4m8 0H9"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-emerald-600 font-medium">
                            {{  $partner_count > 0
    ? round(($partner_this_month / $partner_count) * 100, 2)
    : 0 }}% this month
                        </span>

                        <span class="text-slate-400">
                            {{ $partner_this_month }} This Month
                        </span>
                    </div>
                </div>

                {{-- Parsed Statements --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <p class="text-sm text-slate-500">Parsed Statements</p>
                            <h3 class="text-3xl font-bold text-slate-900 mt-2">
                                {{ $statement_count }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-emerald-600 font-medium">
                            {{  $statement_count > 0
    ? round(($statement_this_month / $statement_count) * 100, 2)
    : 0 }}% parsed
                        </span>

                        <span class="text-slate-400">
                            OCR & AI parsing
                        </span>
                    </div>
                </div>

                {{-- Online Users --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-start justify-between mb-4">

                        <div>
                            <p class="text-sm text-slate-500">Online Users</p>

                            <h3 class="text-3xl font-bold text-slate-900 mt-2 flex items-center gap-2">

                                {{-- green pulse dot --}}
                                <span class="relative flex h-3 w-3">
                                    <span
                                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                                </span>

                                {{ $online_users }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5V4H2v16h5m10 0v-4a4 4 0 10-8 0v4m8 0H9"></path>
                            </svg>
                        </div>

                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-emerald-600 font-medium">
                            Live now
                        </span>

                        <span class="text-slate-400">
                            Active sessions (5 min)
                        </span>
                    </div>
                </div>
            </div>

            {{-- Second Row --}}
            @include('livewire.partials.admin-currency-rates')

            {{-- Recent Migrations --}}
            @include('livewire.partials.admin-migrations')



        </div>

        {{-- Bottom Section --}}
        <div class="grid grid-cols-1 xl:grid-cols-1 gap-6">

            {{-- Latest Activities --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-slate-900">
                        Latest Activities
                    </h2>


                </div>

                <div class="space-y-4">
                    @foreach ($perfex_events as $item)
                        @php
                            $data = @unserialize($item->additional_data);

                            if ($data === false && $item->additional_data !== 'b:0;') {
                                $data = [];
                            }
                        @endphp
                        <div class="flex items-start gap-4">

                                <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01"></path>
                                    </svg>
                                </div>

                                <div class="flex-1">

                                    {{-- Main description --}}
                                    <p class="text-sm font-medium text-slate-800">
                                        {{ $item->description == "perfex_saas_not_customer_create_instance" ? "User Creation" : $item->description }}
                                    </p>

                                    {{-- Additional data (cleaned) --}}
                                    @if(!empty($data))
                                        <div class="mt-1 flex flex-wrap gap-2">
                                            @foreach($data as $value)
                                                <span class="text-xs bg-gray-100 text-slate-600 px-2 py-1 rounded-md">
                                                    {{ preg_replace('/\d+/', '', $value) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- Date --}}
                                    <p class="text-xs text-slate-400 mt-2">
                                        {{ $item->date }}
                                    </p>

                                </div>

                            </div>
                    @endforeach
                </div>
            </div>

        </div>

</div>
</main>
</div>
