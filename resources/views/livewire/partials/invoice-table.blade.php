{{-- ACTIONS (HOVER PANEL) --}}
<td class="px-4 py-2 text-center relative"
    x-data="{ open: false ,open_paid:false, openReverse:false,openDuplicate:false,openRecurring:false }"
    @click.outside="open = false" wire:key="actions-{{ $invoice->id }}" wire:ignore.self>

    <!-- Trigger Icon -->
    <button @click.stop="open = !open"
        class="mx-auto flex items-center justify-center
                                                                                                                           w-8 h-8 rounded-full
                                                                                                                           text-gray-400 hover:text-gray-600
                                                                                                                           hover:bg-gray-100
                                                                                                                           transition-all duration-200">

        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
            <path fill-rule="evenodd"
                d="M3 6a3 3 0 0 1 3-3h2.25a3 3 0 0 1 3 3v2.25a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V6Zm9.75 0a3 3 0 0 1 3-3H18a3 3 0 0 1 3 3v2.25a3 3 0 0 1-3 3h-2.25a3 3 0 0 1-3-3V6ZM3 15.75a3 3 0 0 1 3-3h2.25a3 3 0 0 1 3 3V18a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3v-2.25Zm9.75 0a3 3 0 0 1 3-3H18a3 3 0 0 1 3 3V18a3 3 0 0 1-3 3h-2.25a3 3 0 0 1-3-3v-2.25Z"
                clip-rule="evenodd" />
        </svg>

    </button>

    <!-- FULLSCREEN ACTION PANEL -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95" class="fixed inset-0 z-[9999] flex items-center justify-center"
        style="display:none">

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>

        <!-- Panel -->
        <div class="relative w-full max-w-2xl mx-4 bg-white rounded-2xl shadow-2xl p-4 sm:p-6">



            {{-- ACTION STACK --}}
            <div class="flex flex-col gap-2">

                {{-- IMPORTANT ACTIONS --}}
                <x-invoice-action :invoice="$invoice" :paymentmodes="$payment_modes"
                    :creditedinvoices="$credited_invoices" :navinvoices="$nav_invoices" />



            </div>

        </div>
    </div>
</td>