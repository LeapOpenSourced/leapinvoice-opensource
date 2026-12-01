<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4">
            <x-breadcrumbs :items="[
                ['label' => 'Dashboard', 'url' => route('dashboard', ['locale' => app()->getLocale()])],
                ['label' => 'Tickets'],
            ]" />
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <a href="{{ route('profile.support.form', ['locale' => app()->getLocale()]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-gray-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm
                      hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-600 focus:ring-offset-2 transition mb-5">
                Submit a Ticket
            </a>

            <div class="overflow-hidden rounded-xl bg-white shadow-lg">

                {{-- HEADER --}}
                <div class="border-b px-6 py-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">
                        My Tickets
                    </h2>

                    <span class="text-sm text-gray-500">
                        {{ $tickets->total() }} total
                    </span>
                </div>

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">

                        <thead
                            class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3">Subject</th>
                                <th class="px-6 py-3">Message</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Last Reply</th>
                                <th class="px-6 py-3">Created</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">

                            @forelse ($tickets as $ticket)
                                <tr class="hover:bg-gray-50 transition">

                                    {{-- SUBJECT --}}
                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        <div class="flex items-center gap-2">

                                            <a href="{{ route('profile.support.show-ticket', ['ticket' => $ticket->ticketid, 'locale' => app()->getLocale()]) }}"
                                                class="hover:text-teal-600 hover:underline transition">
                                                {{ $ticket->subject }}
                                            </a>

                                            {{-- ATTACHMENT BADGE --}}
                                            @if (!empty($ticket->has_attachment))
                                                <span
                                                    class="inline-flex items-center gap-1 text-[11px] font-semibold px-2 py-0.5 rounded-full bg-teal-50 text-teal-700 border border-teal-100">
                                                    📎 Attachment
                                                </span>
                                            @endif

                                        </div>
                                    </td>
                                    {{-- MESSAGE PREVIEW --}}
                                    <td class="px-6 py-4 text-gray-600 max-w-xs truncate">
                                        {{ \Illuminate\Support\Str::limit($ticket->message, 60) }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-6 py-4">
                                        @php
                                            $statusMap = [
                                                1 => ['Open', 'bg-blue-100 text-blue-700'],
                                                2 => ['In Progress', 'bg-yellow-100 text-yellow-700'],
                                                3 => ['Answered', 'bg-green-100 text-green-700'],
                                                4 => ['On Hold', 'bg-gray-100 text-gray-700'],
                                                5 => ['Closed', 'bg-red-100 text-red-700'],
                                            ];

                                            [$label, $class] = $statusMap[$ticket->status] ?? [
                                                'Unknown',
                                                'bg-gray-100 text-gray-600',
                                            ];
                                        @endphp

                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $class }}">
                                            {{ $label }}
                                        </span>
                                    </td>

                                    {{-- LAST REPLY --}}
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $ticket->lastreply ?? '-' }}
                                    </td>

                                    {{-- DATE --}}
                                    <td class="px-6 py-4 text-gray-500">
                                        {{ \Carbon\Carbon::parse($ticket->date)->format('M d, Y') }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                        No tickets found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="px-6 py-4 border-t bg-gray-50">
                    {{ $tickets->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
