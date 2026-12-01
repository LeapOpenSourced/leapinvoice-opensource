<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-slate-900">
            Recent Migrations
        </h2>

    </div>

    <div class="space-y-4">
        @foreach ($migrations as $migration)
            <div class="flex items-start gap-3 p-3 rounded-xl border border-gray-100 hover:bg-gray-50 transition">
                <div class="mt-1 w-2.5 h-2.5 rounded-full bg-emerald-500"></div>

                <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-800 break-all">
                        {{ $migration->migration }}
                    </p>

                    <p class="text-xs text-slate-400 mt-1">
                        Completed successfully
                    </p>
                </div>
            </div>
        @endforeach

    </div>

</div>
