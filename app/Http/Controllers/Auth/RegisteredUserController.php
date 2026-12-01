<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\CustomerDbHelper;
use App\Helpers\TenantConnectionHelper;
use App\Http\Controllers\Controller;
use App\Models\AnalyticsPageview;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    use CustomerDbHelper;
    use TenantConnectionHelper;

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $countries = $this->retrieveCountriesRegister();

        return view('auth.register', compact(['countries']));
    }

    public function create_partner(): View
    {
        $countries = $this->retrieveCountriesRegister();

        return view('auth.register-partner', compact(['countries']));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'account_type' => ['required', 'string', 'max:255'],

            'business_name' => ['nullable', 'string', 'max:255'],
            'business_address' => ['nullable', 'string', 'max:255'],
            'business_city' => ['nullable', 'string', 'max:255'],
            'business_state' => ['nullable', 'string', 'max:255'],
            'business_postal_code' => ['nullable', 'string', 'max:255'],
            'business_country' => ['nullable', 'string', 'max:255'],
            'business_phone' => ['nullable', 'string', 'max:255'],
            'identification' => ['nullable  ', 'string', 'max:255'],
            'country' => ['required', 'integer'],
            'promo' => ['nullable', 'string', 'max:255'],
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

        $partner = $request->account_type == 'partner';

        $valid_promos = ['PRO1USD3MO', 'LIFETIME99']; // Example valid promo codes

        $promo = $request->promo ?? null;
        if ($promo && !in_array($promo, $valid_promos)) {
            $promo = null;
        }

        $user = User::create([
            'name' => $request->name,
            'business_name' => $request->business_name ?? $request->name,
            'business_address' => $request->business_address,
            'business_city' => $request->business_city,
            'business_state' => $request->business_state,
            'business_postal_code' => $request->business_postal_code,
            'business_country' => $request->business_country,
            'business_phone' => $request->business_phone,
            'email' => $request->email,
            'is_partner' => $partner ?? false,
            'tenant_id' => $validator['tenant_id'] ?? null,
            'password' => Hash::make($request->password),
            'identification' => $request->identification,
            'company_logo' => $companyLogoPath ?? '',
            'country' => $request->country,
            'promo' => $promo,
            'currencies' => [''],
            'is_admin' => false,
            'is_owner' => true,

        ]);

        event(new Registered($user));

        AnalyticsPageview::recordFunnelStage($request, 'registered', $user->id);

        Auth::login($user);

        $user = Auth::user();

        $this->retrieveAccountTenantInfo($user->tenant_id);

        return redirect(route('dashboard', ['locale' => app()->getLocale()], absolute: false));
    }

    private function userRegistrationValidator(Request $request)
    {
        return $this->createTenant($request->business_name ?? $request->name);
    }
}
