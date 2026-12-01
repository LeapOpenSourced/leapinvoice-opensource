<div class="min-h-screen bg-gray-50/60 backdrop-blur-sm p-6">
    <!-- Optional Progress -->
    @php
        $total = $expenses->whereNull('deleted_at')->count();
        $categorized = $expenses->whereNotNull('category_id')->whereNull('deleted_at')->count();
    @endphp

    <div class="flex items-center justify-between mb-8" x-data="{ confirmUpload: false, deleteStatement: false }">

        <div class="space-y-3">

            <div>
                <h1 class="text-2xl font-semibold text-gray-900 tracking-tight">
                    {{ __($this->bankStatementFile->original_name) }}
                </h1>

                <p class="text-sm text-gray-500">
                    {{ __('bank_expense.parsed') }} {{ $this->bankStatementFile->updated_at->diffForHumans() }}
                </p>
            </div>

            @php
                $color = $total === $categorized ? 'green' : 'amber';
                $icon = $total === $categorized ? '✅' : '⚠️';
            @endphp

            <!-- Instruction Card -->
            @if (!$this->bankStatementFile->converted)
                <div class="rounded-xl border border-{{ $color }}-200 bg-{{ $color }}-50 px-4 py-3">

                    <div class="flex items-start gap-3">

                        <!-- Icon -->
                        <div class="mt-0.5">
                            {{ $icon }}
                        </div>

                        <div class="flex-1">

                            <p class="text-sm font-medium text-{{ $color }}-900">
                                {{ __('bank_expense.assign_categories_continuing') }}
                            </p>

                            <p class="text-sm text-{{ $color }}-800 mt-1">
                                {{ __('bank_expense.assign_categories_continuing_desc') }}
                            </p>

                            <div class="mt-3 text-xs text-{{ $color }}-900">
                                {{ $categorized }} / {{ $total }} {{ __('bank_expense.categorized') }}
                            </div>

                            <!-- Progress bar -->
                            <div class="w-full bg-{{ $color }}-200 rounded-full h-1.5 mt-1">
                                <div class="bg-{{ $color }}-500 h-1.5 rounded-full transition-all"
                                    style="width: {{ $total ? ($categorized / $total) * 100 : 0 }}%">
                                </div>
                            </div>



                        </div>
                    </div>

                </div>
            @endif

        </div>

        <div class="flex items-center gap-3">

            @if ($total === $categorized && !$this->bankStatementFile->converted)
                <!-- Add to Expenses -->
                <button @click="confirmUpload = true"
                    class="inline-flex items-center gap-2
                                       px-5 py-2.5 rounded-xl
                                       bg-gradient-to-r from-teal-500 to-teal-600
                                       text-white font-medium text-sm
                                       shadow-lg shadow-teal-500/20
                                       hover:shadow-xl hover:scale-[1.03]
                                       transition-all duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>

                    {{ __('bank_expense.submit_expense') }}
                </button>
            @endif
            <!-- Delete Statement -->
            <button @click="deleteStatement = true"
                class="inline-flex items-center gap-2
                           px-5 py-2.5 rounded-xl
                           bg-gradient-to-r from-red-500 to-red-600
                           text-white font-medium text-sm
                           shadow-lg shadow-red-500/20
                           hover:shadow-xl hover:scale-[1.03]
                           transition-all duration-300">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-1 12H6L5 7m5-4h4" />
                </svg>

                {{ __('bank_expense.delete') }}
            </button>

        </div>

        <div x-show="confirmUpload" x-transition x-cloak class="fixed inset-0 z-50 flex items-center justify-center">

            <div class="absolute inset-0 bg-black/40" @click="confirmUpload = false"></div>

            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm p-6">

                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                    {{ __('bank_expense.add_to_expense') }}
                </h3>

                <p class="text-sm text-gray-600 mb-6">
                    {{ __('bank_expense.add_to_expense_desc') }}
                </p>

                <div class="flex justify-end gap-3">

                    <button @click="confirmUpload = false" class="px-4 py-2 text-sm bg-gray-100 rounded-lg">
                        {{ __('bank_expense.cancel') }}
                    </button>

                    <form method="POST" action="{{ route('bank_statements.submit', $this->bankStatementFile->id) }}">
                        @csrf

                        <button type="submit" class="px-4 py-2 text-sm bg-teal-600 text-white rounded-lg">
                            {{ __('bank_expense.continue') }}
                        </button>
                    </form>

                </div>
            </div>
        </div>

        <div x-show="deleteStatement" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center">

            <div class="absolute inset-0 bg-black/40" @click="deleteStatement = false"></div>

            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm p-6">

                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                    {{ __('bank_expense.delete_statement') }}
                </h3>

                <p class="text-sm text-gray-600 mb-6">
                    {{ __('bank_expense.delete_statement_desc') }}
                </p>

                <div class="flex justify-end gap-3">

                    <button @click="deleteStatement = false" class="px-4 py-2 text-sm bg-gray-100 rounded-lg">
                        {{ __('bank_expense.cancel') }}
                    </button>

                    <form method="POST" action="{{ route('bank_statements.destroy', $this->bankStatementFile->id) }}">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="px-4 py-2 text-sm bg-red-600 text-white rounded-lg">
                            {{ __('bank_expense.delete') }}
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>

    @if (!$this->bankStatementFile->converted)

        <div class="mb-8">
            <!-- Helper Message -->
            <div class="mb-2 text-sm text-gray-600">
                {{ __('bank_expense.select_category_all') }}
            </div>

            <!-- Select Wrapper -->
            <div class="relative">
                <select wire:change="updateAll($event.target.value)"
                    class="w-full appearance-none text-sm border border-gray-300 rounded-lg px-3 py-2 pr-10 bg-white shadow-sm
                       focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500
                       transition duration-150 ease-in-out">

                    <option value="" selected class="text-gray-400">
                        {{ __('bank_expense.select_category_all_option') }}
                    </option>

                    @foreach ($expenseCategories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>


            </div>
        </div>
    @endif


    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <!-- Header (UNCHANGED NAMES) -->
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wide">
                    <tr>
                        <th class="px-6 py-4 text-left">{{ __('bank_expense.date') }}</th>
                        <th class="px-6 py-4 text-left">{{ __('bank_expense.description') }}</th>
                        <th class="px-6 py-4 text-left">{{ __('bank_expense.counterparty') }}</th>
                        <th class="px-6 py-4 text-left">{{ __('bank_expense.expense_category') }}</th>
                        <th class="px-6 py-4 text-right">{{ __('bank_expense.amount') }}</th>
                        <th class="px-6 py-4 text-center">{{ __('bank_expense.actions') }}</th>
                        <th class="px-6 py-4 text-center">Match</th>
                    </tr>
                </thead>

                <!-- Body -->
                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse($expenses as $expense)

                        @php
                            $color = $expense->deleted_at ? 'red' : 'gray';
                        @endphp

                        <tr wire:key="expense-{{ $expense->id }}" class="hover:bg-gray-50 transition group">

                            <!-- DATE -->
                            <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($expense->transaction_date)->format('M d, Y') }}
                            </td>

                            <!-- DESCRIPTION -->
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900 group-hover:text-teal-600">
                                    {{ $expense->description ?? '-' }}
                                </div>
                            </td>

                            <!-- COUNTERPARTY -->
                            <td class="px-6 py-4 text-gray-600">
                                {{ $expense->counterparty ?? '-' }}
                            </td>

                            <!-- CATEGORY -->
                            <td class="px-6 py-4">
                                <select wire:change="updateCategory({{ $expense->id }}, $event.target.value)"
                                    class="w-full text-sm border border-gray-200 rounded-lg px-3 py-1.5
                                       focus:ring-2 focus:ring-teal-500 focus:border-teal-500
                                       bg-white transition">

                                    @if (!$this->bankStatementFile->converted)
                                        <option value="">-- Select --</option>
                                    @endif

                                    @foreach ($expenseCategories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $expense->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach

                                </select>
                            </td>

                            <!-- AMOUNT -->
                            <td class="px-6 py-4 text-right">
                                <div class="font-semibold text-gray-900">
                                    {{ number_format($expense->amount, 2) }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    {{ $expense->currency }}
                                </div>
                            </td>

                            <!-- ACTIONS -->
                            <td class="px-6 py-4 text-center">

                                @if ($expense->deleted_at && !$this->bankStatementFile->converted)
                                    <button wire:click.stop="restoreExpense({{ $expense->id }})"
                                        class="text-xs px-3 py-1.5 rounded-lg bg-green-600 text-white
                                           hover:bg-green-700 transition active:scale-95">
                                        Restore
                                    </button>
                                @elseif($this->bankStatementFile->converted)
                                    <a href="{{ route('expenses.edit', ['locale' => app()->getLocale(), 'expense' => $expense->expense_id]) }}"
                                        class="text-xs px-3 py-1.5 rounded-lg bg-green-600 text-white hover:bg-green-700 transition">
                                        Review
                                    </a>
                                @else
                                    <div x-cloak x-data="{ deleteId: null }">
                                        <button @click="deleteId = {{ $expense->id }}"
                                            class="text-xs px-3 py-1.5 rounded-lg bg-red-600 text-white
                                           hover:bg-red-700 transition active:scale-95">
                                            Delete
                                        </button>

                                        <div x-show="deleteId !== null" x-transition
                                            class="fixed inset-0 z-50 flex items-center justify-center">

                                            <!-- Background -->
                                            <div class="absolute inset-0 bg-black/40" @click="deleteId = null"></div>

                                            <!-- Modal -->
                                            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm p-6">

                                                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                                    {{ __('bank_expense.delete_expense') }}
                                                </h3>

                                                <p class="text-sm text-gray-600 mb-6">
                                                    {{ __('bank_expense.delete_expense_desc') }}
                                                </p>

                                                <div class="flex justify-end gap-3">

                                                    <button @click="deleteId = null"
                                                        class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg">
                                                        {{ __('bank_expense.cancel') }}
                                                    </button>

                                                    <form method="POST"
                                                        action="{{ route('bank_statements.expense.remove', $expense->id) }}">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            class="px-4 py-2 text-sm bg-red-600 hover:bg-red-700 text-white rounded-lg">
                                                            {{ __('bank_expense.delete') }}
                                                        </button>
                                                    </form>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @endif

                            </td>

                            <!-- MATCH -->
                            <td class="px-6 py-4 text-center">

                                @if (isset($this->matchCounts[$expense->id]))
                                    @if ($this->matchCounts[$expense->id] > 0)
                                        <div class="flex items-center justify-center gap-2">

                                            <span
                                                class="inline-flex items-center px-2 py-1 text-xs font-medium
                                                     bg-blue-100 text-blue-700 rounded-full">
                                                {{ $this->matchCounts[$expense->id] }}
                                            </span>

                                            <button wire:click="openMatcher({{ $expense->id }})"
                                                class="text-xs px-3 py-1.5 rounded-lg bg-teal-600 text-white
                                                   hover:bg-teal-700 transition active:scale-95">
                                                Match
                                            </button>

                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400">0</span>
                                    @endif
                                @else
                                    <span class="text-xs text-gray-400 animate-pulse">
                                        checking...
                                    </span>
                                @endif

                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-10 text-gray-500">
                                {{ __('bank_expense.no_expenses') }}
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    @if ($showMatcher)
        <div class="fixed inset-0 z-50 flex items-center justify-center">

            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeMatcher"></div>

            <!-- Modal -->
            <div class="relative w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden">

                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b bg-gray-50">

                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            Match Expense
                        </h2>
                        <p class="text-xs text-gray-500">
                            Select an existing expense to link with this transaction
                        </p>
                    </div>

                    <button wire:click="closeMatcher" class="p-2 rounded-lg hover:bg-gray-200 text-gray-500">
                        ✕
                    </button>
                </div>


                <!-- List -->
                <div class="max-h-[520px] overflow-y-auto divide-y" x-data="{ confirmMatch: null }">

                    @foreach ($matcherExpenses as $exp)
                        <div class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition group">

                            <!-- LEFT -->
                            <div class="space-y-1">

                                <div class="flex items-center gap-2">

                                    <p class="font-semibold text-gray-900 group-hover:text-teal-600">
                                        {{ $exp->expense_name }}
                                    </p>

                                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                                        #{{ $exp->id }}
                                    </span>

                                </div>

                                @if ($exp->note)
                                    <p class="text-sm text-gray-600">
                                        {{ $exp->note }}
                                    </p>
                                @endif

                                <p class="text-xs text-gray-400">
                                    {{ \Carbon\Carbon::parse($exp->date)->format('M d, Y') }}
                                </p>
                            </div>

                            <!-- RIGHT -->
                            <div class="flex items-center gap-5">

                                <!-- 🔥 MATCH % -->
                                <div class="text-center min-w-[90px]">

                                    @php
                                        $percent = $exp->percentage ?? 0;
                                    @endphp

                                    <div
                                        class="text-sm font-semibold
                {{ $percent >= 80 ? 'text-green-600' : ($percent >= 50 ? 'text-yellow-600' : 'text-gray-500') }}">
                                        {{ $percent }}%
                                    </div>

                                    <div class="text-[10px] text-gray-400 uppercase tracking-wide">
                                        match
                                    </div>

                                </div>

                                <!-- AMOUNT -->
                                <div class="text-right min-w-[120px]">

                                    <p class="text-lg font-semibold text-gray-900 leading-tight">
                                        {{ $exp->amount }}
                                    </p>

                                    <p
                                        class="text-sm font-semibold text-gray-900 bg-gray-100 px-3 py-1 rounded-lg inline-block">
                                        {{ $exp->currency_symbol ?? 'PHP' }}
                                    </p>

                                </div>

                                <!-- DIVIDER -->
                                <div class="h-10 w-px bg-gray-200"></div>

                                <!-- ACTION -->
                                <button
                                    @click="confirmMatch = {
                    id: {{ $selectedExpenseId}},
                    selected_id: {{ $exp->id }},
                    bank_statement_id : {{ $this->bankStatement_id }},
                    name: '{{ addslashes($exp->expense_name) }}'
                }"
                                    class="px-4 py-2 text-xs font-semibold text-white bg-teal-600 rounded-lg
                       hover:bg-teal-700 active:scale-95 transition shadow-sm">
                                    Select
                                </button>

                            </div>

                        </div>
                    @endforeach
                    <!-- Confirmation Modal -->
                    <div x-show="confirmMatch" x-cloak x-transition.opacity
                        class="fixed inset-0 z-[60] flex items-center justify-center">

                        <!-- Backdrop -->
                        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="confirmMatch = null">
                        </div>

                        <!-- Dialog -->
                        <div @click.stop class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl p-6">

                            <div class="flex items-center gap-3 mb-4">

                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-amber-100">
                                    ⚠️
                                </div>

                                <div>
                                    <h3 class="font-semibold text-gray-900">
                                        Confirm Expense Match ()
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        This action cannot be undone.
                                    </p>
                                </div>

                            </div>

                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 mb-6">
                                <p class="text-sm text-amber-800">
                                    The selected expense will be linked to this bank transaction and
                                    <strong>cannot be modified afterwards</strong>.
                                </p>
                            </div>

                            <div class="flex justify-end gap-3">

                                <button type="button" @click="confirmMatch = null"
                                    class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg">
                                    Cancel
                                </button>

                                <form action="{{ route('bank_statements.match', ['locale' => app()->getLocale(), 'bankStatementFile' => $this->bankStatement_id]) }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="expense_id" :value="confirmMatch?.id">
                                    <input type="hidden" name="target_expense" :value="confirmMatch?.selected_id">

                                    <button type="submit"
                                        class="px-4 py-2 text-sm bg-teal-600 hover:bg-teal-700 text-white rounded-lg">
                                        Confirm Match
                                    </button>
                                </form>

                            </div>

                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-6 py-3 border-t bg-gray-50 flex items-center justify-between">
                    @if (empty($matcherExpenses))
                        <div class="text-xs text-gray-500">
                            no results
                        </div>
                    @else
                        <div class="text-xs text-gray-500">
                            Showing {{ $matcherExpenses->count() }} results
                        </div>
                    @endif



                </div>

            </div>
        </div>
    @endif


</div>
