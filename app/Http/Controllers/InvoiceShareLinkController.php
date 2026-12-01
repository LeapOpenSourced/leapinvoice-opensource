<?php

namespace App\Http\Controllers;

use App\Exports\InvoicesExport;
use App\Helpers\CustomerDbHelper;
use App\Helpers\InvoiceDbHelper;
use App\Models\InvoiceShareLink;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvoiceShareLinkController extends Controller
{
    use CustomerDbHelper;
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
    public function show($locale, $token)
    {
        //
        $sharedLink = InvoiceShareLink::where('token_hash', $token)->first();

        if (! $sharedLink) {
            abort(404);
        }

        return view('invoices.public.index', [
            'token_hash' => $token,
        ]);
    }

    public function export(Request $request, $locale, $token)
    {
        $locale = app()->getLocale();
        $mil = time();

        $sharedLink = InvoiceShareLink::where('token_hash', $token)->first();

        if (! $sharedLink) {
            abort(404);
        }

        return (new InvoicesExport($sharedLink->user_id, $sharedLink->slug))->download("invoices_{$locale}_{$mil}.xlsx");
    }

    public function downloadPdfCustomer($locale, $invoiceId, $token)
    {

        $invoice_share = InvoiceShareLink::where('token_hash', $token)->first();
        if (! $invoice_share) {
            abort(404);
        }
        $slug = $invoice_share->slug;
        $owner = User::where('id', $invoice_share->owner_id)->first();

        $data = $this->retrieveInvoiceFromPerfex($invoiceId, temp_slug: $slug);
        $customer = $this->retrieveCustomerFromPerfex($data->clientid, temp_slug: $slug);
        $owner_country = $this->retrieveCountry($owner->country);

          $logo = null;

        if ($owner->company_logo) {
            $logoPath = storage_path('app/public/'.$owner->company_logo);

            if (file_exists($logoPath)) {
                $mime = mime_content_type($logoPath);
                $logo = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($logoPath));
            }
        }
        $seller = [
            'name' => $owner->name,
            'address' => $owner->business_name,
            'custom_fields' => [
                'vat' => (string) ($owner->identification ?? ''),
                'city' => (string) ($owner->business_city ?? ''),
                'zip' => (string) ($owner->business_postal_code ?? ''),
                'country' => (string) ($owner_country->long_name ?? $owner->business_country ?? ''),
                'phone' => (string) ($owner->business_phone ?? ''),
            ],
            'logo' => $logo,
    
        ];

        $buyer = [
            'name' => (string) ($customer->company ?? data_get($data, 'deleted_customer_name', 'Customer')),
            'address' => (string) ($customer->address ?? data_get($data, 'billing_street', '')),
            'custom_fields' => [
                'vat' => (string) ($customer->vat ?? ''),
                'city' => (string) ($customer->city ?? ''),
                'zip' => (string) ($customer->zip ?? ''),
                'country' => (string) ($customer->country_name ?? ''),
            ],
        ];

        $items = [];
        foreach ($this->getInvoiceItems($invoiceId, temp_slug: $slug) as $item) {
            $items[] = [
                'name' => (string) data_get($item, 'description', 'Item'),
                'description' => (string) data_get($item, 'long_description', ''),
                'quantity' => (float) data_get($item, 'qty', 1),
                'pricePerUnit' => (float) data_get($item, 'rate', 0),
                'total' => ((float) data_get($item, 'qty', 1)) * ((float) data_get($item, 'rate', 0)),
                'taxrate' => (float) data_get($item, 'taxrate', 0),
                'units' => data_get($item, 'unit', null),
            ];
        }

        $date = Carbon::parse((string) data_get($data, 'date', now()->toDateString()));
        $dueDate = data_get($data, 'duedate');
        $payUntilDays = $dueDate ? $date->diffInDays(Carbon::parse((string) $dueDate), false) : 0;
        $payUntilDays = max(0, (int) $payUntilDays);

        $statusLabel = $this->invoiceStatusLabel((string) data_get($data, 'status', ''));

        $subtotal = collect($items)->sum(fn ($i) => $i['total']);
        $taxTotal = collect($items)->sum(fn ($i) => $i['total'] * $i['taxrate'] / 100);
        $total = $subtotal + $taxTotal;
        $paymentMode = $this->getPaymentMode($data->clientnote, temp_slug: $slug) ?? null;
        $pdf = Pdf::loadView('pdf', [
            'invoiceId' => $invoiceId,
            'invoice' => (object) [
                'series' => (string) data_get($data, 'prefix', 'INV-'),
                'sequence' => (int) data_get($data, 'number', 1),
                'date' => $date,
                'payUntilDays' => $payUntilDays,
                'status' => $statusLabel,
                'currencySymbol' => (string) data_get($data, 'currency_symbol', '$'),
                'currencyCode' => (string) data_get($data, 'currency_name', 'USD'),
                'items' => $items,
                'subtotal' => $subtotal,
                'tax' => $taxTotal,
                'total' => $total,
                'notes' => data_get($data, 'notes', null),
                'seller' => $seller,
                'buyer' => $buyer,
                'is_due' => $data->is_due,
                'logo' => $seller['logo'],
            ],
            'buyer' => $buyer,
            'seller' => $seller,
            'seller_vat' => $owner->identification,
            'buyer_vat' => $customer->vat,
            'currencySymbol' => (string) data_get($data, 'currency_symbol', '$'),
            'currencyCode' => (string) data_get($data, 'currency_name', 'USD'),
            'paymentMode' => $paymentMode,

        ]);

        // 8. Stream the PDF
        return $pdf->stream("invoice-{$invoiceId}.pdf");
    }

    private function invoiceStatusLabel(string $status): string
    {
        return match ($status) {
            '1' => 'Unpaid',
            '2' => 'Paid',
            '3' => 'Partially Paid',
            '4' => 'Overdue',
            '5' => 'Cancelled',
            '6' => 'Draft',
            default => $status !== '' ? $status : 'Unknown',
        };
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InvoiceShareLink $invoiceShareLink)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InvoiceShareLink $invoiceShareLink)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InvoiceShareLink $invoiceShareLink)
    {
        //
    }
}
