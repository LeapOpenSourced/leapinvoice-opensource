@props(['template'])

<div x-data="{ open: false, data: @json($template) }">

    <!-- Trigger Button -->
    <button @click="open = true" class="text-xs text-teal-600 hover:underline">
        Show Details
    </button>

    <!-- Modal -->
    <div x-show="open" x-cloak x-transition.opacity @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
        <!-- Backdrop -->
        <div @click="open = false" class="absolute inset-0"></div>

        <!-- Modal Box -->
        <div x-transition
            class="relative bg-white rounded-xl shadow-lg w-full max-w-md p-6 overflow-y-auto max-h-[80vh]">

            <h3 class="font-semibold text-lg mb-4" x-text="data.name + ' Details'"></h3>

            <div class="text-sm text-gray-700 space-y-4">

                <!-- Payment Modes -->
                <template x-if="data.payment_modes && data.payment_modes.length">
                    <div>
                        <span class="font-medium">Payment Modes:</span>
                        <ul class="mt-1 list-disc list-inside text-gray-600">
                            <template x-for="mode in data.payment_modes" :key="mode.name">
                                <li>
                                    <span class="font-medium" x-text="mode.name"></span>
                                    <span x-text="mode.description ? ' — ' + mode.description : ''"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>

                <!-- Expense Categories -->
                <template x-if="data.expense_categories && data.expense_categories.length">
                    <div>
                        <span class="font-medium">Expense Categories:</span>
                        <ul class="mt-1 list-disc list-inside text-gray-600">
                            <template x-for="cat in data.expense_categories" :key="cat.name">
                                <li>
                                    <span class="font-medium" x-text="cat.name"></span>
                                    <span x-text="cat.description ? ' — ' + cat.description : ''"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>

                <!-- Taxes -->
                <template x-if="data.taxes && data.taxes.length">
                    <div>
                        <span class="font-medium">Taxes:</span>
                        <ul class="mt-1 list-disc list-inside text-gray-600">
                            <template x-for="tax in data.taxes" :key="tax.name">
                                <li>
                                    <span class="font-medium" x-text="tax.name"></span>
                                    <span x-text="tax.rate ? ' — ' + tax.rate + '%' : ''"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>

            </div>

            <!-- Actions -->
            <div class="mt-6 flex justify-between items-center">
                <button @click="open = false"
                    class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                    Close
                </button>

                <button @click="$wire.applyTemplate(data.id); open = false"
                    class="px-4 py-2 rounded-lg bg-teal-50 text-teal-600 hover:bg-teal-100 transition">
                    Apply Template
                </button>
            </div>

            <!-- Notification -->
            @if (session()->has('success'))
                <div class="mt-3 p-3 bg-teal-100 text-teal-700 rounded transition">
                    {{ session('success') }}
                </div>
            @endif

        </div>
    </div>
</div>
