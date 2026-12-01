<?php

namespace App\Http\Controllers;

use App\Contracts\InvoiceContract;
use App\Contracts\NavContract;
use App\Contracts\SupportContract;
use App\Helpers\CustomerDbHelper;
use App\Helpers\DashboardDbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Helpers\TenantConnectionHelper;
use App\Helpers\TaxDbHelper;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ClientMember;
use App\Models\LeapInvitation;
use App\Models\NavAccount;
use App\Models\User;
use App\Services\EconomicService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Laravel\Passport\Client;
use RateLimiter;

class ProfileController extends Controller
{
    use CustomerDbHelper;
    use DashboardDbHelper;
    use ExpenseDbHelper;
    use TenantConnectionHelper;
    use TaxDbHelper;

    public NavContract $navService;

    public SupportContract $supportService;

    public InvoiceContract $invoiceService;

    public function __construct(NavContract $navContract, SupportContract $SupportContract, InvoiceContract $invoiceContract)
    {
        $this->navService = $navContract;
        $this->supportService = $SupportContract;
        $this->invoiceService = $invoiceContract;
    }

    public function edit(Request $request, $locale): View
    {
        $currencies = $this->getCurrencies();
        $countries = $this->retrieveCountriesRegister();
        $companyUsers = User::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->orderBy('created_at')
            ->get();

        $user = Auth::user();

        $members = ClientMember::with('partner')->where('client_owner_id', $user->id)->get();

        $economicJournals = [];
        $economicAccounts = [];
        if ($user->hasEconomic()) {
            try {
                $service = EconomicService::fromUser($user);
                $journalResp = $service->getJournals();
                if ($journalResp->successful()) {
                    $economicJournals = $journalResp->json('collection') ?? [];
                }
                $accountResp = $service->getAccounts();
                if ($accountResp->successful()) {
                    $economicAccounts = $accountResp->json('collection') ?? [];
                }
            } catch (\Throwable) {
                // degrade silently — user can still view settings
            }
        }

        $oauthClient = Client::where('user_id', $user->id)->first();

        $taxes = $this->getTaxes(100, true);
        $categories = $this->retrieveExpensesCategories(false, 0);

        return view('profile.edit', [
            'user' => $request->user(),
            'currencies' => $currencies,
            'countries' => $countries,
            'companyUsers' => $companyUsers,
            'members' => $members,
            'oauthClient' => $oauthClient,
            'economicJournals' => $economicJournals,
            'economicAccounts' => $economicAccounts,
            'options' => $this->invoiceService->getOptions($user),
            'hasToken' => $user->tokens()->exists(),
            'taxes' => $taxes,
            'categories' => $categories,
            'payment_modes' => $this->getPaymentModes(),
        ]);
    }

