<?php

namespace App\Http\Controllers;

use App\Helpers\InvoiceDbHelper;
use App\Models\NavInvoice;
use Illuminate\Http\Request;
use Session;

class NavInvoiceController extends Controller
{
    use InvoiceDbHelper;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(NavInvoice $navInvoice)
    {
        //
    }

    public function show_nav($locale, int $invoice)
    {
        $slug = Session::get('tenant.slug');
        $nav_invoice = NavInvoice::where('tenant_slug', $slug)->where('invoice_id', $invoice)->first();
        $invoice = $this->retrieveInvoiceFromPerfex($invoice);

        return view('nav.hu.show', [
            'nav_invoice' => $nav_invoice,
            'invoice' => $invoice,

        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NavInvoice $navInvoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NavInvoice $navInvoice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NavInvoice $navInvoice)
    {
        //
    }
}
