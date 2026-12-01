<?php

namespace App\Http\Controllers;

use App\Models\ExpenseAttachment;
use Illuminate\Container\Attributes\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage as FacadesStorage;

class ExpenseAttachmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($locale, int $expense)
    {

        $attachments = ExpenseAttachment::where('expense_id', $expense)->get()->map(function ($att) {
            return [
                'id' => $att->id,
                'file_type' => $att->file_type,
                'url' => route('expenses.attachments.show', $att->id),
            ];
        });

        return response()->json($attachments);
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
    public function show($locale, ExpenseAttachment $attachment)
    {
        // Optional: check auth / tenant
        abort_unless(Auth::check(), 403);

        return FacadesStorage::disk($attachment->disk)->response($attachment->file_path);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExpenseAttachment $expenseAttachment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExpenseAttachment $expenseAttachment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExpenseAttachment $expenseAttachment)
    {
        //
    }
}