    public function storeCompanyUser(Request $request, $locale): RedirectResponse
    {
        $currentUser = $request->user();

        if (! $currentUser->tenant_id) {
            return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
                ->withErrors([
                    'team_email' => __('http_messages.company_account_required'),
                ], 'companyUserCreation');
        }

        $request->validateWithBag('companyUserCreation', [
            'team_name' => ['required', 'string', 'max:255'],
            'team_email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'team_password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::create([
            'name' => $request->string('team_name')->toString(),
            'email' => $request->string('team_email')->toString(),
            'password' => $request->string('team_password')->toString(),
            'tenant_id' => $currentUser->tenant_id,
            'business_name' => $currentUser->business_name,
            'business_address' => $currentUser->business_address,
            'business_city' => $currentUser->business_city,
            'business_state' => $currentUser->business_state,
            'business_postal_code' => $currentUser->business_postal_code,
            'business_country' => $currentUser->business_country,
            'business_phone' => $currentUser->business_phone,
            'default_currency' => $currentUser->default_currency,
            'onboarding_completed' => 0,
            'identification' => $currentUser->identification,
            'company_logo' => $currentUser->company_logo,
            'currencies' => $currentUser->currencies ?: [''],
            'is_admin' => false,
            'is_owner' => false,
            'country' => $currentUser->country,
            'email_verified_at' => now(),
            'slug' => $currentUser->slug,
        ]);

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
            ->with('status', 'company-user-created');
    }

    public function destroyCompanyUser(Request $request, $locale, User $member): RedirectResponse
    {
        $currentUser = $request->user();

        if (! $this->canManageCompanyUsers($currentUser)) {
            return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
                ->withErrors([
                    'company_users' => __('profile.owner_only_action_error'),
                ], 'companyUserActions');
        }

        if ((int) $member->tenant_id !== (int) $currentUser->tenant_id) {
            abort(404);
        }

        if ($member->id === $currentUser->id) {
            return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
                ->withErrors([
                    'company_users' => __('profile.cannot_delete_yourself_error'),
                ], 'companyUserActions');
        }

        if ($member->is_owner) {
            return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
                ->withErrors([
                    'company_users' => __('profile.cannot_delete_owner_error'),
                ], 'companyUserActions');
        }

        $member->delete();

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
            ->with('status', 'company-user-deleted');
    }

    public function transferCompanyOwnership(Request $request, $locale, User $member): RedirectResponse
    {
        $currentUser = $request->user();

        if (! $this->canManageCompanyUsers($currentUser)) {
            return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
                ->withErrors([
                    'company_users' => __('profile.owner_only_action_error'),
                ], 'companyUserActions');
        }

        if ((int) $member->tenant_id !== (int) $currentUser->tenant_id) {
            abort(404);
        }

        if ($member->id === $currentUser->id) {
            return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
                ->withErrors([
                    'company_users' => __('profile.cannot_transfer_to_yourself_error'),
                ], 'companyUserActions');
        }

        DB::transaction(function () use ($currentUser, $member) {
            $currentUser->forceFill(['is_owner' => false])->save();
            $member->forceFill([
                'is_owner' => true,
                'is_admin' => false,
            ])->save();
        });

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
            ->with('status', 'company-ownership-transferred');
    }

    public function nav_update(Request $request, $locale)
    {
        $validated = $request->validate([
            'nav_login' => 'required|string',
            'nav_password' => 'required|string',
            'nav_tax' => 'required|string',
            'nav_sign_key' => 'required|string',
            'nav_ex_key' => 'required|string',
        ]);

        $user = Auth::user();

        // Test NAV credentials only
        $isValid = $this->navService->testConnection($validated);
        if (! $isValid) {
            return back()
                ->withErrors([
                    'nav_credentials' => __('profile.nav_credential_error'),
                ])
                ->withInput();
        }

        NavAccount::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nav_login' => $validated['nav_login'],
                'nav_password' => $validated['nav_password'],
                'nav_tax' => $validated['nav_tax'],
                'nav_sign_key' => $validated['nav_sign_key'],
                'nav_ex_key' => $validated['nav_ex_key'],
            ]
        );

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])->with('status', 'nav-updated');
    }

    public function vat_update(Request $request, $locale)
    {
        $user = Auth::user();
        $user->tax_on = $request->tax_on ? 1 : 0;
        $user->save();

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
            ->with('status', 'VAT settings updated')
            ->with('current_page', 'tax');
    }

    public function onboard_done(Request $request, $locale)
    {
        $user = Auth::user();

        $user->onboarding_completed = 1;
        $user->save();

        return redirect()->route('dashboard', ['locale' => app()->getLocale()]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request, $locale): RedirectResponse
    {
        $data = $request->safe()->except('email');

        $request->user()->fill($data);
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])->with('status', 'Profile Updated')->with('current_page', 'profile');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request, $locale): RedirectResponse
    {
        $originalId = session('impersonator_id');

        if (! $originalId) {
            $request->validateWithBag('userDeletion', [
                'password' => ['required', 'current_password'],
            ]);
        }

        $user = $request->user();
        $tenantId = $user->tenant_id;
        $user->member()->delete();
        $user->partner()->delete();
        $user->access_invitations()->delete();
        $user->partner_invitations()->delete();
        $user->client_invitations()->delete();
        $user->delete();

        if (! User::where('tenant_id', $tenantId)->exists()) {
            $this->removeAccount($tenantId);
        }

        if (! $originalId) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return Redirect::to('/');
        } else {
            Auth::loginUsingId($originalId);
            $user = Auth::user();
            $this->retrieveAccountTenantInfo($user->tenant_id);

            return redirect(route('clients.index', ['locale' => app()->getLocale()]))->with('success', "Returned to partner's account");
        }
    }

    public function economic_connect(Request $request, $locale): RedirectResponse
    {
        $callbackUrl = route('profile.economic.callback', ['locale' => $locale]);
        $publicToken = config('services.economic.public_token');

        return redirect(
            'https://secure.e-conomic.com/secure/api1/requestaccess.aspx'
            .'?appPublicToken='.urlencode($publicToken)
            .'&redirectUrl='.urlencode($callbackUrl)
        );
    }

    public function economic_callback(Request $request, $locale): RedirectResponse
    {
        $token = $request->query('token');

        if (! $token) {
            return Redirect::route('profile.edit', ['locale' => $locale])
                ->withErrors(['economic_credentials' => __('profile.economic_credential_error')]);
        }

        $service = new EconomicService(config('services.economic.app_secret_token'), $token);
        if (! $service->testConnection()) {
            return Redirect::route('profile.edit', ['locale' => $locale])
                ->withErrors(['economic_credentials' => __('profile.economic_credential_error')]);
        }

        $user = Auth::user();
        $user->economic_agreement_grant_token = $token;
        $user->save();

        try {
            $this->syncExpenseCategoriesFromEconomic($service);
        } catch (\Throwable) {
            // degrade — categories can be synced manually later
        }

        return Redirect::route('profile.edit', ['locale' => $locale])
            ->with('status', 'economic-connected');
    }

    public function economic_disconnect(Request $request, $locale): RedirectResponse
    {
        $user = Auth::user();
        $user->economic_agreement_grant_token = null;
        $user->save();

        return Redirect::route('profile.edit', ['locale' => $locale])
            ->with('status', 'economic-disconnected');
    }

    public function economic_expense_update(Request $request, $locale)
    {
        $validated = $request->validate([
            'economic_expense_journal_number' => ['required', 'integer', 'min:1'],
            'economic_expense_contra_account' => ['required', 'integer', 'min:1'],
        ]);

        $user = Auth::user();
        $user->economic_expense_journal_number = $validated['economic_expense_journal_number'];
        $user->economic_expense_contra_account = $validated['economic_expense_contra_account'];
        $user->save();

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])->with('status', 'economic-expense-updated');
    }

    public function toggle_partner(Request $request, $locale)
    {

        $user = auth()->user();
        if (! $user->is_admin) {
            abort(403);
        }

        $user->update([
            'is_partner' => $request->is_partner ? 1 : 0,
        ]);

        return back()->with('success', 'partner-updated');
    }

    public function toggle_tax(Request $request, $locale)
    {

        $user = auth()->user();

        $user->update([
            'tax_on' => $request->tax_on ? 1 : 0,
        ]);

        return back()->with('success', 'Tax feature enabled');
    }

    public function reset(Request $request, $locale)
    {
        $request->validateWithBag('accountReset', [
            'password' => ['required', 'current_password'],
        ]);

        $user = Auth::user();
        $this->clearCustomerData($user);
        $user->onboarding_completed = 0;
        $user->currencies = [];

        if ($user->is_admin) {
            $user->parsing_limit = 10;
        }

        $user->save();

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
            ->with('status', 'profile.account_reset_success')->with('reset_success', 'success');
    }

    public function cancelSubscription(Request $request, $locale)
    {
        $user = $request->user();
        $subscription = $user?->subscription('monthly') ?? $user?->subscription('yearly') ?? $user?->subscription('default');

        if (! $subscription) {
            return back()->with('error', 'No active subscription found.');
        }

        $subscription->cancel();

        if ($user) {
            $user->forceFill([
                // Paddle cancel() defaults to cancel at period end; keep access until ends_at.
                'is_pro' => true,
                'subscription_status' => 'canceling',
                'subscription_ends_at' => $subscription->fresh()->ends_at,
            ])->save();
        }

        return back()->with('success', __('http_messages.subscription_canceled_at_period_end'));
    }

    public function resumeSubscription(Request $request)
    {
        $user = $request->user();
        $subscription = $user?->subscription('monthly') ?? $user?->subscription('yearly') ?? $user?->subscription('default');

        if ($subscription) {
            if ($subscription->paused() || $subscription->onPausedGracePeriod()) {
                $subscription->resume();
            } elseif ($subscription->onGracePeriod()) {
                $subscription->stopCancelation();
            }
        }

        if ($user) {
            $user->forceFill([
                'is_pro' => true,
                'subscription_status' => 'active',
            ])->save();
        }

        return back();
    }

    private function canManageCompanyUsers(User $user): bool
    {
        return (bool) $user->tenant_id && (bool) $user->is_owner;
    }

    public function remove_partner(Request $request, $locale, ClientMember $member)
    {
        // remove accepted invitation so it can be invited in the future again
        $partner_id = $member->partner_id;
        $client_id = $member->client_owner_id;

        $result = $member->delete();
        if ($result) {
            LeapInvitation::where('partner_id', $partner_id)->where('invitee_id', $client_id)->delete();

            return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
                ->with('status', 'Successfully removed partner.');
        }

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])
            ->with('error', 'Error');

    }

    public function support(Request $request, $locale)
    {
        return view('profile.customer-support');
    }

    public function support_submit(Request $request, $locale)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:1024',
        ]);

        // Better rate limit key (user-aware, fallback to IP)
        $key = 'support:'.(Auth::id() ?? $request->ip());

        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors([
                'message' => 'Too many support requests. Please wait a few minutes.',
            ]);
        }

        RateLimiter::hit($key, 60);

        $result = $this->supportService->customerSupportSend([
            'subject' => $request->subject,
            'department' => 1,
            'contactid' => 0,
            'userid' => Auth::id() ?? 0,
            'message' => $request->message,
            'email' => Auth::user()->email,
        ], $request);

        if (! ($result['success'] ?? false)) {
            return back()->with('error', $result['message'] ?? 'Failed to submit ticket.');
        }

        return redirect()
            ->route('profile.support.show-ticket', [
                'locale' => app()->getLocale(),
                'ticket' => $result['data']['record_id'],
            ])
            ->with('success', 'Ticket submitted successfully!');
    }

    public function invoicing(Request $request, $locale)
    {
        $request->validate([
            'invoice_prefix' => 'required|string|max:255',
            'invoice_number' => 'required|integer',
            'payment_reminder_count' => ['nullable', 'integer', 'min:1'],
        ]);

        $user = Auth::user();

        $this->invoiceService->setInvoicePrefix($user, $request->invoice_prefix);
        $this->invoiceService->setInvoiceNumber($user, $request->invoice_number);

        if ($request->filled('payment_reminder_count')) {
            $user->overdue_day_count = $request->integer('payment_reminder_count');
            $user->save();
        }

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])->with('status', 'Invoicing settings updated')->with('current_page', 'invoice');
    }

    public function currency_update(Request $request, $locale)
    {
        $request->validate([
            'default_currency' => ['nullable', 'integer'],
            'currencies' => ['nullable', 'array'],
            'currencies.*' => ['string', 'max:10'],
        ]);

        $user = Auth::user();

        if ($request->filled('default_currency')) {
            $user->default_currency = $request->integer('default_currency');
        }

        $user->currencies = $request->input('currencies', []);
        $user->save();

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])->with('status', 'Currency settings updated')->with('current_page', 'currency');
    }

    public function business_update(Request $request, $locale)
    {
        $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'identification' => ['nullable', 'string', 'max:255'],
            'business_address' => ['nullable', 'string', 'max:255'],
            'business_city' => ['nullable', 'string', 'max:255'],
            'business_state' => ['nullable', 'string', 'max:255'],
            'business_postal_code' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'integer'],
            'company_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $user = Auth::user();

        $user->business_name = $request->business_name;
        $user->identification = $request->identification;
        $user->business_address = $request->business_address;
        $user->business_city = $request->business_city;
        $user->business_state = $request->business_state;
        $user->business_postal_code = $request->business_postal_code;

        if ($request->filled('country')) {
            $user->country = $request->integer('country');
        }

        if ($request->hasFile('company_logo')) {
            if ($user->company_logo && Storage::disk('public')->exists($user->company_logo)) {
                Storage::disk('public')->delete($user->company_logo);
            }
            $user->company_logo = $request->file('company_logo')->store('company-logos', 'public');
        }

        $user->save();

        return Redirect::route('profile.edit', ['locale' => app()->getLocale()])->with('status', 'Business information updated')->with('current_page', 'business');
    }
}
