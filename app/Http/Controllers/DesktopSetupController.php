<?php

namespace App\Http\Controllers;

use App\Desktop\DesktopMode;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * First-launch screen of the desktop app: work locally or connect to a
 * hosted instance. Reachable again from the app menu ("Switch mode…").
 */
class DesktopSetupController extends Controller
{
    public function show(DesktopMode $mode): View
    {
        return view('desktop.setup', [
            'currentMode' => $mode->mode(),
            'serverUrl' => $mode->serverUrl(),
            'hasAiKey' => (bool) $mode->aiKey(),
        ]);
    }

    public function store(Request $request, DesktopMode $mode): RedirectResponse
    {
        $data = $request->validate([
            'mode' => ['required', 'in:'.DesktopMode::LOCAL.','.DesktopMode::SERVER],
            'server_url' => ['required_if:mode,'.DesktopMode::SERVER, 'nullable', 'url:http,https', 'max:255'],
            'ai_key' => ['nullable', 'string', 'max:255'],
            'forget_ai_key' => ['nullable', 'boolean'],
        ]);

        if ($data['mode'] === DesktopMode::SERVER) {
            $url = rtrim($data['server_url'], '/');
            $this->assertReachable($url);
            $mode->useServer($url);

            return redirect()->away($url);
        }

        if (! empty($data['forget_ai_key'])) {
            $mode->forgetAiKey();
        }
        $mode->useLocal($data['ai_key'] ?? null);

        $locale = app()->getLocale();

        return User::query()->exists()
            ? redirect()->route('login', ['locale' => $locale])
            : redirect()->route('register', ['locale' => $locale]);
    }

    /**
     * Laravel apps answer GET /up when healthy; catch typos before the
     * window switches to a page that won't load.
     */
    private function assertReachable(string $url): void
    {
        try {
            $ok = Http::timeout(8)->get($url.'/up')->successful();
        } catch (\Throwable) {
            $ok = false;
        }

        if (! $ok) {
            throw ValidationException::withMessages([
                'server_url' => __("Couldn't reach :url. Check the address and your connection.", ['url' => $url]),
            ]);
        }
    }
}
