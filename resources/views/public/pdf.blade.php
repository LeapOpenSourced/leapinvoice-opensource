{{-- resources/views/invoices/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ __('pdfinvoice.invoice') }} {{ $invoiceNumber ?? '' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9fafb;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 95%;
            max-width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .header,
        .buyer-seller,
        .totals {
            width: 100%;
            margin-bottom: 20px;
        }

        .header .left,
        .header .right {
            display: inline-block;
            vertical-align: top;
        }

        .header .left {
            width: 55%;
        }

        .header .right {
            width: 40%;
            text-align: right;
        }

        .header img {
            max-height: 60px;
            margin-bottom: 10px;
        }

        h1,
        h2,
        h3 {
            margin: 0;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-paid {
            background-color: {{ \App\Support\Branding::hex(100, 'accent_color') }};
            color: #065f46;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-overdue {
            background-color: #fee4c7;
            color: #92120e;
        }

        .badge-other {
            background-color: #e5e7eb;
            color: #374151;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th,
        table td {
            border: 1px solid #e5e7eb;
            padding: 8px;
            font-size: 13px;
        }

        table th {
            background: #f3f4f6;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .totals-box {
            width: 300px;
            float: right;
            background: #f9fafb;
            padding: 10px 15px;
            border-radius: 5px;
            border: 1px solid #e5e7eb;
        }

        .totals-box div {
            margin-bottom: 5px;
        }

        .totals-box .total {
            font-weight: bold;
            font-size: 16px;
        }

        .notes {
            margin-top: 30px;
            font-size: 12px;
        }

        .address-section {
            font-size: 12px;
            line-height: 1.6;
        }

        .address-section p {
            margin: 3px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <div class="left">
              @php
    $path = storage_path('app/public/' . $invoice->logo_path);
@endphp

@if(file_exists($path))
    <img
        src="data:{{ mime_content_type($path) }};base64,{{ base64_encode(file_get_contents($path)) }}"
        width="150"
    >
@endif
                <h1 style="color: {{ \App\Support\Branding::hex(600) }};">{{ __('pdfinvoice.invoice') }}</h1>
            </div>
            <div class="right">
                <h2 style="font-size: 28px; margin-bottom: 10px;">{{ $invoiceNumber }}</h2>
                <p><strong>{{ __('Date') }}:</strong> {{ \Carbon\Carbon::parse($invoice->date)->format('M d, Y') }}</p>
                <p><strong>{{ __('Due') }}:</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') }}</p>
                @php
                    $statusClass = match(strtolower($invoice->status ?? 'pending')) {
                        'paid' => 'badge-paid',
                        'overdue' => 'badge-overdue',
                        'pending' => 'badge-pending',
                        default => 'badge-other'
                    };
                @endphp
                <p style="margin-top: 10px;">
                    <span class="badge {{ $statusClass }}">{{ ucfirst($invoice->status ?? 'pending') }}</span>
                </p>
            </div>
        </div>

        {{-- Buyer & Seller --}}
        <div class="buyer-seller" style="padding: 5px; clear: both;">
            <div style="width: 48%; display: inline-block; vertical-align: top;">
                <h3>{{ __('pdfinvoice.bill_to') }}:</h3>
                <div class="address-section">
                    {!! nl2br(e($invoice->buyer ?? 'Buyer Information')) !!}
                </div>
            </div>
            <div style="width: 48%; display: inline-block; float: right; vertical-align: top;">
                <h3>{{ __('pdfinvoice.from') }}:</h3>
                <div class="address-section">
                    {!! nl2br(e($invoice->seller ?? 'Seller Information')) !!}
                </div>
            </div>
        </div>

        {{-- Items Table --}}
        <table style="margin-top: 30px; clear: both;">
            <thead>
                <tr>
                    <th style="width: 40%;">{{ __('pdfinvoice.item') }}</th>
                    <th class="text-right" style="width: 15%;">{{ __('pdfinvoice.quantity') }}</th>
                    <th class="text-right" style="width: 15%;">{{ __('pdfinvoice.unit_price') }}</th>
                    <th class="text-right" style="width: 15%;">{{ __('pdfinvoice.tax_rate') }}</th>
                    <th class="text-right" style="width: 15%;">{{ __('pdfinvoice.total') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoice->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item['description'] ?? 'Item' }}</strong>
                        </td>
                        <td class="text-right">{{ number_format($item['qty'] ?? 0, 2) }}</td>
                        <td class="text-right">
                            {{ $invoice->currency ?? 'USD' }} {{ number_format($item['rate'] ?? 0, 2) }}
                        </td>
                        <td class="text-right">{{ number_format($item['tax_rate'] ?? 0, 2) }}%</td>
                        <td class="text-right">
                            {{ $invoice->currency ?? 'USD' }} {{ number_format(($item['qty'] ?? 0) * ($item['rate'] ?? 0), 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-right">{{ __('No Items') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Totals --}}
        <div class="totals">
            <div class="totals-box">
                <div>
                    <span>{{ __('pdfinvoice.sub_total') }}:</span>
                    <span style="float: right;">{{ $invoice->currency ?? 'USD' }} {{ number_format($invoice->subtotal ?? 0, 2) }}</span>
                </div>
                @if (($invoice->tax ?? 0) > 0)
                    <div>
                        <span>{{ __('pdfinvoice.tax') }}:</span>
                        <span style="float: right;">{{ $invoice->currency ?? 'USD' }} {{ number_format($invoice->tax, 2) }}</span>
                    </div>
                @endif
                <div class="total" style="border-top: 1px solid #d1d5db; padding-top: 5px; margin-top: 5px;">
                    <span>{{ __('pdfinvoice.total') }}:</span>
                    <span style="float: right;">{{ $invoice->currency ?? 'USD' }} {{ number_format($invoice->total ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

        {{-- Shipping Address --}}
        @if ($shipping_address)
            <div style="margin-top: 30px; padding: 15px; border: 1px solid #e5e7eb; border-radius: 6px; background: #f9fafb; clear: both;">
                <h3>{{ __('Shipping Address') }}:</h3>
                <p style="font-size: 12px; margin: 0;">
                    {!! nl2br(e($shipping_address)) !!}
                </p>
            </div>
        @endif

        {{-- Payment Instructions --}}
        @if ($invoice->payment_method)
            <div style="margin-top: 20px; padding: 15px; border: 1px solid #e5e7eb; border-radius: 6px; background: #f9fafb; clear: both;">
                <h3 style="margin-bottom: 8px;">{{ __('Payment Instructions') }}</h3>
                <p style="font-size: 13px; margin: 0 0 6px 0;">
                    {{ __('Payment Method') }}: <strong>{{ $invoice->payment_method }}</strong>
                </p>
            </div>
        @endif

        {{-- Recurring Information --}}
        @if ($invoice->is_recurring)
            <div style="margin-top: 20px; padding: 15px; border: 1px solid {{ \App\Support\Branding::hex(500, 'accent_color') }}; border-radius: 6px; background: {{ \App\Support\Branding::hex(50, 'accent_color') }}; clear: both;">
                <h3 style="margin-bottom: 8px; color: #065f46;">{{ __('Recurring Invoice') }}</h3>
                <p style="font-size: 12px; margin: 0; color: {{ \App\Support\Branding::hex(700, 'accent_color') }};">
                    {{ __('This invoice recurs every') }} <strong>{{ $invoice->recurring_interval ?? 1 }} {{ ucfirst($invoice->recurring_type ?? 'month') }}(s)</strong>
                </p>
            </div>
        @endif

        {{-- Notes --}}
        @if ($invoice->notes)
            <div class="notes" style="clear: both;">
                <strong>{{ __('Notes') }}:</strong>
                <p>{!! nl2br(e($invoice->notes)) !!}</p>
            </div>
        @endif

    </div>
</body>


</html>
