<?php

namespace App\Exports;

use App\Exports\Concerns\ExcelExportable;
use App\Helpers\DbHelper;
use DB;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Session;
use App\Support\TenantQuery;

class ExpensesExport
{
    use DbHelper, ExcelExportable;

    /**
     * @return Collection
     */
    public function collection()
    {
        //
        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        return TenantQuery::table('expenses', $slug, 'c')
            ->leftJoin('expense_categories as co', fn ($j) => $j->on('co.id', '=', 'c.category')->where('co.tenant_slug', '=', $slug))
            ->leftJoin('currencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin('clients as cl', fn ($j) => $j->on('cl.userid', '=', 'c.clientid')->where('cl.tenant_slug', '=', $slug))
            ->leftJoin('payment_modes as pm', fn ($j) => $j->on('pm.id', '=', 'c.paymentmode')->where('pm.tenant_slug', '=', $slug))
            ->select([
                'c.expense_name',
                'c.note',
                'c.reference_no',
                'c.amount',
                'c.dateadded',
                'co.name as category_name',
                'co.description as category_description',
                'cu.name as currency_code',
                'cu.id as currency_id',
                'cu.symbol as currency_symbol',
                'cl.company as client_name',
                DB::raw("CASE
        WHEN c.addedfrom = 3 THEN 'Bank Statement'
        ELSE pm.name
    END as payment_mode"),
            ])
            ->orderBy('c.dateadded', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Expense Name',
            'Note',
            'Reference No',
            'Amount',
            'Date Added',
            'Category Name',
            'Category Description',
            'Currency Code',
            'Currency ID',
            'Currency Symbol',
            'Client Name',
            'Payment Mode',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header Style
        $sheet->getStyle('A1:L1')->applyFromArray([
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
        $sheet->getStyle('A:L')->getAlignment()->setHorizontal('center');

        // Add borders
        $sheet->getStyle('A1:L'.($sheet->getHighestRow()))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                Border::BORDER_THIN
            );

        return [];
    }
}
