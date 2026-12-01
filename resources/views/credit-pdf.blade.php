<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <title>{{ $credit_note->formatted_number }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            font-size: 12px;
            margin: 0;
            padding: 30px;
        }

        .header {
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }

        .reference {
            color: #6b7280;
            margin-top: 5px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 11px;
            font-weight: bold;
        }

        .info-table {
            width: 100%;
            margin-bottom: 35px;
        }

        .info-table td {
            width: 50%;
            vertical-align: top;
        }

        .section-title {
            font-size: 11px;
            text-transform: uppercase;
            color: #9ca3af;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .muted {
            color: #6b7280;
            line-height: 1.6;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .items-table th {
            background: #f3f4f6;
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #d1d5db;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .text-right {
            text-align: right;
        }

        .totals {
            width: 320px;
            margin-left: auto;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .totals table {
            width: 100%;
            border-collapse: collapse;
        }

        .totals td {
            padding: 10px 14px;
        }

        .totals tr:not(:last-child) td {
            border-bottom: 1px solid #f3f4f6;
        }

        .grand-total {
            font-size: 16px;
            font-weight: bold;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            color: #9ca3af;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <table width="100%">
            <tr>
                <td>
                    <h1 class="title">{{ $credit_note->formatted_number ?? '-' }}</h1>

                    <div class="reference">
                        {{ __('credits.reference') }}:
                        {{ $credit_note->formatted_number ?? '-' }}
                    </div>
                </td>

                <td align="right">
                    <span class="status">
                        {{ ucfirst($credit_note->status_label) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-table">
        <tr>
            <td>
                <div class="section-title">{{ __('credits.from') }}</div>

                <div class="company-name">
                    {{ $seller->business_name }}
                </div>

                <div class="muted">
                    {{ $seller->business_address ?? '-' }}<br>
                    {{ $seller->business_city ?? '-' }},
                    {{ $country_seller->short_name ?? '-' }}
                    {{ $seller->business_postal_code ?? '-' }}<br>

                    {{ $seller->email ?? '-' }}<br>
                    {{ $seller->business_phone ?? '-' }}
                </div>
            </td>

            <td>
                <div class="section-title">{{ __('credits.credit_to') }}</div>

                <div class="company-name">
                    {{ $customer->company ?? '-' }}
                </div>

                <div class="muted">
                    {{ $customer->address ?? '-' }}<br>
                    {{ $customer->city ?? '-' }},
                    {{ $country_customer->short_name ?? '-' }}
                    {{ $customer->zip ?? '-' }}<br>

                    {{ $company_detail_customer->email ?? '-' }}
                </div>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>{{ __('credits.description') }}</th>
                <th class="text-right">Qty</th>
                <th class="text-right">{{ __('credits.rate') }}</th>
                <th class="text-right">{{ __('credits.tax') }}</th>
                <th class="text-right">{{ __('credits.total') }}</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->description ?? '-' }}</strong><br>

                        <span style="font-size: 11px; color: #6b7280;">
                            {{ $item->long_description ?? '-' }}
                        </span>
                    </td>

                    <td class="text-right">
                        {{ $item->qty ?? '-' }}
                    </td>

                    <td class="text-right">
                        {{ $item->rate ?? '-' }}
                    </td>

                    <td class="text-right">
                        {{ $item->taxrate ?? '-' }}%
                    </td>

                    <td class="text-right">
                        {{ ($item->taxrate / 100) * $item->rate + $item->rate }}
                        {{ $currency->name }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <table>
            <tr>
                <td>{{ __('credits.sub_total') }}</td>
                <td align="right">
                    {{ $credit_note->subtotal }} {{ $currency->name }}
                </td>
            </tr>

            <tr>
                <td>{{ __('credits.tax') }}</td>
                <td align="right">
                    {{ $credit_note->total_tax }} {{ $currency->name }}
                </td>
            </tr>

            <tr class="grand-total">
                <td>{{ __('credits.total_credit') }}</td>
                <td align="right">
                    {{ $credit_note->total }} {{ $currency->name }}
                </td>
            </tr>

            <tr>
                <td>{{ __('credits.used_credit') }}</td>
                <td align="right">
                    {{ $credit_note->credited_amount }} {{ $currency->name }}
                </td>
            </tr>

            <tr>
                <td>{{ __('credits.refund') }}</td>
                <td align="right">
                    {{ $credit_note->refunded_amount }} {{ $currency->name }}
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        {{ __('credits.system_note') }}
    </div>

</body>

</html>

