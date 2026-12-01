<?php

namespace App\Livewire;

use App\Contracts\NavContract;
use App\Enums\Itemables;
use App\Helpers\CreditNoteDbHelper;
use App\Helpers\CurrencyRateHelper;
use App\Helpers\CustomerDbHelper;
use App\Helpers\DashboardDbHelper;
use App\Helpers\EmailHelper;
use App\Helpers\ExpenseDbHelper;
use App\Helpers\InvoiceDbHelper;
use App\Models\InvoiceCredited;
use App\Models\InvoiceEmail;
use App\Models\NavCreditNotes;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Session;

class CreditNoteLivewire extends Component
{
    use CreditNoteDbHelper;
    use CurrencyRateHelper;
    use CustomerDbHelper;
    use DashboardDbHelper;
    use EmailHelper;
    use ExpenseDbHelper;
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

    public $defaultCurrency;

    public $requiredNav = false;

    public $navSet = false;

    protected NavContract $navService;

    protected $creditMap = [];

    public function isEmailed($id): bool
    {
        return isset($this->emailedInvoices[$id]);
    }

    public function mount(NavContract $navContract)
    {
        $this->slug = session()->get('tenant.slug');
        $user = Auth::user();

        $this->navService = $navContract;

        // require nav invoice if from hungary, hungary is id 100
        if ($user->country == 100) {
            $this->requiredNav = true;
        }

        $this->defaultCurrency = $this->getCurrency($user->default_currency);

        $this->currency_model = $this->getCurrency($user->default_currency);
        $this->currency = $this->currency_model->id ?? 1;
        $this->totalInvoiceCount = $this->getInvoicesCount($this->currency);
        $this->totalInvoice = $this->getTotalInvoice($this->currency);
        $this->totalVatCollected = $this->getTotalInvoiceVat($this->currency);
        $this->totalPaidInvoice = $this->getPaidInvoice($this->currency);
        $this->payment_modes = $this->getPaymentModes();
        $this->emailedInvoices = InvoiceEmail::where('slug', $this->slug)->pluck('invoice_id')->flip()->toArray();

        $this->navSet = $user->nav != null ? true : false;

        $userCurrencies = $user->currencies ?? [];

        $this->currencies = collect($this->getCurrencies())
            ->filter(fn ($c) => (int) $c->id === (int) $user->default_currency ||
                in_array($c->name, $userCurrencies, true)
            )
            ->unique('id')
            ->values()
            ->all();
    }

    public function render(NavContract $navContract)
    {
        $this->navService = $navContract;

        $credits = $this->retrieveCreditNotesFromPerfex(15, $this->currency, $this->sortField, $this->sortDirection);

        $creditIds = $credits->getCollection()
            ->pluck('id')
            ->toArray();

        $existingCreditNotes = NavCreditNotes::whereIn('credit_note_id', $creditIds)
            ->where('synced', true)
            ->where('tenant_slug', $this->slug)
            ->pluck('credit_note_id')
            ->toArray();

        return view('livewire.credit-note-livewire', [
            'credits' => $credits,
            'nav_credit_notes' => $existingCreditNotes,
            'totalPaidInvoice' => $this->totalPaidInvoice,
            'totalInvoice' => $this->totalInvoice,
            'totalVatCollected' => $this->totalVatCollected,
            'payment_modes' => $this->getPaymentModes(),
        ]);
    }

    public function updatedCurrency($value)
    {
        $this->currency_model = $this->getCurrency($value);
        $this->totalVatCollected = $this->getTotalInvoiceVat($value);
        $this->totalPaidInvoice = $this->getPaidInvoice($value);

        $this->totalInvoiceCount = $this->getInvoicesCount($value);
        $this->resetPage();
    }

    public $syncStatus = []; // Livewire property to track per-invoice status

    public function syncToNav($id, NavContract $navContract)
    {
        $slug = Session::get('tenant.slug');

        $credited = InvoiceCredited::where('tenant_slug', $slug)->where('credit_note_id', $id)->first();

        $invoice = (array) $this->retrieveInvoiceFromPerfex($credited->invoice_id);

        $invoice_id = $credited->invoice_id;
        $invoice_items = $this->getInvoiceItems($credited->invoice_id)->map(function ($item) use ($invoice_id) {
            return [
                'description' => $item->description,
                'long_description' => $item->long_description,
                'qty' => $item->qty,
                'rate' => $item->rate,
                'rel_type' => 'invoice',
                'rel_id' => $invoice_id,
                'item_order' => $item->item_order,
                'tax' => $item->taxrate ?? null,
            ];
        })->toArray();

        $status = $navContract->saveToNav($invoice, $invoice_items, false, Itemables::CREDIT_NOTE, credit_id: $id);

        if ($status) {
            $this->syncStatus[$id] = __('http_messages.success');
        } else {
            $this->syncStatus[$id] = __('http_messages.failed');

        }

    }

    public $sortField = 'date';

    public $sortDirection = 'desc';

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
}
