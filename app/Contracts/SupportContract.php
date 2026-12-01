<?php

namespace App\Contracts;

use Illuminate\Http\Request;

interface SupportContract
{
    //

    public function customerSupportSend(array $data, Request $request, $isAdmin = false);

    public function customerSupportTickets(string $email, $isAdmin = false);

    public function customerTicketReplies(string $email, int $ticketId, $isAdmin = false);

    public function customerReplyTicket(string $email, int $ticketId, string $message, Request $request, $isAdmin = false);

    public function customerTicketDetails(string $email, int $ticketId, $isAdmin = false);

    public function customerTicketRemove(int $ticketId, $isAdmin = false);

    public function customerTicketGroups();

    public function customerTicketUpdate(int $ticketId, $isAdmin, $status);
}
