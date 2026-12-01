<?php

namespace App\Http\Controllers;

use App\Helpers\CustomerDbHelper;
use App\Helpers\TenantConnectionHelper;
use App\Models\ClientMember;
use App\Models\LeapInvitation;
use App\Models\User;
use Artisan;
use Hash;
use Http;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Log;

class ClientMemberController extends Controller
{
    use CustomerDbHelper;
    use TenantConnectionHelper;

    /**
     * Display a listing of the resource.
     */
    public function index($locale)
    {
        // $crmConfig = $this->crmBaseConfig();
        $error = null;
        $user = Auth::user();
        $clients = [];
        if ($user->super_admin) {
            $clients = User::whereNot('id', $user->id)->paginate(20);

            return view('clients.admin', [
                'error' => $error,
                'clients' => $clients,
            ]);
        } else {
            $clients = ClientMember::with('user')->where('partner_id', $user->id)->paginate(10);

            return view('clients.index', [
                'error' => $error,
                'clients' => $clients,
            ]);
        }

    }

    public function login($locale, ClientMember $clientMember)
    {
        $user = Auth::user();
        if ($clientMember->partner_id !== $user->id) {
            abort(403);
        }

        session([
            'impersonator_id' => auth()->id(),
        ]);

        $targetUser = $clientMember->user;
        Auth::login($targetUser);
        $this->retrieveAccountTenantInfo($targetUser->tenant_id);

        return redirect(route('dashboard', ['locale' => app()->getLocale()], absolute: false));

    }

    public function admin_login($locale, User $targetUser)
    {
        $user = Auth::user();
        if (! $user->super_admin) {
            abort(403);
        }

        if ($targetUser->id === $user->id) {
            abort(403);
        }

        session([
            'impersonator_id' => auth()->id(),
        ]);

        Auth::login($targetUser);
        $this->retrieveAccountTenantInfo($targetUser->tenant_id);

        return redirect(route('dashboard', ['locale' => app()->getLocale()], absolute: false));

    }

    public function leave()
    {
        $originalId = session('impersonator_id');

        if (! $originalId) {
            abort(403);
        }

        session()->forget('impersonator_id');

        Auth::loginUsingId($originalId);
        $user = Auth::user();
        $this->retrieveAccountTenantInfo($user->tenant_id);

        return redirect(route('clients.index', ['locale' => app()->getLocale()]))->with('success', "Returned to partner's account");

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = $this->retrieveCountriesRegister();

        return view('clients.create', compact(['countries']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $locale)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'business_name' => ['required', 'string', 'max:255'],
            'business_address' => ['nullable', 'string', 'max:255'],
            'business_city' => ['nullable', 'string', 'max:255'],
            'business_state' => ['nullable', 'string', 'max:255'],
            'business_postal_code' => ['nullable', 'string', 'max:255'],
            'business_country' => ['nullable', 'string', 'max:255'],
            'business_phone' => ['nullable', 'string', 'max:255'],
            'identification' => ['nullable', 'string', 'max:255'],
            'country' => ['required', 'integer'],
            'company_logo' => ['nullable', 'image', 'max:2048'], // optional, max 2MB
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $validator = $this->userRegistrationValidator($request);

        if (! $validator['success']) {
            return back()->withErrors(['business_name' => $validator['msg']])->withInput();
        }

        $companyLogoPath = null;
        if ($request->hasFile('company_logo')) {
            $companyLogoPath = $request->file('company_logo')->store('company-logos', 'public');
        }
        $user = User::create([
            'name' => $request->name,
            'business_name' => $request->business_name,
            'business_address' => $request->business_address,
            'business_city' => $request->business_city,
            'business_state' => $request->business_state,
            'business_postal_code' => $request->business_postal_code,
            'business_country' => $request->business_country,
            'business_phone' => $request->business_phone,
            'email' => $request->email,
            'tenant_id' => $validator['tenant_id'] ?? null,
            'password' => Hash::make($request->password),
            'identification' => $request->identification,
            'company_logo' => $companyLogoPath ?? '',
            'country' => $request->country,
            'currencies' => [''],
            'is_admin' => false,
            'is_owner' => true,

        ]);

        event(new Registered($user));

        $partner = Auth::user();
        // Bypass if admin just normal user

        if (! $partner->super_admin) {
            ClientMember::updateOrCreate(
                [
                    'tenant_id' => $user->tenant_id,
                    'partner_id' => $partner->id,
                    'client_owner_id' => $user->id,
                ],
                ['metadata' => null, 'partnership_name' => null]
            );

            LeapInvitation::updateOrCreate([
                'partner_id' => auth()->id(),
                'invitee_id' => $user->id,
            ], [
                'email' => $user->email,
                'accepted' => 1,
            ]);
        }

        return redirect(route('clients.index', ['locale' => app()->getLocale()]))->with('success', 'Account Created');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClientMember $clientMember)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClientMember $clientMember)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClientMember $clientMember)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, ClientMember $clientMember)
    {
        //
        $user = Auth::user();
        if ($clientMember->partner_id !== $user->id) {
            abort(403);
        }

        $member = $clientMember->client_owner_id;
        $result = LeapInvitation::where('partner_id', $user->id)->where('invitee_id', $member)->delete();
        $clientMember->delete();

        return redirect(route('clients.index', ['locale' => app()->getLocale()]))->with('success', 'Account Removed');
    }

    private function userRegistrationValidator(Request $request)
    {
        return $this->createTenant($request->business_name);
    }
}
