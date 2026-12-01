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

class ExpensesExport
{
    use DbHelper, ExcelExportable;

    /**
     * @return Collection
     */
    public function collection()
    {
        //
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        return $db->table($slug.'_tblexpenses as c')
            ->leftJoin($slug.'_tblexpenses_categories as co', 'co.id', '=', 'c.category')
            ->leftJoin('tblcurrencies as cu', 'cu.id', '=', 'c.currency')
            ->leftJoin($slug.'_tblclients as cl', 'cl.userid', '=', 'c.clientid')
            ->leftJoin($slug.'_tblpayment_modes as pm', 'pm.id', '=', 'c.paymentmode')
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
