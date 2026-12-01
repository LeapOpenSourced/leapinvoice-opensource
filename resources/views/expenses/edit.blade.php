<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        [
            'label' => __('expense_edit.dashboard'),
            'url' => route('dashboard', ['locale' => app()->getLocale()]),
        ],
        [
            'label' => __('expense_edit.expenses'),
            'url' => route('expenses.index', ['locale' => app()->getLocale()]),
        ],
        ['label' => $expense->expense_name ?? __('expense_edit.expense_fallback')],
    ]" />
        </div>
    </x-slot>

    <div class="py-12" x-data="{ open: false }">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-semibold text-gray-900">{{ __('expense_edit.edit_expense') }}</h2>

                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($expense->project_id !== 0)
                        <div class="mt-6">

                            <p class="text-sm font-semibold text-gray-700 mb-2">
                                {{ __('bank.linked_bank_statement') }}
                            </p>

                            <div
                                class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 hover:bg-gray-100 transition">

                                <!-- Left side -->
                                <div class="flex items-center gap-3">

                                    <div class="w-9 h-9 rounded-md bg-teal-100 text-teal-600 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 10h18M5 6h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ __('bank.linked_bank_statement') }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ __('expense_edit.existing_attachments') }}
                                        </p>
                                    </div>

                                </div>

                                <!-- Right action -->
                                <a href="{{ route('bank_statements.review', $expense->project_id) }}"
                                    class="inline-flex items-center gap-1 text-xs font-medium px-3 py-1.5 rounded-md bg-teal-600 text-white hover:bg-teal-700 transition">
                                    View
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>

                            </div>
                        </div>
                    @endif


                    <form method="POST" enctype="multipart/form-data"
                        action="{{ route('expenses.update', ['locale' => app()->getLocale(), 'expense' => $expense->id]) }}"
                        class="space-y-6" x-data="expenseUploader()" x-ref="uploadForm">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="expense_name" :value="__('expense_edit.expense_name_optional')" />
                                <x-text-input id="expense_name" name="expense_name" type="text"
                                    class="mt-1 block w-full" :value="old('expense_name') ?? $expense->expense_name" />
                                <x-input-error class="mt-2" :messages="$errors->get('expense_name')" />
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <x-input-label for="category" :value="__('expense_edit.category')" />

                                    <a href="{{ route('expenses.category.create', ['locale' => app()->getLocale()]) }}"
                                        class="text-sm font-medium text-blue-600 hover:text-blue-900">
                                        + {{ __('expense_edit.create_new_category') }}
                                    </a>
                                </div>

                                <select id="category" name="category"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $expense->category == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <x-input-error class="mt-2" :messages="$errors->get('category')" />
                            </div>

                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                            <div>
                                <x-input-label for="amount" :value="__('expense_edit.amount')" />
                                <x-text-input id="amount" name="amount" type="number" step="0.01" min="0"
                                    class="mt-1 block w-full" :value="$expense->amount" required />
                                <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                            </div>
                            <div>
                                <x-input-label for="date" :value="__('expense_edit.expense_date')" />
                                <x-text-input id="date" name="date" type="date" class="mt-1 block w-full"
                                    :value="$expense->date" required />
                                <x-input-error class="mt-2" :messages="$errors->get('date')" />
                            </div>
                            <div>
                                <x-input-label for="currency" :value="__('expense_edit.currency')" />
                                <select id="currency" name="currency"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                    <option value="" disabled {{ old('currency') ? '' : 'selected' }}>
                                        {{ __('expense_edit.select_currency') }}
                                    </option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}"
                                            {{ $expense->currency_id == $currency->id ? 'selected' : '' }}>
                                            {{ $currency->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('currency')" />
                            </div>
                        </div>



                        <div>
                            <x-input-label for="note" :value="__('expense_edit.note_optional')" />
                            <textarea id="note" name="note" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $expense->note }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('note')" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">

                            <div>
                                <x-input-label for="paymentmode" :value="__('expense_edit.payment_mode_optional')" />

                                <select id="paymentmode" name="paymentmode"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach ($payment_modes as $mode)
                                        <option value="{{ $mode->id }}"
                                            {{ $mode->id == $expense->paymentmode ? 'selected' : '' }}>
                                            {{ $mode->name }}
                                        </option>
                                    @endforeach

                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('paymentmode')" />

                            </div>
                        </div>

                        <div>
                            <x-input-label for="reference_no" :value="__('expense_edit.reference_optional')" />
                            <x-text-input id="reference_no" name="reference_no" type="text" class="mt-1 block w-full"
                                :value="$expense->reference_no" />
                            <x-input-error class="mt-2" :messages="$errors->get('reference_no')" />
                        </div>


                        <!-- ================= ATTACHMENTS ================= -->
                        <div class="mt-6">

                            <x-input-label value="Attachments (Receipts / Invoices)" />

                            <!-- DROPZONE -->
                            <div class="mt-2 flex flex-col items-center justify-center w-full px-6 pt-5 pb-6 border-2 border-dashed rounded-lg cursor-pointer hover:border-indigo-400"
                                @dragover.prevent @drop.prevent="handleDrop($event)" @click="$refs.fileInput.click()">
                                <p class="text-sm text-gray-600">
                                    {{ __('expense_edit.expense_drag_drop') }}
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
                        <!-- ================================================= -->

                        @if ($attachments->count())
                            <div class="mt-6">
                                <p class="text-sm font-medium text-gray-700 mb-2">{{ __('expense_edit.existing_attachments') }}</p>

                                <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
                                    @foreach ($attachments as $attachment)
                                        <div class="relative border rounded-lg p-2 bg-white">

                                            @if (Str::startsWith($attachment->file_type, 'image'))
                                                <img src="{{ route('expenses.attachments.show', $attachment->id) }}"
                                                    class="h-24 w-full object-cover rounded">
                                            @else
                                                <a target="_blank"
                                                    href="{{ route('expenses.attachments.show', $attachment->id) }}">
                                                    {{ __('expense_edit.view_pdf') }}
                                                </a>
                                            @endif

                                            <label class="absolute bottom-1 left-1 text-xs bg-white px-1 rounded">
                                                <input type="checkbox" name="delete_attachments[]"
                                                    value="{{ $attachment->id }}">
                                                {{ __('expense_edit.remove') }}
                                            </label>

                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif



                        <div class="mt-6 flex items-center justify-between">
                            <x-primary-button>
                                {{ __('expense_edit.update') }}
                            </x-primary-button>

                            <!-- REMOVE BUTTON -->
                            <button type="button" @click="open = true"
                                class="px-4 py-2 text-sm bg-red-600 hover:bg-red-700 text-white rounded-md transition">
                                {{ __('expense_edit.remove') }}
                            </button>
                        </div>
                    </form>
                    <div>
                        <div x-show="open" x-transition.opacity x-trap.inert.noscroll="open"
                            @keydown.escape.window="open = false"
                            class="fixed inset-0 z-50 flex items-center justify-center" style="display: none;">
                            <!-- Backdrop -->
                            <div class="absolute inset-0 bg-black/50" @click="open = false"></div>

                            <!-- Modal Card -->
                            <div x-transition.scale class="relative bg-white w-full max-w-md rounded-xl shadow-xl p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                    {{ __('expense_edit.remove_expense') }} </h3>
                                <p class="text-sm text-gray-600 mb-4">
                                    {{ __('expense_edit.remove_confirm_text') }}

                                </p>

                                <form method="POST"
                                    action="{{ route('expenses.delete', ['locale' => app()->getLocale(), 'expense' => $expense->id]) }}">
                                    @csrf
                                    @method('DELETE')

                                    <div class="flex justify-end gap-3">
                                        <button type="button" @click="open = false"
                                            class="px-4 py-2 text-sm rounded-md border border-gray-300 hover:bg-gray-100">
                                            {{ __('expense_edit.cancel') }}
                                        </button>
                                        <button type="submit"
                                            class="px-4 py-2 text-sm rounded-md bg-red-600 text-white hover:bg-red-700">
                                            {{ __('expense_edit.confirm_remove') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        const recurringSelect = document.getElementById('recurring');
        const recurringCustom = document.getElementById('recurring-custom');

        recurringSelect?.addEventListener('change', () => {
            const isCustom = recurringSelect.value === 'custom';
            recurringCustom.classList.toggle('hidden', !isCustom);
        });
    </script>
</x-app-layout>
