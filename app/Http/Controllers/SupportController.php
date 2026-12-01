<?php

namespace App\Http\Controllers;

use App\Contracts\SupportContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    //
    public SupportContract $supportService;

    public function __construct(SupportContract $SupportContract)
    {
        $this->supportService = $SupportContract;
    }

    public function customer_tickets(Request $request, $locale)
    {
        $user = Auth::user();

        if ($user->super_admin) {
            $result = $this->supportService->customerTicketGroups();
            $groups = $result['groups'] ?? [];
            $tickets = $result['tickets'] ?? [];

            return view('support.admin-index', compact(['tickets', 'groups']));

        }
        $tickets = $this->supportService->customerSupportTickets($user->email, $user->super_admin);

        return view('support.index', compact('tickets'));
    }

    public function ticket(Request $request, $locale, $ticket)
    {
        $user = Auth::user();

        $replies = $this->supportService->customerTicketReplies($user->email, $ticket, $user->super_admin);
        $result = $this->supportService->customerTicketDetails($user->email, $ticket, $user->super_admin);
        $ticket = $result['ticket'];
        $attachments = $result['attachments'];

        return view('support.replies', compact(['replies', 'ticket', 'attachments']));
    }

    public function ticket_reply(Request $request, $locale, $ticket)
    {
        $user = Auth::user();

        $request->validate([
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:1024',

        ]);

        $result = $this->supportService->customerReplyTicket($user->email, $ticket, $request->message, $request, $user->super_admin);

        if ($result['success'] === false) {
            return back()->with('error', $result['message'] ?? 'Error Occured');

        }

        return back()->with('success', 'Reply sent successfully!');
    }

    public function remove_ticket(Request $request, $locale, $ticket)
    {
        $user = Auth::user();

        if (! $user->super_admin) {
            abort(403);
        }

        $result = $this->supportService->customerTicketRemove($ticket, $user->super_admin);
        if ($result['success'] === false) {
            return back()->with('error', $result['message'] ?? 'Error Occured');

        }

        return redirect()->route('profile.support.tickets', ['locale' => $locale])->with('success', $result['message']);
    }

    public function update_ticket(Request $request, $locale, $ticket)
    {
        $user = Auth::user();

        if (! $user->super_admin) {
            abort(403);
        }

        $result = $this->supportService->customerTicketUpdate($ticket, $user->super_admin, $request->status ?? 0);

        return redirect()->route('profile.support.tickets', ['locale' => $locale]);
    }
}
