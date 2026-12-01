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
            <div class="overflow-hidden rounded-xl bg-white shadow-lg">

                {{-- HEADER --}}
                <div class="border-b px-6 py-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Customer Tickets
                    </h2>
                </div>

            

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    {{-- GROUPED TICKETS (ADMIN INBOX STYLE) --}}
                    <div class="divide-y divide-gray-200">

                        @forelse ($groups as $group)

                            @php
                                $emailTickets = $tickets[$group->email] ?? collect();
                            @endphp

                            <div x-data="{ open: false }" class="bg-white">

                                {{-- EMAIL ROW --}}
                                <button @click="open = !open"
                                    class="w-full flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition">
                                    <div class="text-left">
                                        <div class="font-semibold text-gray-900">
                                            {{ $group->email }}
                                        </div>

                                        <div class="text-sm text-gray-500">
                                            {{ $group->ticket_count }} tickets
                                        </div>
                                    </div>

                                    <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open }"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                {{-- TICKETS INSIDE EMAIL --}}
                                <div x-show="open" x-collapse class="border-t bg-gray-50">

                                    <table class="min-w-full text-sm">
                                        <thead class="bg-gray-100 text-xs text-gray-500 uppercase">
                                            <tr>
                                                <th class="px-6 py-3 text-left">Subject</th>
                                                <th class="px-6 py-3 text-left">Message</th>
                                                <th class="px-6 py-3 text-left">Status</th>
                                                <th class="px-6 py-3 text-left">Last Reply</th>
                                                <th class="px-6 py-3 text-left">Created</th>
                                                <th class="px-6 py-3 text-left">Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-gray-200 bg-white">

                                            @forelse ($emailTickets as $ticket)
                                                <tr class="hover:bg-gray-50">

                                                    {{-- SUBJECT --}}
                                                    <td class="px-6 py-4 font-medium text-gray-900">
                                                        <div class="flex items-center gap-2">

                                                            <a href="{{ route('profile.support.show-ticket', [
                                                                'ticket' => $ticket->ticketid,
                                                                'locale' => app()->getLocale(),
                                                            ]) }}"
                                                                class="hover:text-teal-600 hover:underline transition">

                                                                {{ $ticket->subject }}

                                                            </a>

                                                            @if (!empty($ticket->has_attachment))
                                                                <span
                                                                    class="text-[11px] px-2 py-0.5 rounded bg-teal-50 text-teal-700 border border-teal-100">
                                                                    📎
                                                                </span>
                                                            @endif

                                                        </div>
                                                    </td>

                                                    {{-- MESSAGE --}}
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

                                                        <span
                                                            class="px-2 py-1 text-xs rounded-full font-semibold {{ $class }}">
                                                            {{ $label }}
                                                        </span>
                                                    </td>

                                                    {{-- LAST REPLY --}}
                                                    <td class="px-6 py-4 text-gray-600">
                                                        {{ $ticket->lastreply ?? '-' }}
                                                    </td>

                                                    {{-- CREATED --}}
                                                    <td class="px-6 py-4 text-gray-500">
                                                        {{ \Carbon\Carbon::parse($ticket->date)->format('M d, Y') }}
                                                    </td>
                                                    <td class="px-6 py-4 text-gray-600">

                                                        <div class="flex items-center gap-3">

                                                            {{-- STATUS UPDATE --}}
                                                            <form method="POST" action="{{ route('admin.support.update-status', ['locale' => app()->getLocale()
                                                            ,'ticket' => $ticket->ticketid]) }}">
                                                                @csrf
                                                                @method('PATCH')

                                                                <select name="status" onchange="this.form.submit()"
                                                                    class="text-xs border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-teal-500">
                                                                    <option value="1" @selected($ticket->status == 1)>
                                                                        Open</option>
                                                                    <option value="2" @selected($ticket->status == 2)>
                                                                        In Progress</option>
                                                                    <option value="3" @selected($ticket->status == 3)>
                                                                        Answered</option>
                                                                    <option value="4" @selected($ticket->status == 4)>
                                                                        On Hold</option>
                                                                    <option value="5" @selected($ticket->status == 5)>
                                                                        Closed</option>
                                                                </select>
                                                            </form>

                                                            {{-- DELETE --}}
                                                            <form method="POST"
                                                                action="{{ route('admin.support.delete', ['locale' => app()->getLocale(), 'ticket' => $ticket->ticketid]) }}"
                                                                onsubmit="return confirm('Are you sure you want to delete this ticket?')">

                                                                @csrf
                                                                @method('DELETE')

                                                                <button type="submit"
                                                                    class="text-red-600 hover:text-red-800 text-xs font-semibold">
                                                                    Delete
                                                                </button>

                                                            </form>

                                                        </div>

                                                    </td>

                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                                        No tickets for this email.
                                                    </td>
                                                </tr>
                                            @endforelse

                                        </tbody>
                                    </table>

                                </div>
                            </div>

                        @empty
                            <div class="p-10 text-center text-gray-500">
                                No tickets found.
                            </div>
                        @endforelse

                    </div>
                </div>

                {{-- PAGINATION --}}
                <div class="px-6 py-4 border-t bg-gray-50">
                    {{ $groups->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
