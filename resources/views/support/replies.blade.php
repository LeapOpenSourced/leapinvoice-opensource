<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4">
            <x-breadcrumbs :items="[
                ['label' => 'Dashboard', 'url' => route('dashboard', ['locale' => app()->getLocale()])],
                ['label' => 'Tickets', 'url' => route('profile.support.tickets', ['locale' => app()->getLocale()])],
                ['label' => $ticket->subject],
            ]" />
        </div>
    </x-slot>

    <div class="py-10" x-data="{
        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.messagesContainer;
                if (container) container.scrollTop = container.scrollHeight;
            });
        }
    }" x-init="scrollToBottom()">
        <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">

            {{-- ALERTS --}}
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @php
                $statusMap = [
                    1 => ['Open', 'bg-blue-100 text-blue-700 border-blue-200'],
                    2 => ['In Progress', 'bg-yellow-100 text-yellow-700 border-yellow-200'],
                    3 => ['Answered', 'bg-green-100 text-green-700 border-green-200'],
                    4 => ['On Hold', 'bg-orange-100 text-orange-700 border-orange-200'],
                    5 => ['Closed', 'bg-red-100 text-red-700 border-red-200'],
                ];

                [$statusLabel, $statusClass] = $statusMap[$ticket->status] ?? ['Unknown', 'bg-gray-100 text-gray-700'];
            @endphp

            {{-- MAIN CARD --}}
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border">

                {{-- HEADER --}}
                <div class="px-6 py-5 border-b bg-gradient-to-r from-teal-50 to-white">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <h1 class="text-2xl font-semibold text-gray-900">
                                    {{ $ticket->subject }}
                                </h1>

                                <span
                                    class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            @if (!empty($attachments) && count($attachments))
                                <div class="mt-4 flex flex-wrap gap-3">
                                    @foreach ($attachments as $file)
                                        <a href="{{ rtrim(config('app.perfex.url'), '/') }}/download/preview_image?path=uploads/ticket_attachments/{{ $ticket->ticketid }}/{{ urlencode($file->file_name) }}&type={{ urlencode($file->filetype) }}"
                                            target="_blank"
                                            class="flex items-center gap-2 px-3 py-2 rounded-lg border bg-white hover:bg-gray-50">

                                            📎
                                            <span class="text-sm text-gray-700 truncate max-w-[180px]">
                                                {{ $file->file_name }}
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <p class="mt-2 text-sm text-gray-500">
                                Ticket #{{ $ticket->ticketid }}
                                • Created {{ \Carbon\Carbon::parse($ticket->date)->format('M d, Y H:i') }}
                            </p>
                        </div>

                        <div class="text-sm text-gray-500">
                            {{ $replies->total() }} messages
                        </div>

                    </div>
                </div>

                {{-- ORIGINAL MESSAGE --}}
                <div class="px-6 py-5 bg-gray-50 border-b">
                    <p class="text-gray-700 whitespace-pre-line leading-relaxed">
                        {{ $ticket->message }}
                    </p>
                </div>

                {{-- CONVERSATION HEADER --}}
                <div class="px-6 py-4 border-b bg-white flex justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">Conversation</h2>
                    <span class="text-sm text-gray-500">{{ $replies->total() }} messages</span>
                </div>

                {{-- MESSAGES --}}
                <div x-ref="messagesContainer" class="p-6 space-y-5 max-h-[650px] overflow-y-auto bg-gray-50">

                    @forelse ($replies as $reply)
                        @php
                            $isAdmin = $reply->admin == 1;

                            $fileName = $reply->file_name ?? null;
                            $fileType = $reply->filetype ?? null;

                            $attachmentUrl = $fileName
                                ? rtrim(config('app.perfex.url'), '/') .
                                    '/download/preview_image?path=uploads/ticket_attachments/' .
                                    $ticket->ticketid .
                                    '/' .
                                    urlencode($fileName) .
                                    '&type=' .
                                    urlencode($fileType)
                                : null;

                            $isImage = $fileName && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $fileName);
                        @endphp

                        <div class="flex {{ $isAdmin ? 'justify-start' : 'justify-end' }}">

                            <div
                                class="max-w-[75%] lg:max-w-[60%] px-4 py-3 rounded-2xl shadow-sm text-sm
                {{ $isAdmin ? 'bg-white border text-gray-700' : 'bg-teal-600 text-white' }}">

                                {{-- MESSAGE TEXT --}}
                                @if (!empty($reply->message))
                                    <div
                                        class="break-words prose prose-sm max-w-none {{ $isAdmin ? '' : 'prose-invert' }}">
                                        {!! $reply->message !!}
                                    </div>
                                @endif

                                @if ($attachmentUrl)
                                    <div class="mt-3">

                                        @if ($isImage)
                                            <a href="{{ $attachmentUrl }}" target="_blank">
                                                <img src="{{ $attachmentUrl }}"
                                                    class="rounded-lg max-h-64 border object-cover">
                                            </a>
                                        @else
                                            <a href="{{ $attachmentUrl }}" target="_blank"
                                                class="flex items-center gap-2 rounded-lg border px-3 py-2 text-xs bg-white hover:bg-gray-50">
                                                📎
                                                <span class="truncate max-w-[180px]">
                                                    View Attachment
                                                </span>
                                            </a>
                                        @endif

                                    </div>
                                @endif

                                {{-- META --}}
                                <div class="mt-3 text-xs opacity-70 flex justify-between">
                                    <span>{{ \Carbon\Carbon::parse($reply->date)->format('M d, H:i') }}</span>
                                    <span>{{ $isAdmin ? 'Support' : 'You' }}</span>
                                </div>

                            </div>

                        </div>
                    @empty
                        <div class="text-center py-16 text-gray-500">
                            💬 No messages yet
                        </div>
                    @endforelse
                </div>

                {{-- REPLY BAR (INSIDE CARD — FIXED) --}}
                @if (!in_array($ticket->status, [4, 5]))
                    <div class="border-t bg-white p-4">

                        <form method="POST" enctype="multipart/form-data"
                            action="{{ route('profile.support.reply', ['ticket' => $ticket->ticketid, 'locale' => app()->getLocale()]) }}"
                            class="space-y-3">
                            @csrf

                            <div x-data="{ fileName: '' }" class="space-y-2">

                                <label
                                    class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-dashed px-4 py-2 text-sm">
                                    📎 Attach File

                                    <input type="file" name="attachment" class="hidden"
                                        @change="fileName = $event.target.files[0]?.name ?? ''">
                                </label>

                                <template x-if="fileName">
                                    <div
                                        class="inline-flex items-center gap-2 rounded-lg bg-teal-50 px-3 py-2 text-sm text-teal-700">
                                        {{ '📎' }} <span x-text="fileName"></span>
                                    </div>
                                </template>

                            </div>

                            <div class="flex gap-3">
                                <textarea name="message" rows="2" required
                                    class="flex-1 resize-none rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500"
                                    placeholder="Write your reply..."></textarea>

                                <button type="submit"
                                    class="self-end rounded-xl bg-teal-600 px-5 py-3 text-white hover:bg-teal-700">
                                    Send
                                </button>
                            </div>

                        </form>
                    </div>
                @else
                    <div class="border-t bg-gray-50 p-5 text-center">
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-gray-100 px-4 py-2 text-sm text-gray-600">
                            🔒 This ticket is {{ $statusLabel }} and no longer accepts replies.
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
