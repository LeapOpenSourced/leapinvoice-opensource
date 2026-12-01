{{-- resources/views/invoices/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ __('pdfinvoice.invoice') }} {{ $invoiceId ?? '' }}</title>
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
            background-color: #d1fae5;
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
    </style>
</head>

<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <div class="left">
                @if ($invoice->logo)
                    <img src="{{ $invoice->logo }}" alt="Logo">
                @else
                    <h1>{{ $seller['name'] ?? 'Seller' }}</h1>
                @endif
                @if (!empty($seller['custom_fields']['phone']))
                    <p>{{ $seller['custom_fields']['phone'] }}</p>
                @endif
            </div>
            <div class="right">
                <h2>{{ __('pdfinvoice.invoice') }}</h2>
                <p>#{{ $invoice->series . $invoice->sequence }}</p>
                <p>{{ \Carbon\Carbon::parse($invoice->date)->format('M d, Y') }}</p>
                <p>{{ __('pdfinvoice.due_in') }} {{ $invoice->payUntilDays }} {{ __('pdfinvoice.due_days') }}</p>
                @php
                    $statusClass =
                        strtolower($invoice->status) == 'paid'
                        ? 'badge-paid'
                        : (strtolower($invoice->status) == 'pending'
                            ? 'badge-pending'
                            : 'badge-other');

                    if ($invoice->is_due) {
                        $statusClass = 'badge-overdue';
                    }
                @endphp
                <span
                    class="badge {{ $statusClass }}">{{ $invoice->is_due ? __('pdfinvoice.overdue') : $invoice->status }}</span>
            </div>
        </div>

        {{-- Buyer & Seller --}}
        <div class="buyer-seller" style="padding: 5px">
            <div style="width:48%; display:inline-block; font-size: 12px;">
                <h3>{{ __('pdfinvoice.bill_to') }}:</h3>
                <p>{{ $buyer['name'] ?? 'Buyer Name' }}</p>
                @if (!empty($buyer['address']))
                    <p style="font-weight:bold">{{ $buyer['address'] }}</p>
                @endif
                <p>{{ __('pdfinvoice.vat') }}: {{ $buyer_vat ?? '' }}</p>
                <p>{{ __('pdfinvoice.city') }}: {{ $buyer['custom_fields']['city'] ?? '' }}</p>
                @if (!empty($buyer['custom_fields']['zip']))
                    <p>{{ __('pdfinvoice.zip') }}: {{ $buyer['custom_fields']['zip'] }}</p>
                @endif
                <p>{{ __('pdfinvoice.country') }}: {{ $buyer['custom_fields']['country'] ?? '' }}</p>
                @if (!empty($buyer['custom_fields']['phone'] ?? ''))
                    <p>{{ __('pdfinvoice.phone') }}: {{ $buyer['custom_fields']['phone'] }}</p>
                @endif

            </div>
            <div style="width:48%; display:inline-block; float:right; font-size: 12px;">
                <h3>{{ __('pdfinvoice.from') }}:</h3>
                <p>{{ $seller['name'] ?? 'Seller Name' }}</p>
                @if (!empty($seller['address']))
                    <p>{{ $seller['address'] }}</p>
                @endif
                <p>{{ __('pdfinvoice.vat') }}: {{ $seller_vat ?? '' }}</p>
                <p>{{ __('pdfinvoice.city') }}: {{ $seller['custom_fields']['city'] ?? '' }}</p>
                @if (!empty($seller['custom_fields']['zip']))
                    <p>{{ __('pdfinvoice.zip') }}: {{ $seller['custom_fields']['zip'] }}</p>
                @endif
                <p>{{ __('pdfinvoice.country') }}: {{ $seller['custom_fields']['country'] ?? '' }}</p>
                @if (!empty($seller['custom_fields']['phone']))
                    <p>{{ __('pdfinvoice.phone') }}: {{ $seller['custom_fields']['phone'] }}</p>
                @endif
            </div>
        </div>

        {{-- Items Table --}}
        <table style="margin-top:100px">
            <thead>
                <tr>
                    <th>{{ __('pdfinvoice.item') }}</th>
                    <th class="text-right">{{ __('pdfinvoice.quantity') }}</th>
                    <th class="text-right">{{ __('pdfinvoice.unit_price') }}</th>
                    <th class="text-right">{{ __('pdfinvoice.total') }}</th>
                    <th class="text-right">{{ __('pdfinvoice.tax_rate') }}</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item['name'] }}</strong>

                            @if (!empty($item['description']))
                                <br>
                                <span style="font-size:11px; color:#6b7280;">
                                    {{ $item['description'] }}
                                </span>
                            @endif
                        </td>
                        <td class="text-right">{{ $item['quantity'] }}</td>
                        <td class="text-right">
                            {{ $currencyCode }} {{ number_format($item['pricePerUnit'], 2) }}
                        </td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format($item['total'], 2) }}
                        <td class="text-right">{{ number_format($item['taxrate'], 2) }} %

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totals --}}
        <div class="totals">
            <div class="totals-box">
                <div>{{ __('pdfinvoice.sub_total') }}: {{ $currencyCode }}
                    {{ number_format($invoice->subtotal ?? 0, 2) }}
                </div>
                @if ($invoice->tax ?? 0)
                    <div>{{ __('pdfinvoice.tax') }}: {{ $currencyCode }} {{ number_format($invoice->tax, 2) }}</div>
                @endif
                <div class="total">{{ __('pdfinvoice.total') }}: {{ $currencyCode }}
                    {{ number_format($invoice->total ?? 0, 2) }}
                </div>
            </div>
        </div>
        @if ($paymentMode)
            <div style="margin-top:100px; padding:15px; border:1px solid #e5e7eb; border-radius:6px; background:#f9fafb;">
                <h3 style="margin-bottom:8px;">{{ __('pdfinvoice.payment_instructions') }}</h3>

                <p style="font-size:13px; margin:0 0 6px 0;">
                    {{ __('pdfinvoice.payment_instructions_text') }}
                </p>

                <p style="font-size:13px; font-weight:bold; margin:0;">
                    {{ $paymentMode->name }}
                </p>

                @if (!empty($paymentMode->description))
                    <div style="font-size:12px; margin-top:8px; line-height:1.5;">
                        {!! nl2br(e($paymentMode->description)) !!}
                    </div>
                @endif
            </div>
        @endif

        {{-- Notes --}}
        @if ($invoice->notes)
            <div class="notes">
                <strong>{{ __('pdfinvoice.notes') }}:</strong>
                <p>{{ $invoice->notes }}</p>
            </div>
        @endif



        <div style="clear:both;"></div>
    </div>
</body>

</html>