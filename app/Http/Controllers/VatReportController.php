<?php

namespace App\Http\Controllers;

use App\Exports\VatExport;
use App\Models\VatReport;
use Illuminate\Http\Request;

class VatReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($locale)
    {
        //
        return view('vats.index');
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
    public function show(VatReport $vatReport)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VatReport $vatReport)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VatReport $vatReport)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VatReport $vatReport)
    {
        //
    }

    public function export(Request $request, $locale, $currency, $name)
    {

        $request->validate([
            'start_date' => 'nullable|date|required_with:end_date',
            'end_date' => 'nullable|date|required_with:start_date|after_or_equal:start_date',
            'full_breakdown' => 'nullable|boolean',
        ]);
        $locale = app()->getLocale();
        $mil = time();

        if ($request->start_date && $request->end_date) {
            return (new VatExport($currency, $request->full_breakdown, $request->start_date, $request->end_date))->download("VAT-in-{$name}_{$locale}_{$mil}.xlsx");
        }

        return (new VatExport($currency, $request->full_breakdown))->download("VAT-in-{$name}_{$locale}_{$mil}.xlsx");
    }
}
