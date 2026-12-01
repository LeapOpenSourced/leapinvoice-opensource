<?php

namespace App\Exports;

use App\Exports\Concerns\ExcelExportable;
use App\Helpers\DbHelper;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Session;
use App\Support\TenantQuery;

class InvoicesExport
{
    use DbHelper, ExcelExportable;

    public $slug;

    public $user_id;

    public function __construct($user_id = null, $slug = null)
    {
        $this->user_id = $user_id;
        $this->slug = $slug;
    }

    public function collection()
    {
        $db = $this->tenantDb();
        $slug = $this->slug ?? Session::get('tenant.slug');

        if (! $slug) {
            abort(404, 'Tenant slug is required');
        }

        return TenantQuery::table('invoices', $slug, 'c')
            ->join('clients as co', fn ($j) => $j->on('co.userid', '=', 'c.clientid')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin('invoice_payment_records as pr', fn ($j) => $j->on('pr.invoiceid', '=', 'c.id')->where('pr.tenant_slug', '=', $slug))
            ->select([
                'c.formatted_number as invoice_number',
                'c.datecreated',
                'co.company as client_name',
                $db->raw('COALESCE(SUM(pr.amount),0) as paid_balance'),
                $db->raw("(
                    SELECT COALESCE(SUM(amount),0)
                    FROM applied_credits
                    WHERE invoice_id = c.id AND tenant_slug = c.tenant_slug
                ) as credited_amount"),

                $db->raw("(
                    COALESCE(SUM(pr.amount),0) +
                    (
                        SELECT COALESCE(SUM(amount),0)
                        FROM applied_credits
                        WHERE invoice_id = c.id AND tenant_slug = c.tenant_slug
                    )
                ) as overall_amount"),

                $db->raw("
                    CASE
                        WHEN (c.duedate < c.date AND c.status != 2) THEN 'Due'
                        ELSE 'OK'
                    END as due_status
                "),

                'cu.symbol as currency_symbol',

                $db->raw("
                    CASE c.status
                        WHEN 1 THEN 'Unpaid'
                        WHEN 2 THEN 'Paid'
                        WHEN 3 THEN 'Partially Paid'
                        WHEN 4 THEN 'Overdue'
                        ELSE 'Unknown'
                    END as status_label
                "),
            ])
            ->when($this->user_id, function ($query) {
                $query->where('c.clientid', $this->user_id);
            })
            ->groupBy(
                'c.id',
                'co.company',
                'cu.symbol'
            )
            ->get();
    }

    public function headings(): array
    {
        return [
            'Invoice #',
            'Date Created',
            'Customer',
            'Paid',
            'Credited',
            'Total Amount',
            'Due Status',
            'Currency',
            'Status',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header Style
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'E2E8F0',
                ],
            ],
            'alignment' => [
                'horizontal' => 'center',
            ],
        ]);

        // Body alignment
        $sheet->getStyle('A:I')->getAlignment()->setHorizontal('center');

        // Add borders
        $sheet->getStyle('A1:I'.($sheet->getHighestRow()))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                Border::BORDER_THIN
            );

        return [];
    }
}
