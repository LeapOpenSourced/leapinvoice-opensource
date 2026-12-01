<?php

namespace App\Http\Controllers;

use App\Helpers\CustomerDbHelper;
use App\Helpers\PerfexConnectionHelper;
use App\Models\AnalyticsPageview;
use App\Models\CompanyDetail;
use App\Models\Customer;
use App\Services\EconomicNormalizer;
use App\Services\EconomicService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class CustomerController extends Controller
{
    use CustomerDbHelper;
    use PerfexConnectionHelper;

    // -------------------------------------------------------------------------
    // Customer list
    // -------------------------------------------------------------------------

    public function index($locale)
    {
        $user = Auth::user();

        if ($user->hasEconomic()) {
            return $this->economicIndex($user);
        }

        $customers = $this->retrieveCustomersFromPerfex(50);

        return view('customers.index', ['customers' => $customers]);
    }

    private function economicIndex($user)
    {
        $service = EconomicService::fromUser($user);
        $pageSize = 20;
        $page = (int) request()->input('page', 1);
        $skipPages = max(0, $page - 1);

        try {
            $response = $service->getCustomers($skipPages, $pageSize);

            if (! $response->successful()) {
                return view('customers.index', ['customers' => collect([])->paginate()])
                    ->withErrors(['crm' => 'E-conomic: '.$response->status()]);
            }

            $data = $response->json();
            $collection = collect($data['collection'] ?? [])
                ->map(fn ($c) => EconomicNormalizer::customer($c));

            $total = $data['pagination']['results'] ?? $collection->count();

            $paginator = new LengthAwarePaginator(
                $collection,
                $total,
                $pageSize,
                $page,
                ['path' => request()->url(), 'query' => request()->query()]
            );

            return view('customers.index', ['customers' => $paginator]);
        } catch (\Throwable $e) {
            return view('customers.index', ['customers' => new LengthAwarePaginator([], 0, $pageSize, 1)])
                ->withErrors(['crm' => 'Could not connect to e-conomic.']);
        }
    }

    // -------------------------------------------------------------------------
    // Customer create
    // -------------------------------------------------------------------------

    public function create($locale)
    {
        $user = Auth::user();

        if ($user->hasEconomic()) {
            return $this->economicCreate($user);
        }

        $countries = $this->retrieveCountries();
        $currencies = $this->retrieveCurrencies();

        if (! $this->hasCustomers()) {
            return view('customers.create-required', [
                'currencies' => $currencies,
                'countries' => $countries,
                'from' => 'invoice',
            ]);
        }

        return view('customers.create', [
            'currencies' => $currencies,
            'countries' => $countries,
        ]);
    }

    private function economicCreate($user)
    {
        $service = EconomicService::fromUser($user);
        $defaults = $this->fetchEconomicDefaults($service);

        return view('customers.economic-create', [
            'defaults' => $defaults,
        ]);
    }

    // -------------------------------------------------------------------------
    // Customer store
    // -------------------------------------------------------------------------

    public function store(Request $request, $locale)
    {
        $user = Auth::user();

        if ($user->hasEconomic()) {
            return $this->economicStore($request, $user);
        }

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:50'],
            'default_currency' => ['nullable', 'integer'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'zip' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:255'],
            'company_email' => ['nullable', 'string', 'email', 'max:255'],
        ]);

        $perfexData = [
            'company' => $validated['company_name'],
            'vat' => $validated['vat_number'] ?? '',
            'default_currency' => $validated['default_currency'] ?? $user->default_currency ?? 1,
            'address' => $validated['address'],
            'city' => $validated['city'],
            'zip' => $validated['zip'],
            'datecreated' => now(),
            'country' => $validated['country'] ?? null,
        ];

        $perfexData = array_filter($perfexData, fn ($v) => $v !== null);

        $id = $this->createCustomer($perfexData);
        $slug = Session::get('tenant.slug');
        CompanyDetail::updateOrCreate([
            'tenant_id' => $id,
            'slug' => $slug,
        ], ['email' => $validated['company_email']]);

        $userId = Auth::id();
        if (! AnalyticsPageview::where('user_id', $userId)->where('funnel_stage', 'first_action')->exists()) {
            AnalyticsPageview::recordFunnelStage($request, 'first_action', $userId);
        }

        if ($request->input('from')) {
            return redirect()
                ->route('invoices.create', ['locale' => app()->getLocale()])
                ->with('status', __('http_messages.customer_created'));
        }

        return redirect()
            ->route('customers.create', ['locale' => app()->getLocale()])
            ->with('status', __('http_messages.customer_created'));
    }

    private function economicStore(Request $request, $user)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:40'],
            'currency_code' => ['required', 'string', 'max:3'],
            'address' => ['nullable', 'string', 'max:510'],
            'city' => ['nullable', 'string', 'max:50'],
            'zip' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'customer_group_number' => ['required', 'integer'],
            'payment_terms_number' => ['required', 'integer'],
            'vat_zone_number' => ['required', 'integer'],
        ]);

        $service = EconomicService::fromUser($user);

        $payload = array_filter([
            'name' => $validated['company_name'],
            'currency' => strtoupper($validated['currency_code']),
            'corporateIdentificationNumber' => $validated['vat_number'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'zip' => $validated['zip'] ?? null,
            'country' => $validated['country'] ?? null,
            'customerGroup' => ['customerGroupNumber' => (int) $validated['customer_group_number']],
            'paymentTerms' => ['paymentTermsNumber' => (int) $validated['payment_terms_number']],
            'vatZone' => ['vatZoneNumber' => (int) $validated['vat_zone_number']],
        ], fn ($v) => $v !== null && $v !== '');

        $response = $service->createCustomer($payload);

        if (! $response->successful()) {
            return back()
                ->withErrors(['crm' => 'E-conomic: '.($response->json('message') ?? $response->body())])
                ->withInput();
        }

        if ($request->input('from')) {
            return redirect()
                ->route('invoices.create', ['locale' => app()->getLocale()])
                ->with('status', __('http_messages.customer_created'));
        }

        return redirect()
            ->route('customers.index', ['locale' => app()->getLocale()])
            ->with('status', __('http_messages.customer_created'));
    }

    // -------------------------------------------------------------------------
    // Customer edit
    // -------------------------------------------------------------------------

    public function edit($locale, $customer)
    {
        $user = Auth::user();

        if ($user->hasEconomic()) {
            return $this->economicEdit($user, $customer);
        }

        $customer_model = $this->retrieveCustomerFromPerfex($customer);
        $countries = $this->retrieveCountries();
        $currencies = $this->retrieveCurrencies();

        $slug = Session::get('tenant.slug');
        $companyDetail = CompanyDetail::where('tenant_id', '=', $customer)
            ->where('slug', '=', $slug)->first();

        return view('customers.edit', [
            'customer' => $customer_model,
            'countries' => $countries,
            'currencies' => $currencies,
            'companyDetail' => $companyDetail,
        ]);
    }

    private function economicEdit($user, $customerNumber)
    {
        $service = EconomicService::fromUser($user);

        try {
            $response = $service->getCustomer((int) $customerNumber);

            if (! $response->successful()) {
                return redirect()
                    ->route('customers.index', ['locale' => app()->getLocale()])
                    ->withErrors(['crm' => 'E-conomic: '.$response->status()]);
            }

            $customer = EconomicNormalizer::customer($response->json());

            return view('customers.economic-edit', ['customer' => $customer]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('customers.index', ['locale' => app()->getLocale()])
                ->withErrors(['crm' => 'Could not load customer from e-conomic.']);
        }
    }

    // -------------------------------------------------------------------------
    // Customer update
    // -------------------------------------------------------------------------

    public function update(Request $request, $locale, $customer)
    {
        $user = Auth::user();

        if ($user->hasEconomic()) {
            return $this->economicUpdate($request, $user, (int) $customer);
        }

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:50'],
            'default_currency' => ['nullable', 'integer'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'zip' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:255'],
            'company_email' => ['nullable', 'string', 'email', 'max:255'],
        ]);

        $perfexData = [
            'company' => $validated['company_name'],
            'vat' => $validated['vat_number'] ?? '',
            'default_currency' => $validated['default_currency'] ?? 1,
            'address' => $validated['address'],
            'city' => $validated['city'],
            'zip' => $validated['zip'],
            'country' => $validated['country'] ?? null,
        ];

        $perfexData = array_filter($perfexData, fn ($v) => $v !== null);

        $this->updateCustomer($customer, $perfexData);
        $slug = Session::get('tenant.slug');
        CompanyDetail::updateOrCreate([
            'tenant_id' => $customer,
            'slug' => $slug,
        ], ['email' => $validated['company_email']]);

        return redirect()
            ->route('customers.edit', ['locale' => app()->getLocale(), 'customer' => $customer])
            ->with('status', __('http_messages.customer_updated'));
    }

    private function economicUpdate(Request $request, $user, int $customerNumber)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:40'],
            'currency_code' => ['required', 'string', 'max:3'],
            'address' => ['nullable', 'string', 'max:510'],
            'city' => ['nullable', 'string', 'max:50'],
            'zip' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'customer_group_number' => ['required', 'integer'],
            'payment_terms_number' => ['required', 'integer'],
            'vat_zone_number' => ['required', 'integer'],
        ]);

        $service = EconomicService::fromUser($user);

        // PUT requires all mandatory fields
        $payload = array_filter([
            'name' => $validated['company_name'],
            'currency' => strtoupper($validated['currency_code']),
            'corporateIdentificationNumber' => $validated['vat_number'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'zip' => $validated['zip'] ?? null,
            'country' => $validated['country'] ?? null,
            'customerGroup' => ['customerGroupNumber' => (int) $validated['customer_group_number']],
            'paymentTerms' => ['paymentTermsNumber' => (int) $validated['payment_terms_number']],
            'vatZone' => ['vatZoneNumber' => (int) $validated['vat_zone_number']],
        ], fn ($v) => $v !== null && $v !== '');

        $response = $service->updateCustomer($customerNumber, $payload);

        if (! $response->successful()) {
            return back()
                ->withErrors(['crm' => 'E-conomic: '.($response->json('message') ?? $response->body())])
                ->withInput();
        }

        return redirect()
            ->route('customers.edit', ['locale' => app()->getLocale(), 'customer' => $customerNumber])
            ->with('status', __('http_messages.customer_updated'));
    }

    // -------------------------------------------------------------------------
    // Misc
    // -------------------------------------------------------------------------

    public function syncTenantRequest(Request $request, $locale)
    {
        return view('customers.sync');
    }

    public function syncTenant($locale)
    {
        $result = $this->syncAccount();

        if ($result['success'] === true) {
            $user = Auth::user();
            Session::flush();
            $this->retrieveAccountTenantInfo($user->tenant_id);

            return redirect()->route('tenant.sync', ['locale' => app()->getLocale()])
                ->with('success', __('http_messages.tenant_sync_success'));
        }

        return redirect()->route('tenant.sync', ['locale' => app()->getLocale()])
            ->with('error', __('http_messages.tenant_sync_failed'));
    }

    public function db_pending($locale)
    {
        $status = $this->checkDbConnection();

        $this->retrieveAccountTenantInfo(Auth::user()->tenant_id);
        if (Session::get('tenant_synced') === false) {
            return redirect()->route('tenant.sync', ['locale' => app()->getLocale()])
                ->with('error', __('http_messages.tenant_pending_sync'));
        }

        if ($status) {
            return view('dashboard')->with('success', __('http_messages.db_preparing'));
        }

        return view('customers.db-pending')->with('info', __('http_messages.db_preparing'));
    }

    public function syncMissingCrmIds($locale)
    {
        $crmConfig = $this->crmConfig();
        if ($crmConfig['missing']) {
            return back()->withErrors(['crm' => 'CRM integration is not configured.']);
        }

        $customers = Customer::whereNull('crm_customer_id')->get();
        $updated = 0;

        foreach ($customers as $customer) {
            $crmId = $this->findCrmCustomerId($crmConfig, $customer->company_name);
            if ($crmId) {
                $customer->crm_customer_id = $crmId;
                $customer->save();
                $updated++;
            }
        }

        return redirect()
            ->route('customers.index', ['locale' => app()->getLocale()])
            ->with('status', "Synced {$updated} customer(s) from CRM.");
    }

    // -------------------------------------------------------------------------
    // E-conomic helpers
    // -------------------------------------------------------------------------

    private function fetchEconomicDefaults(EconomicService $service): array
    {
        $defaults = [
            'customer_group_number' => 1,
            'payment_terms_number' => 1,
            'vat_zone_number' => 1,
            'customer_groups' => [],
            'payment_terms' => [],
            'vat_zones' => [],
        ];

        try {
            $groups = $service->getCustomerGroups()->json('collection') ?? [];
            if (! empty($groups)) {
                $defaults['customer_group_number'] = $groups[0]['customerGroupNumber'];
                $defaults['customer_groups'] = $groups;
            }

            $terms = $service->getPaymentTermsList()->json('collection') ?? [];
            if (! empty($terms)) {
                $defaults['payment_terms_number'] = $terms[0]['paymentTermsNumber'];
                $defaults['payment_terms'] = $terms;
            }

            $zones = $service->getVatZones()->json('collection') ?? [];
            if (! empty($zones)) {
                $defaults['vat_zone_number'] = $zones[0]['vatZoneNumber'];
                $defaults['vat_zones'] = $zones;
            }
        } catch (\Throwable) {
            // Fall back to defaults of 1
        }

        return $defaults;
    }

    // -------------------------------------------------------------------------
    // Legacy CRM helpers (kept for non-e-conomic users)
    // -------------------------------------------------------------------------

    private function crmConfig(): array
    {
        $baseUrl = trim((string) config('services.perfex_crm.base_url'));
        $token = trim((string) config('services.perfex_crm.token'));

        return [
            'base_url' => rtrim($baseUrl, '/'),
            'token' => $token,
            'missing' => $baseUrl === '' || $token === '',
        ];
    }

    private function createCrmCustomer(array $crmConfig, array $validated): array
    {
        $response = Http::withHeaders([
            'authtoken' => $crmConfig['token'],
        ])->post($crmConfig['base_url'].'/api/customers', $this->crmPayload($validated));

        return $this->crmResponseWithId($crmConfig, $response, $validated['company_name']);
    }

    private function updateCrmCustomer(array $crmConfig, string $crmCustomerId, array $validated): array
    {
        $response = Http::withHeaders([
            'authtoken' => $crmConfig['token'],
        ])->put($crmConfig['base_url'].'/api/customers/'.$crmCustomerId, $this->crmPayload($validated));

        return $this->crmResponseWithId($crmConfig, $response);
    }

    private function crmPayload(array $validated): array
    {
        $currencyId = $this->crmCurrencyId($validated['default_currency'] ?? '');

        return [
            'company' => $validated['company_name'],
            'vat' => $validated['vat_number'] ?? '',
            'default_currency' => $currencyId ?? '',
            'address' => $validated['address'],
            'city' => $validated['city'],
            'zip' => $validated['zip'],
            'country' => $validated['country'],
        ];
    }

    private function crmCurrencyId(string $currencyCode): ?int
    {
        $currencies = config('customers.currencies', []);

        return $currencies[$currencyCode] ?? null;
    }

    private function crmResponseWithId(array $crmConfig, $response, ?string $companyName = null): array
    {
        if (! $response->ok()) {
            return ['ok' => false, 'message' => 'CRM request failed.', 'crm_id' => null];
        }

        $json = $response->json();
        $status = (bool) data_get($json, 'status', false);
        if (! $status) {
            return ['ok' => false, 'message' => (string) data_get($json, 'message', 'CRM request failed.'), 'crm_id' => null];
        }

        $crmId = $this->extractCrmId($json);
        if ($crmId === null && $companyName) {
            $crmId = $this->findCrmCustomerId($crmConfig, $companyName);
        }

        return ['ok' => true, 'message' => (string) data_get($json, 'message', 'CRM request succeeded.'), 'crm_id' => $crmId];
    }

    private function extractCrmId(array $json): ?string
    {
        $id = data_get($json, 'id')
            ?? data_get($json, 'customerid')
            ?? data_get($json, 'userid')
            ?? data_get($json, 'customer.id')
            ?? data_get($json, 'customer.0.id');

        return $id !== null ? (string) $id : null;
    }

    private function findCrmCustomerId(array $crmConfig, string $companyName): ?string
    {
        $crmId = $this->searchCrmCustomerId($crmConfig, $companyName);
        if ($crmId) {
            return $crmId;
        }

        return $this->listCrmCustomerId($crmConfig, $companyName);
    }

    private function searchCrmCustomerId(array $crmConfig, string $companyName): ?string
    {
        $response = Http::withHeaders([
            'authtoken' => $crmConfig['token'],
        ])->get($crmConfig['base_url'].'/api/customers/search/'.rawurlencode($companyName));

        if (! $response->ok()) {
            return null;
        }

        return $this->extractCrmIdFromSearch($response->json(), $companyName);
    }

    private function listCrmCustomerId(array $crmConfig, string $companyName): ?string
    {
        $response = Http::withHeaders([
            'authtoken' => $crmConfig['token'],
        ])->get($crmConfig['base_url'].'/api/customers');

        if (! $response->ok()) {
            return null;
        }

        return $this->extractCrmIdFromSearch($response->json(), $companyName);
    }

    private function extractCrmIdFromSearch($json, string $companyName): ?string
    {
        if (! is_array($json)) {
            return null;
        }

        $candidates = [];
        if (array_is_list($json)) {
            $candidates = $json;
        } elseif (is_array(data_get($json, 'data'))) {
            $candidates = data_get($json, 'data');
        } elseif (is_array(data_get($json, 'customers'))) {
            $candidates = data_get($json, 'customers');
        } elseif (is_array(data_get($json, 'customer'))) {
            $customerData = data_get($json, 'customer');
            $candidates = array_is_list($customerData) ? $customerData : [$customerData];
        } else {
            return $this->extractCrmId($json);
        }

        $target = $this->normalizeCompanyName($companyName);

        foreach ($candidates as $candidate) {
            if (! is_array($candidate)) {
                continue;
            }
            $name = (string) (data_get($candidate, 'company') ?? data_get($candidate, 'name') ?? '');
            if ($this->normalizeCompanyName($name) !== $target) {
                continue;
            }
            $id = data_get($candidate, 'userid') ?? data_get($candidate, 'id');
            if ($id !== null) {
                return (string) $id;
            }
        }

        return null;
    }

    private function normalizeCompanyName(string $name): string
    {
        $normalized = preg_replace('/\s+/', ' ', trim($name));

        return strtolower($normalized ?? '');
    }
}
