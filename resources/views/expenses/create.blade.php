<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                [
                    'label' => __('expense_create.dashboard'),
                    'url' => route('dashboard', ['locale' => app()->getLocale()]),
                ],
                [
                    'label' => __('expense_create.expenses'),
                    'url' => route('expenses.index', ['locale' => app()->getLocale()]),
                ],
                ['label' => __('expense_create.new_expense')],
            ]" />
        </div>
    </x-slot>

   <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-semibold text-gray-900"> {{ __('expense_create.new_expense') }}
                    </h2>

                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if ($errors->has('crm'))
                        <div class="mb-4 text-sm text-red-700">
                            {{ $errors->first('crm') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('expenses.store', ['locale' => app()->getLocale()]) }}"
                        class="space-y-6" x-data="expenseUploader()" x-ref="uploadForm" enctype="multipart/form-data">
                        @csrf

                        @if (auth()->user()->is_pro)
                            {{-- Pro users: auto-scan dropzone --}}
                            <div class="mb-6 rounded-lg border border-dashed border-teal-300 bg-teal-50 p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-medium text-teal-900">Scan an invoice to auto-fill</p>
                                        <p class="text-xs text-teal-700 mt-1">
                                            Drop a JPG, PNG or PDF of a receipt / invoice. We'll pre-fill what we can — you review and complete the rest.
                                        </p>

                                        <div class="mt-2 flex flex-wrap items-center gap-2">
                                            <span id="scan_limit"
                                                data-refresh-at="{{ auth()->user()->parsing_limit_refresh?->toIso8601String() }}"
                                                class="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-1 text-xs font-medium text-teal-800 ring-1 ring-inset ring-teal-200">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span id="scan_limit_count" x-text="scanLimit"></span> scans left
                                            </span>
                                            <span class="text-xs text-teal-700">
                                                Resets {{ auth()->user()->parsing_limit_refresh?->format('M j, g:i A') }}
                                            </span>
                                        </div>
                                    </div>
                                    <div x-show="scanning" class="text-xs text-teal-700">Scanning…</div>
                                </div>

                                <div class="mt-3 flex flex-col items-center justify-center w-full px-4 py-4 border-2 border-dashed border-teal-300 rounded-lg cursor-pointer bg-white hover:border-teal-500"
                                    @dragover.prevent
                                    @drop.prevent="handleScanDrop($event)"
                                    @click="!scanning && $refs.scanInput.click()"
                                    :class="scanning ? 'opacity-60 cursor-wait' : ''">
                                    <p class="text-sm text-gray-600" x-show="!scanning">
                                        Drop invoice here or click to select
                                    </p>
                                    <p class="text-sm text-gray-600" x-show="scanning">
                                        Reading invoice — this can take a few seconds…
                                    </p>
                                    <input type="file" class="hidden" x-ref="scanInput"
                                        @change="handleScanSelect($event)" accept="image/*,.pdf" />
                                </div>

                                <p x-show="scanSuccess" x-text="scanSuccess" class="mt-2 text-xs text-green-700"></p>
                                <p x-show="scanError" x-text="scanError" class="mt-2 text-xs text-red-700"></p>
                            </div>
                        @else
                            {{-- Free users: upsell note instead of the scanner --}}
                            <div class="mb-6 flex items-start gap-3 rounded-lg border border-dashed border-gray-300 bg-gray-50 p-4">
                                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-teal-100 text-teal-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">Auto-fill from invoice scans is a Pro feature</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Upgrade to Pro to drop in a receipt or invoice and have the amount, date, and details pre-filled automatically.
                                    </p>
                                    <a href="{{ route('billing.plans') }}" class="mt-2 inline-flex items-center text-xs font-semibold text-teal-700 hover:text-teal-900">
                                        Upgrade to Pro →
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="expense_name" :value="__('expense_create.expense_name_optional')" />
                                <x-text-input id="expense_name" name="expense_name" type="text"
                                    class="mt-1 block w-full" :value="old('expense_name')" />
                                <x-input-error class="mt-2" :messages="$errors->get('expense_name')" />
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <x-input-label for="category" :value="__('expense_create.category')" />

                                    <a href="{{ route('expenses.category.create', ['locale' => app()->getLocale()]) }}"
                                        class="text-sm font-medium text-blue-600 hover:text-blue-900">
                                        + {{ __('expense_create.create_new_category') }}
                                    </a>
                                </div>

                                <select id="category" name="category"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <x-input-error class="mt-2" :messages="$errors->get('category')" />
                            </div>

                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                            <div>
                                <x-input-label for="amount" :value="__('expense_create.amount')" />
                                <x-text-input id="amount" name="amount" type="number" step="0.01" min="0"
                                    class="mt-1 block w-full" :value="old('amount')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                            </div>
                            <div>
                                <x-input-label for="date" :value="__('expense_create.expense_date')" />
                                <x-text-input id="date" name="date" type="date" class="mt-1 block w-full"
                                    :value="old('date', now()->toDateString())" required />
                                <x-input-error class="mt-2" :messages="$errors->get('date')" />
                            </div>
                            <div>
                                <x-input-label for="currency" :value="__('expense_create.currency')" />
                                <select id="currency" name="currency"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                    <option value="" disabled {{ old('currency') ? '' : 'selected' }}>
                                        {{ __('expense_create.select_currency') }}
                                    </option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}"
                                            {{ old('currency') === $currency->id ? 'selected' : '' }}>
                                            {{ $currency->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('currency')" />
                            </div>
                        </div>


                        <div>
                            <x-input-label for="note" :value="__('expense_create.note_optional')" />
                            <textarea id="note" name="note" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('note') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('note')" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    

                            <div>
                                <x-input-label for="paymentmode" :value="__('expense_create.payment_mode_id_optional')" />

                                <select id="paymentmode" name="paymentmode"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach ($payment_modes as $mode)
                                        <option value="{{ $mode->id }}"
                                            {{ $mode->selected_by_default ? 'selected' : '' }}>
                                            {{ $mode->name }}
                                        </option>
                                    @endforeach

                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('paymentmode')" />

                            </div>
                        </div>

                        <div>
                            <x-input-label for="reference_no" :value="__('expense_create.reference_optional')" />
                            <x-text-input id="reference_no" name="reference_no" type="text" class="mt-1 block w-full"
                                :value="old('reference_no')" />
                            <x-input-error class="mt-2" :messages="$errors->get('reference_no')" />
                        </div>

                        <!-- ================= ATTACHMENTS ================= -->
                        <div class="mt-6">

                            <x-input-label value="Attachments (Receipts / Invoices)" />

                            <!-- DROPZONE -->
                            <div class="mt-2 flex flex-col items-center justify-center w-full px-6 pt-5 pb-6 border-2 border-dashed rounded-lg cursor-pointer hover:border-indigo-400"
                                @dragover.prevent @drop.prevent="handleDrop($event)" @click="$refs.fileInput.click()">
                                <p class="text-sm text-gray-600">
                                    Drag & drop files here OR click to upload
                                </p>

                                <input type="file" multiple name="attachments[]" class="hidden" x-ref="fileInput"
                                    @change="handleSelect($event)" accept="image/*,.pdf" />
                            </div>

                            <!-- NEW FILE PREVIEW -->
                            <div class="grid grid-cols-3 md:grid-cols-6 gap-4 mt-4">
                                <template x-for="(file, index) in previews" :key="index">
                                    <div class="relative border rounded-lg p-2 bg-white">

                                        <img x-show="file.type.startsWith('image/')" :src="file.url"
                                            class="h-24 w-full object-cover rounded" />

                                        <div x-show="file.type === 'application/pdf'"
                                            class="h-24 flex items-center justify-center text-xs bg-gray-100 rounded">
                                            PDF
                                        </div>

                                        <button type="button" @click.stop="removeFile(index)"
                                            class="absolute top-1 right-1 text-xs bg-red-600 text-white px-2 rounded">
                                            ✕
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>


                        @if (!empty($economicJournals))
                            <div>
                                <x-input-label for="economic_journal_number" value="Journal (e-conomic)" />
                                <select id="economic_journal_number" name="economic_journal_number"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="">— Don't sync to e-conomic —</option>
                                    @foreach ($economicJournals as $journal)
                                        <option value="{{ $journal['journalNumber'] }}"
                                            {{ old('economic_journal_number', auth()->user()->economic_expense_journal_number) == $journal['journalNumber'] ? 'selected' : '' }}>
                                            #{{ $journal['journalNumber'] }} — {{ $journal['name'] ?? 'Journal '.$journal['journalNumber'] }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-gray-400">Category determines the expense account. Contra account is set in settings.</p>
                            </div>
                        @endif

                        <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('expense_create.add_expense') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.__expenseScanUrl = @json(route('expenses.scan', ['locale' => app()->getLocale()]));
        window.__expenseScanLimit = @json(auth()->user()->scan_limit);

        const recurringSelect = document.getElementById('recurring');
        const recurringCustom = document.getElementById('recurring-custom');

        recurringSelect?.addEventListener('change', () => {
            const isCustom = recurringSelect.value === 'custom';
            recurringCustom.classList.toggle('hidden', !isCustom);
        });
    </script>
</x-app-layout>
