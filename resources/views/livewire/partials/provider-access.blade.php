<div>


    <button wire:click="openShareInvoices" class="group flex items-center overflow-hidden
           h-10 w-10 hover:w-44
           rounded-xl
           bg-blue-600 text-white hover:bg-blue-700
           transition-all duration-300 ease-out shadow-sm hover:shadow-md">

        <!-- Icon -->
        <div class="flex items-center justify-center w-10 h-10 shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" />
            </svg>

        </div>

        <!-- Text -->
        <span class="whitespace-nowrap opacity-0 group-hover:opacity-100
                 translate-x-[-10px] group-hover:translate-x-0
                 transition-all duration-200 text-sm font-semibold pr-4">
            {{ __('invoice.share_invoices') }}
        </span>
    </button>


    <!-- Overlay -->
    @if ($showShareInvoices)

        <div class="fixed inset-0 z-50">

            <!-- Backdrop -->
            <div wire:click="closeShareInvoices" class="absolute inset-0 bg-black/40 backdrop-blur-sm">
            </div>

            <!-- Slider -->
            <div class="absolute right-0 top-0 h-full w-full max-w-xl bg-white shadow-2xl">

                <div class="h-full overflow-y-auto">

                    <livewire:email-link-live-wire />

                </div>

            </div>

        </div>

    @endif
</div>
