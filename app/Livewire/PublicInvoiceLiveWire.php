<?php

namespace App\Livewire;

use App\Contracts\NavContract;
use App\Helpers\CurrencyRateHelper;
use App\Helpers\CustomerDbHelper;
use App\Helpers\DashboardDbHelper;
use App\Helpers\InvoiceDbHelper;
use App\Models\InvoiceShareLink;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class PublicInvoiceLiveWire extends Component
{
    use CurrencyRateHelper;
    use CustomerDbHelper;
    use DashboardDbHelper;
    use InvoiceDbHelper;
    use WithPagination;

    public $currencies;

    public $currency = 1;

    public $totalInvoice = 0;

    public $totalInvoiceCount = 0;

    public $totalPaidInvoice = 0;

    public $totalVatCollected = 0;

    public $currency_model;

    public $payment_modes;

    public array $emailedInvoices = [];

    public $slug;

    protected NavContract $navService;

    public $defaultCurrency;

    public $token_hash;

    public $user_id;

    public $provider_name = '';

    public function mount(NavContract $navContract, $tokenhash = null)
    {

        $this->token_hash = $tokenhash;
        $invoiceShareLink = InvoiceShareLink::where('token_hash', $tokenhash)->first();

        $this->slug = $invoiceShareLink->slug ?? null;

        $this->navService = $navContract;
        $user = $this->retrieveCustomerFromPerfex($invoiceShareLink->user_id, $this->slug);
        $this->user_id = $invoiceShareLink->user_id;
        $this->defaultCurrency = $this->getCurrency($user->default_currency);
        $owner = User::where('id', $invoiceShareLink->owner_id)->first();

        $this->provider_name = $owner->name ?? $owner->business_name ?? '';
        $this->currency_model = $this->getCurrency($user->default_currency);
        $this->currency = $this->currency_model->id ?? 1;
        $this->totalInvoiceCount = $this->getInvoicesCount($this->currency, $this->slug);
        $this->totalInvoice = $this->getTotalInvoice($this->currency, $this->slug, $user->default_currency, $this->user_id);
        $this->totalPaidInvoice = $this->getPaidInvoice($this->currency, $this->slug, $user->default_currency, $this->user_id);
        $userCurrencies = $user->currencies ?? [];

        $this->currencies = collect($this->getCurrencies())
            ->filter(
                fn ($c) => (int) $c->id === (int) $user->default_currency ||
                in_array($c->name, $userCurrencies, true)
            )
            ->unique('id')
            ->values()
            ->all();
    }

    public function render(NavContract $navContract)
    {
        $this->navService = $navContract;

        $invoices = $this->retrieveInvoicesFromPerfexPublic(15, $this->currency,
            $this->search,
            orderBy: $this->sortField,
            orderDirection: $this->sortDirection, tenant_slug: $this->slug, user_currency: $this->currency_model->id ?? null, user_id: $this->user_id);

        return view('livewire.public-invoice-live-wire', [
            'invoices' => $invoices,
            'economicInvoices' => null,
            'totalPaidInvoice' => $this->totalPaidInvoice,
            'totalInvoice' => $this->totalInvoice,
            'totalVatCollected' => $this->totalVatCollected,
            'token' => $this->token_hash,
        ]);
    }

    public $sortField = 'datecreated';

    public $sortDirection = 'desc';

    public $search = '';

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatedCurrency($value)
    {
        $user = $this->retrieveCustomerFromPerfex($this->user_id, $this->slug);
        $this->currency_model = $this->getCurrency($value);
        $this->totalPaidInvoice = $this->getPaidInvoice($value, $this->slug, $user->default_currency, $this->user_id);

        $this->totalInvoiceCount = $this->getInvoicesCount($value, $this->slug, $this->user_id);
        $this->totalInvoice = $this->getTotalInvoice($value, $this->slug, $user->default_currency, $this->user_id);
        $this->resetPage();
    }
}
