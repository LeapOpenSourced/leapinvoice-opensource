<x-layouts.invoice-layout>
    <x-slot name="header">
  
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            
            <!-- Header with Back Button -->
            <div class="mb-8 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-teal-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14h6m-6-4h6m2 9H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V17a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Generate Invoice</h1>
                        <p class="text-sm text-gray-500">Create a new invoice and send to your customers</p>
                    </div>
                </div>
                <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 hover:border-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 0l-7 7 7 7" />
                    </svg>
                    Back to Login
                </a>
            </div>

            <!-- Main Form Card -->
            <div class="rounded-3xl border border-gray-200 bg-white shadow-lg overflow-hidden">
                
                <!-- Alert Messages -->
                @if (session('status'))
                    <div class="border-l-4 border-teal-500 bg-teal-50 p-4 text-sm text-teal-700">
                        {{ session('status') }}
                    </div>
                @endif
                @if ($errors->has('crm'))
                    <div class="border-l-4 border-red-500 bg-red-50 p-4 text-sm text-red-700">
                        {{ $errors->first('crm') }}
                    </div>
                @endif

                <form id="invoice-form" method="POST" action="{{ route('public.invoices.store', ['locale' => app()->getLocale()]) }}" class="space-y-6 p-8" enctype="multipart/form-data">
                    @csrf

                    <!-- Logo Upload Section -->
                    <div class="space-y-4">
                        <div>
                            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-900">Logo</h2>
                            <p class="text-xs text-gray-500">Upload a logo for your invoice</p>
                        </div>
                        <div class="grid gap-6 sm:grid-cols-2">
                            <!-- Logo Upload Input -->
                            <div>
                                <label for="logo" class="block">
                                    <div class="relative flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 px-6 py-8 cursor-pointer transition hover:border-teal-400 hover:bg-teal-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span class="text-sm font-medium text-gray-700">Upload Logo</span>
                                        <span class="text-xs text-gray-500">PNG, JPG up to 5MB</span>
                                    </div>
                                </label>
                                <input id="logo" name="logo" type="file" accept="image/png,image/jpeg,image/jpg" class="hidden" />
                                <x-input-error class="mt-1 text-xs" :messages="$errors->get('logo')" />
                            </div>

                            <!-- Logo Preview -->
                            <div class="flex items-center justify-center">
                                <div id="logo-preview" class="hidden flex flex-col items-center justify-center rounded-xl border border-gray-200 bg-gray-50 p-4 w-full h-32">
                                    <img id="preview-image" src="" alt="Logo preview" class="max-h-24 max-w-full object-contain" />
                                    <button type="button" id="remove-logo" class="mt-2 text-xs text-red-600 hover:text-red-700 font-medium">
                                        Remove Logo
                                    </button>
                                </div>
                                <div id="no-logo-message" class="flex items-center justify-center text-center text-sm text-gray-500 w-full h-32 rounded-xl border border-dashed border-gray-300 bg-gray-50">
                                    No logo selected
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sender Details & Billing Address (Two Column) -->
                    <div class="grid gap-6 sm:grid-cols-2 border-t border-gray-200 pt-6">
                        <!-- Sender Details Text Area -->
                        <div class="space-y-2">
                            <div>
                                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-900">Sender Details</h2>
                                <p class="text-xs text-gray-500">Information about the invoice issuer</p>
                            </div>
                            <textarea
                                id="sender_details"
                                name="sender_details"
                                rows="8"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm transition resize-none focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20"
                                placeholder="Company / Name&#10;Email&#10;Phone&#10;VAT / Tax ID&#10;Address"
                            >{{ old('sender_details') }}</textarea>
                            <x-input-error class="mt-1 text-xs" :messages="$errors->get('sender_details')" />
                        </div>

                        <!-- Billing Address Text Area -->
                        <div class="space-y-2">
                            <div>
                                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-900">Billing Address</h2>
                                <p class="text-xs text-gray-500">Customer billing address details</p>
                            </div>
                            <textarea
                                id="billing_address"
                                name="billing_address"
                                rows="8"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm transition resize-none focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20"
                                placeholder="Street Address&#10;City&#10;State&#10;ZIP Code&#10;Country"
                            >{{ old('billing_address') }}</textarea>
                            <x-input-error class="mt-1 text-xs" :messages="$errors->get('billing_address')" />
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div class="space-y-4 border-t border-gray-200 pt-6">
                        <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-900">Payment Method</h2>
                        <div>
                            <x-input-label for="payment_mode" :value="__('invoice_create.payment_method')" class="text-xs font-semibold text-gray-700" />
                            <x-text-input id="payment_mode" name="payment_mode" type="text"
                                class="mt-2 block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20"
                                placeholder="{{ __('invoice_create.payment_method') }}"
                                :value="old('payment_mode')"  />
                            <x-input-error class="mt-1 text-xs" :messages="$errors->get('payment_mode')" />
                        </div>
                    </div>

                    <!-- Invoice Numbers & Dates -->
                    <div class="space-y-4 border-t border-gray-200 pt-6">
                        <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-900">Invoice Details</h2>
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <x-input-label for="invoice_number" :value="__('invoice_create.invoice_number')" class="text-xs font-semibold text-gray-700" />
                                <x-text-input id="invoice_number" name="invoice_number" type="text"
                                    class="mt-2 block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm" :value="old('invoice_number')"   />
                                <x-input-error class="mt-1 text-xs" :messages="$errors->get('invoice_number')" />
                            </div>

                            <div>
                                <x-input-label for="invoice_date" :value="__('invoice_create.invoice_date')" class="text-xs font-semibold text-gray-700" />
                                <x-text-input id="invoice_date" name="invoice_date" type="date"
                                    class="mt-2 block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20"
                                    :value="old('invoice_date')"  />
                                <x-input-error class="mt-1 text-xs" :messages="$errors->get('invoice_date')" />
                            </div>

                            <div>
                                <x-input-label for="due_date" :value="__('invoice_create.due_date_optional')" class="text-xs font-semibold text-gray-700" />
                                <x-text-input id="due_date" name="due_date" type="date"
                                    class="mt-2 block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20"
                                    :value="old('due_date')" />
                                <x-input-error class="mt-1 text-xs" :messages="$errors->get('due_date')" />
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Items Section -->
                    <div class="space-y-4 border-t border-gray-200 pt-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-900">Line Items</h2>
                            <div class="inline-flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div class="flex flex-col">
                                    <span class="text-xs font-semibold text-amber-700">Currency</span>
                                    <input id="currency-value" name="currency" type="text"
                                        value="{{ old('currency', '') }}"
                                        placeholder="USD"
                                        class="w-16 border-0 bg-transparent p-0 text-sm font-bold text-amber-900 focus:ring-0" />
                                </div>
                            </div>
                        </div>

                        <!-- Currency Required Message -->
                        <div id="currency-required-message" class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-center">
                            <p class="text-sm text-amber-800">
                                <svg xmlns="http://www.w3.org/2000/svg" class="inline h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Please enter a currency to add line items
                            </p>
                        </div>

                        <!-- Line Items Section (Hidden until currency is entered) -->
                        <div id="line-items-section" class="hidden space-y-3">
                            <div id="invoice-items" class="space-y-3">
                                <div class="invoice-item grid gap-2 sm:grid-cols-5 items-end" data-index="0">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">{{ __('invoice_create.description') }}</label>
                                        <x-text-input name="items[0][description]" type="text"
                                            class="block w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20"  />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">{{ __('invoice_create.quantity') }}</label>
                                        <x-text-input name="items[0][qty]" type="number" step="0.01" min="0.01"
                                            class="block w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20" value="1"  />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">{{ __('invoice_create.rate') }}</label>
                                        <x-text-input name="items[0][rate]" type="number" step="0.01" min="0"
                                            class="block w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20"  />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">{{ __('invoice_create.tax') }}</label>
                                        <x-text-input name="items[0][tax_rate]" type="number" step="0.01" min="0"
                                            class="block w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm transition focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20"
                                            placeholder="0 %" />
                                    </div>
                                    <div>
                                        <button type="button" class="remove-item inline-flex h-10 w-10 items-center justify-center rounded-lg text-gray-300 cursor-not-allowed" disabled title="{{ __('invoice_create.first_item_locked') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="button" id="add-item" class="inline-flex items-center gap-2 rounded-lg border border-dashed border-teal-300 bg-teal-50 px-4 py-2 text-sm font-medium text-teal-700 transition hover:border-teal-400 hover:bg-teal-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                {{ __('invoice_create.add_line_item') }}
                            </button>
                        </div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const currencyInput = document.getElementById('currency-value');
                            const lineItemsSection = document.getElementById('line-items-section');
                            const currencyRequiredMessage = document.getElementById('currency-required-message');

                            // Check initial state
                            checkCurrency();

                            // Listen for changes
                            currencyInput.addEventListener('input', checkCurrency);
                            currencyInput.addEventListener('change', checkCurrency);

                            function checkCurrency() {
                                const currencyValue = currencyInput.value.trim();
                                
                                if (currencyValue) {
                                    lineItemsSection.classList.remove('hidden');
                                    currencyRequiredMessage.classList.add('hidden');
                                } else {
                                    lineItemsSection.classList.add('hidden');
                                    currencyRequiredMessage.classList.remove('hidden');
                                }
                            }
                        });
                    </script>

                    <!-- Shipping Section -->
                    <div class="space-y-4 border-t border-gray-200 pt-6">
                        <div class="flex items-center gap-3">
                            <input id="include_shipping" name="include_shipping" type="checkbox" value="1"
                                class="h-4 w-4 rounded border-gray-300 text-teal-600 transition focus:ring-2 focus:ring-teal-500/20"
                                {{ old('include_shipping') ? 'checked' : '' }} />
                            <label for="include_shipping" class="text-sm font-medium text-gray-700">
                                {{ __('invoice_create.include_shipping') }}
                            </label>
                        </div>
                        <div id="shipping-fields" class="space-y-2 {{ old('include_shipping') ? '' : 'hidden' }}">
                            <div>
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-900 mb-2">Shipping Address</h3>
                                <p class="text-xs text-gray-500 mb-2">Enter the shipping address details</p>
                            </div>
                            <textarea
                                id="shipping_address"
                                name="shipping_address"
                                rows="6"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm transition resize-none focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20"
                                placeholder="Street Address&#10;City&#10;State&#10;ZIP Code&#10;Country"
                            >{{ old('shipping_address') }}</textarea>
                            <x-input-error class="mt-1 text-xs" :messages="$errors->get('shipping_address')" />
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="space-y-4 border-t border-gray-200 pt-6" x-data="{ note: '{{ old('note') }}', max: 500 }">
                        <div class="flex items-center justify-between">
                            <label for="note" class="text-sm font-semibold uppercase tracking-wide text-gray-900">Additional Notes</label>
                            <span class="text-xs text-gray-400" x-text="note.length + ' / ' + max"></span>
                        </div>
                        <textarea id="note" name="note" x-model="note" maxlength="500" rows="3"
                            placeholder="Add additional details about this invoice..."
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm transition resize-none focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 placeholder:text-gray-400">{{ old('note') }}</textarea>
                        <x-input-error class="text-xs" :messages="$errors->get('note')" />
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center gap-4 border-t border-gray-200 pt-6">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-600 to-teal-700 px-6 py-2.5 font-semibold text-white shadow-lg transition hover:shadow-xl hover:from-teal-700 hover:to-teal-800 active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Generate Invoice
                        </button>
                        <a href="{{ route('invoices.index', ['locale' => app()->getLocale()]) }}" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-6 py-2.5 font-medium text-gray-700 transition hover:bg-gray-50">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script>
        window.invoiceI18n = {
            description: @json(__('invoice_create.description')),
            quantity: @json(__('invoice_create.quantity')),
            rate: @json(__('invoice_create.rate')),
            tax: @json(__('invoice_create.tax')),
            no_tax: @json(__('invoice_create.no_tax')),
            remove_item: @json(__('invoice_create.remove_item')),
            first_item_locked: @json(__('invoice_create.first_item_locked')),
        };
        window.taxEnabled = true;
        window.public_invoice = true;

        // Logo preview functionality
        const logoInput = document.getElementById('logo');
        const previewImage = document.getElementById('preview-image');
        const logoPreview = document.getElementById('logo-preview');
        const noLogoMessage = document.getElementById('no-logo-message');
        const removeLogoBtn = document.getElementById('remove-logo');

        logoInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImage.src = event.target.result;
                    logoPreview.classList.remove('hidden');
                    noLogoMessage.classList.add('hidden');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        removeLogoBtn.addEventListener('click', function() {
            logoInput.value = '';
            logoPreview.classList.add('hidden');
            noLogoMessage.classList.remove('hidden');
        });
    </script>
</x-layouts.invoice-layout>