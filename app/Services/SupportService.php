<?php

namespace App\Services;

use App\Contracts\SupportContract;
use App\Helpers\DbHelper;
use Http;
use Illuminate\Http\Request;
use Log;

class SupportService implements SupportContract
{
    use DbHelper;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function customerSupportSend(array $data, Request $request, $isAdmin = false)
    {
        $perfexUrl = config('app.perfex.url');
        $token = config('app.perfex.token');

        try {
            $http = Http::timeout(30)
                ->withHeaders([
                    'authtoken' => $token,
                    'Accept' => 'application/json',
                ]);

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');

                $http = $http->attach(
                    'attachments[]',
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                );
            }

            if ($isAdmin) {
                $data = array_merge(
                    $data,
                    $isAdmin ? ['admin' => true] : []
                );
            }

            $response = $http->post($perfexUrl.'/api/tickets', $data);

            $responseData = $response->json();
            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $responseData,
                    'message' => $responseData['message'] ?? 'Ticket created successfully',
                ];
            }

            return [
                'success' => false,
                'message' => $responseData['message'] ?? 'Failed to create ticket',
                'status' => $response->status(),
                'response' => $responseData,
            ];

        } catch (\Throwable $e) {
            Log::error('Perfex API call failed', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'System error occurred while sending ticket.',
            ];
        }
    }

    public function customerSupportTickets(string $email, $isAdmin = false)
    {
        $db = $this->connectToPerfexDatabase();

        if ($isAdmin) {
            return $db->table('tbltickets as t')
                ->select('t.*')
                ->selectRaw('EXISTS (
            SELECT 1
            FROM tblticket_attachments a
            WHERE a.ticketid = t.ticketid
        ) as has_attachment')
                ->orderByDesc('t.ticketid')
                ->groupBy('t.email')
                ->get();
        }

        return $db->table('tbltickets as t')
            ->select('t.*')
            ->selectRaw('EXISTS (
            SELECT 1
            FROM tblticket_attachments a
            WHERE a.ticketid = t.ticketid
        ) as has_attachment')
            ->where('t.email', $email)
            ->orderByDesc('t.ticketid')
            ->paginate(20);
    }

    public function customerTicketReplies(string $email, int $ticketId, $isAdmin = false)
    {
        $db = $this->connectToPerfexDatabase();

        $ticket = $db->table('tbltickets')
            ->where('email', $email)
            ->where('ticketid', $ticketId)
            ->first();

        if ($isAdmin) {
            $ticket = $db->table('tbltickets')
                ->where('ticketid', $ticketId)
                ->first();
        }

        if (! $ticket) {
            abort(404);
        }

        $replies = $db->table('tblticket_replies as tr')
            ->leftJoin('tblticket_attachments as ta', 'tr.id', '=', 'ta.replyid')
            ->where('tr.ticketid', $ticket->ticketid)
            ->orderBy('tr.date', 'asc')
            ->paginate(10);

        return $replies;

    }

    public function customerTicketGroups()
    {
        $db = $this->connectToPerfexDatabase();

        $groups = $db->table('tbltickets')
            ->selectRaw('
            email,
            COUNT(*) as ticket_count,
            MAX(ticketid) as latest_ticketid
        ')
            ->groupBy('email')
            ->orderByDesc('latest_ticketid')
            ->paginate(20);

        $emails = $groups->pluck('email')->filter()->values();

        $tickets = collect();

        if ($emails->isNotEmpty()) {
            $tickets = $db->table('tbltickets')
                ->select('tbltickets.*')
                ->selectRaw('EXISTS (
                SELECT 1 FROM tblticket_attachments a
                WHERE a.ticketid = tbltickets.ticketid
            ) as has_attachment')
                ->whereIn('email', $emails)
                ->orderByDesc('ticketid')
                ->get()
                ->groupBy('email');
        }

        return [
            'groups' => $groups,
            'tickets' => $tickets,
        ];
    }

    public function customerTicketDetails(string $email, int $ticketId, $isAdmin = false)
    {
        $db = $this->connectToPerfexDatabase();

        $ticket = $db->table('tbltickets')
            ->where('email', $email)
            ->where('ticketid', $ticketId)
            ->first();

        if ($isAdmin) {
            $ticket = $db->table('tbltickets')
                ->where('ticketid', $ticketId)
                ->first();
        }

        if (! $ticket) {
            abort(404);
        }
        $attachments = $db->table('tblticket_attachments')
            ->where('ticketid', $ticketId)
            ->whereNull('replyid')
            ->get();

        return [
            'ticket' => $ticket,
            'attachments' => $attachments,
        ];
    }

    public function customerReplyTicket(string $email, int $ticketId, string $message, Request $request, $isAdmin = false): array
    {
        $db = $this->connectToPerfexDatabase();

        if ($isAdmin) {
            $ticket = $db->table('tbltickets')
                ->where('ticketid', $ticketId)
                ->first();
        } else {
            $ticket = $db->table('tbltickets')
                ->where('email', $email)
                ->where('ticketid', $ticketId)
                ->first();
        }

        if (! $ticket) {
            return [
                'success' => false,
                'message' => 'Ticket not found.',
            ];
        }

        $perfexUrl = config('app.perfex.url');
        $token = config('app.perfex.token');

        try {
            $http = Http::timeout(30)
                ->withHeaders([
                    'authtoken' => $token,
                    'Accept' => 'application/json',
                ]);

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');

                $http = $http->attach(
                    'attachments[]',
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                );
            }

            $data = [
                'ticketid' => $ticket->ticketid,
                'userid' => 0,
                'email' => $email,
                'contactid' => 0,
                'date' => now(),
                'message' => $message,
            ];

            if ($isAdmin) {
                $data = array_merge(
                    $data,
                    $isAdmin ? ['admin' => true] : []
                );
            }

            $response = $http->post($perfexUrl.'/api/tickets/reply/'.$ticketId, $data);

            $responseData = $response->json();
            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $responseData,
                    'message' => $responseData['message'] ?? 'Ticket created successfully',
                ];
            }

            return [
                'success' => false,
                'message' => $responseData['message'] ?? 'Failed to create ticket',
                'status' => $response->status(),
                'response' => $responseData,
            ];

        } catch (\Throwable $e) {
            Log::error('Perfex API call failed', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'System error occurred while sending ticket.',
            ];
        }

    }

    public function customerTicketRemove(int $ticketId, $isAdmin = false)
    {
        $perfexUrl = config('app.perfex.url');
        $token = config('app.perfex.token');

        try {
            $http = Http::timeout(30)
                ->withHeaders([
                    'authtoken' => $token,
                    'Accept' => 'application/json',
                ]);

            $response = $http->delete($perfexUrl.'/api/delete/tickets/'.$ticketId, []);

            $responseData = $response->json();
            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $responseData,
                    'message' => $responseData['message'] ?? 'Ticket removed successfully',
                ];
            }

            return [
                'success' => false,
                'message' => $responseData['message'] ?? 'Ticket remove failed',
                'status' => $response->status(),
                'response' => $responseData,
            ];

        } catch (\Throwable $e) {
            Log::error('Perfex API call failed', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'System error occurred while sending ticket.',
            ];
        }
    }

    public function customerTicketUpdate(int $ticketId, $isAdmin, $status)
    {
        $db = $this->connectToPerfexDatabase();

        $db->table('tbltickets')
            ->where('ticketid', $ticketId)
            ->update([
                'status' => $status,
            ]);

    }
}
