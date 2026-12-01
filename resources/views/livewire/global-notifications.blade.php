<div @if ($poll) wire:poll.5s="checkNotifications" @endif
     class="fixed bottom-5 right-5 z-[9999] space-y-3 pointer-events-none">

    @foreach($notifications as $index => $notification)

        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => {
                show = false;
                $wire.remove({{ $index }});
            }, 5000)"
            x-show="show"
            x-transition
            class="w-80 rounded-xl bg-white border border-gray-200 shadow-xl p-4"
        >

            <div class="flex items-start justify-between gap-3">

                <div>
                    <p class="text-sm font-semibold text-gray-900">
                        Bank Statement
                    </p>

                    <p class="text-sm text-gray-600 mt-1">
                        {{ $notification['message'] }}
                    </p>
                </div>

                <button
                    wire:click="remove({{ $index }})"
                    class="text-gray-400 hover:text-gray-700"
                >
                    ✕
                </button>

            </div>

        </div>

    @endforeach

</div>