<?php

namespace App\Http\Controllers;

use App\Enums\InvitationType;
use App\Models\ClientMember;
use App\Models\LeapInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeapInvitationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return view('invitations.index');
    }

    public function client_requests()
    {
        return view('invitations.partner.recieved');
    }

    public function client_requests_decline(Request $request, $locale, LeapInvitation $invitation)
    {
        $user = Auth::user();
        if ($user->id !== $invitation->partner_id && $invitation->type !== InvitationType::PARTNER_REQUEST->value) {
            abort(403);
        }
        $invitation->delete();

        return redirect()->route('invitations.index')
            ->with('success', __('http_messages.invitation_declined'));

    }

    public function client_requests_accept(Request $request, $locale, LeapInvitation $invitation)
    {
        $user = Auth::user();
        if ($user->id !== $invitation->partner_id && $invitation->type !== InvitationType::PARTNER_REQUEST->value) {
            abort(403);
        }
        // Acccept all invitations from the same partner to avoid duplicates
        LeapInvitation::where('partner_id', $invitation->partner_id)->where('invitee_id', $invitation->invitee_id)->update(['accepted' => true]);

        ClientMember::updateOrCreate(
            [
                'tenant_id' => $user->tenant_id,
                'partner_id' => $invitation->partner_id,
                'client_owner_id' => $invitation->invitee_id,
            ],
            ['metadata' => null, 'partnership_name' => null]
        );

        return redirect()->route('invitations.index')
            ->with('success', __('http_messages.client_request_accepted'));

    }

    public function sent_invitations()
    {
        return view('invitations.sent');
    }

    public function accept(Request $request, $locale, LeapInvitation $invitation)
    {
        $user = Auth::user();
        if ($user->id !== $invitation->invitee_id) {
            abort(403);
        }
        // Acccept all invitations from the same partner to avoid duplicates
        LeapInvitation::where('partner_id', $invitation->partner_id)->where('invitee_id', $user->id)->update(['accepted' => true]);

        ClientMember::updateOrCreate(
            ['tenant_id' => $user->tenant_id,
                'partner_id' => $invitation->partner_id,
                'client_owner_id' => $user->id,
            ],
            ['metadata' => null, 'partnership_name' => null]);

        return redirect()->route('invitations.index')
            ->with('success', __('http_messages.invitation_accepted'));

    }

    public function decline(Request $request, $locale, LeapInvitation $invitation)
    {
        $user = Auth::user();
        if ($user->id !== $invitation->invitee_id) {
            abort(403);
        }
        $invitation->delete();

        return redirect()->route('invitations.index')
            ->with('success', __('http_messages.invitation_declined'));

    }

    public function remove(Request $request, $locale, LeapInvitation $invitation)
    {
        $user = Auth::user();
        if ($user->id !== $invitation->invitee_id && $invitation->type !== InvitationType::PARTNER_REQUEST->value) {
            abort(403);
        }
        $invitation->delete();

        return redirect()->route('invitations.partner.index')
            ->with('success', __('http_messages.invitation_removed'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(LeapInvitation $leapInvitation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LeapInvitation $leapInvitation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LeapInvitation $leapInvitation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LeapInvitation $leapInvitation)
    {
        //
    }
}
