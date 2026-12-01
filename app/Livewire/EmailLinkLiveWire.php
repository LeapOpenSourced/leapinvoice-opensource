<?php

namespace App\Livewire;

use App\Helpers\CustomerDbHelper;
use App\Helpers\EmailHelper;
use App\Models\CompanyDetail;
use App\Models\InvoiceShareLink;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Session;

class EmailLinkLiveWire extends Component
{
    use CustomerDbHelper;
    use EmailHelper;
    use WithPagination;

    public $selectedCustomer = null;

    public $invoiceCount = 0;

    public $search = '';

    public function render()
    {
        $customers = $this->retrieveCustomersFromPerfexWithInvoices(5, $this->search);

        return view('livewire.email-link-live-wire', ['customers' => $customers]);
    }

    public function selectCustomer($customerId, $invoiceCount)
    {
        $this->selectedCustomer = $customerId;
        $this->invoiceCount = $invoiceCount;
    }

    public function clearSelection()
    {
        $this->selectedCustomer = null;
        $this->invoiceCount = 0;
    }

    public function sendInvoiceEmail()
    {
        $slug = Session::get('tenant.slug');
        $customer = $this->retrieveCustomerFromPerfex($this->selectedCustomer);
        $company_details = CompanyDetail::where('slug', $slug)->where('tenant_id', $customer->userid)->first();

        if (! $company_details) {
            Session::flash('error', __('http_messages.company_details_not_found'));

            return;
        }

        $invoiceShareLink = InvoiceShareLink::firstOrCreate(
            [
                'email' => $company_details->email,
                'slug' => $slug,
                'user_id' => $customer->userid,
            ],
            [
                'owner_id' => Auth::user()->id,
                'token_hash' => hash('sha256', $company_details->email.$slug.now()->timestamp),
            ]
        );

        $fields = [
            'invoice_amount_with_currency' => '-',
            'invoice_number' => 'All Invoices',
            'invoice_date' => '-',
            'invoice_due_date' => '-',
            'invoice_link' => $invoiceShareLink->token_hash ? route('shared-link.show', ['locale' => app()->getLocale(), 'token' => $invoiceShareLink->token_hash]) : null,
        ];

        $result = $this->triggerEmailAll(
            $fields,
            $customer->company,
            $company_details->email,
        );

        if (isset($result['success']) && $result['success']) {
            session()->flash('success', __('http_messages.invoice_emailed_success'));
        } else {

            session()->flash('success', __('http_messages.invoice_emailed_success'));
        }

    }
}
