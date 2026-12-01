<?php

namespace App\Livewire;

use App\Models\NavInvoice;
use Livewire\Component;
use Session;

class NavInvoicesLivewire extends Component
{
    public function render()
    {
        $slug = Session::get('tenant.slug');

        $navInvoices = NavInvoice::where('tenant_slug', $slug)->where('status', 'DONE')->get();

        return view('livewire.nav-invoices-livewire', [
            'nav_invoices' => $navInvoices,
        ]);
    }
}
