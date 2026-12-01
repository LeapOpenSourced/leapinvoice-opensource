<?php

namespace App\Livewire;

use Auth;
use Livewire\Component;
use Livewire\WithPagination;

class InvitationLiveWire extends Component
{
    use WithPagination;

    public function render()
    {
        $user = Auth::user();
        $invitations = $user->access_invitations()->paginate(15);

        return view('livewire.invitation-live-wire', ['invitations' => $invitations]);
    }

    public function remove($invitation) {}
}
