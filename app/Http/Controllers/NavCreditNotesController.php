<?php

namespace App\Http\Controllers;

use App\Helpers\CreditNoteDbHelper;
use App\Models\NavCreditNotes;
use Illuminate\Http\Request;
use Session;

class NavCreditNotesController extends Controller
{
    use CreditNoteDbHelper;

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
    public function show(NavCreditNotes $navCreditNotes)
    {
        //
    }

    public function show_nav($locale, int $credit)
    {
        $slug = Session::get('tenant.slug');
        $nav_credit = NavCreditNotes::where('tenant_slug', $slug)->where('credit_note_id', $credit)->first();
        $credit = $this->retrieveCreditNoteFromPerfex($credit);

        return view('nav.hu.credit-show', [
            'nav_credit' => $nav_credit,
            'credit' => $credit,

        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NavCreditNotes $navCreditNotes)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NavCreditNotes $navCreditNotes)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NavCreditNotes $navCreditNotes)
    {
        //
    }
}
