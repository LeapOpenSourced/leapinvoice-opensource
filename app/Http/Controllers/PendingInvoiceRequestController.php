<?php

namespace App\Http\Controllers;

use App\Contracts\PendingInvoiceRequestContract;
use App\Helpers\ExpenseDbHelper;
use App\Models\PendingInvoiceRequest;
use Illuminate\Http\Request;

class PendingInvoiceRequestController extends Controller
{
    use ExpenseDbHelper;

    public PendingInvoiceRequestContract $pendingInvoiceRequestService;

    public function __construct(PendingInvoiceRequestContract $pendingInvoiceRequestService)
    {
        $this->pendingInvoiceRequestService = $pendingInvoiceRequestService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index($locale)
    {
        //
        $categories = $this->retrieveExpensesCategories();
        $payment_modes = $this->getPaymentModes();

        return view('expenses.pending', [
            'pendingInvoiceRequests' => $this->pendingInvoiceRequestService->getAllPendingRequestsForUser(auth()->user()->tenant_id),
            'categories' => $categories,
            'payment_modes' => $payment_modes,
        ]);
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
    public function show(PendingInvoiceRequest $pendingInvoiceRequest)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PendingInvoiceRequest $pendingInvoiceRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Request $request, PendingInvoiceRequest $pendingInvoiceRequest)
    {
        $validated = $request->validate([
            'category' => ['nullable', 'integer'],
            'payment_mode' => ['nullable', 'integer'],
        ]);

        $status = $this->pendingInvoiceRequestService->addPendingRequestToExpense($validated, $pendingInvoiceRequest);

        if ($status) {
            return redirect()
                ->route('expenses.pending', ['locale' => app()->getLocale()])
                ->with('status', __('http_messages.expense_created_from_invoice_request'));
        }

        return redirect()
            ->route('expenses.pending', ['locale' => app()->getLocale()])
            ->with('error', __('http_messages.expense_failed_from_invoice_request'));

        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, PendingInvoiceRequest $pendingInvoiceRequest)
    {

        $pendingInvoiceRequest->delete();

        return redirect()
            ->route('expenses.pending', ['locale' => app()->getLocale()])
            ->with('status', __('http_messages.pending_expense_remove'));

    }
}
