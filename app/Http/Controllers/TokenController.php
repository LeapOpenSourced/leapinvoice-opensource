<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;

class TokenController extends Controller
{
    //
    public function regenerate(Request $request, $locale, ClientRepository $clients)
    {
        $user = $request->user();

        // Delete any previous OAuth applications for this user
        Client::where('user_id', $user->id)->delete();

        // Create a new confidential client
        $client = $clients->create(
            $user->id,
            'Claude Desktop',
            'https://claude.ai/api/mcp/auth_callback', // replace with your redirect URI
            null,
            false, // not personal access
            false, // not password grant
            true  // confidential client (has secret)
        );

        return back()->with([
            'client' => [
                'client_id' => $client->id,
                'client_secret' => $client->plainSecret,
            ],
            'status' => 'OAuth application created successfully.',
            'current_page' => 'mcp',
        ]);

    }
}
