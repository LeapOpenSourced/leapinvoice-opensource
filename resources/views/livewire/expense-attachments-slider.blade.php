<div class="fixed top-0 right-0 h-full w-96 bg-white shadow-lg z-50 transform transition-transform duration-300"
    :class="{ 'translate-x-0': @entangle('show'), 'translate-x-full': !@entangle('show') }">

    <div class="flex justify-between items-center p-4 border-b">
        <h3 class="font-bold text-lg">{{ __('expense.attachments') }}</h3>
        <button wire:click="close" class="text-gray-600 hover:text-gray-900">&times;</button>
    </div>

    <div class="p-4 overflow-y-auto h-full">
        @if (count($attachments))
            <div class="grid grid-cols-2 gap-4">
                @foreach ($attachments as $attachment)
                    <div class="relative border rounded-lg p-2 bg-gray-50">
                        @if (Str::startsWith($attachment->file_type, 'image'))
                            <img src="{{ route('expenses.attachments.show', $attachment->id) }}"
                                class="h-24 w-full object-cover rounded">
                        @else
                            <div class="h-24 flex items-center justify-center bg-gray-200 text-xs rounded">
                                PDF
                            </div>
                        @endif

                        <button wire:click="deleteAttachment({{ $attachment->id }})"
                            class="absolute top-1 right-1 text-xs bg-red-600 text-white px-2 rounded">
                            ✕
                        </button>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-sm mt-2">{{ __('expense.no_attachments') }}</p>
        @endif
    </div>
</div>
