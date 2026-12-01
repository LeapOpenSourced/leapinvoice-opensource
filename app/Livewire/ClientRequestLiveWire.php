<?php

namespace App\Livewire;

use Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ClientRequestLiveWire extends Component
{
    use WithPagination;

    public function render()
    {
        $user = Auth::user();
        $invitations = $user->client_invitations()->paginate(15);

        return view('livewire.client-request-live-wire', ['invitations' => $invitations]);
    }
}
