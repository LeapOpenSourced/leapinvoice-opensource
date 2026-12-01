<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use thiagoalessio\TesseractOCR\TesseractOCR;
use App\Services\ExpenseService;

use App\Models\FileExpense;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class FileExpenseController extends Controller
{

public $expenseService;

public function __construct(ExpenseService $expenseService) {
    $this->expenseService = $expenseService;
}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('file_expenses.index');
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
    public function store(Request $request,$locale)
    {

          $validated = $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3000', // 3MB max
        ]);

        

        $file = $request->file('file');
        $user = Auth::user();

        $path = $file->store("{$user->id}/to_expense_files", 'local');

        $is_save = FileExpense::create([
            'user_id' => $user->id,
            'original_name' => $file->getClientOriginalName(),
            'stored_path' => $path,
            'tenant_id' => $user->tenant_id,
            'extension' => $file->getClientOriginalExtension(),
            'type' => 'others',
        ]);

        if (! $is_save) {
            return redirect()
                ->route('file_expenses.index', ['locale' => app()->getLocale()])
                ->with('error', __('File failed to save. Please try again.'));
        }

        return redirect()
            ->route('file_expenses.index', ['locale' => app()->getLocale()])
            ->with('success', __('File saved successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, FileExpense $fileExpense)
    {
        //
          $user = Auth::user();
        if ($fileExpense->user_id !== $user->id) {
            abort(403);
        }
        $fullPath = storage_path('app/private/'.$fileExpense->stored_path);

        return response()->download(
            $fullPath,
            $fileExpense->original_name
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FileExpense $fileExpense)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FileExpense $fileExpense)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale,FileExpense $fileExpense)
    {
        //
        $id = $fileExpense->id;
        $fileExpense->delete();

        return redirect()
            ->route('file_expenses.index', ['locale' => app()->getLocale()])
            ->with('success', __('File deleted successfully.'));
    }

    public function parse($locale,FileExpense $fileExpense)
    {
        //
        $user = Auth::user();
        if ($fileExpense->user_id !== $user->id) {
            abort(403);
        }

        if ($fileExpense->converted || $fileExpense->parsed) {
            return redirect()
                ->route('file_expenses.index', ['locale' => app()->getLocale(), 'fileExpense' => $fileExpense->id])
                ->with('error', __('File failed to parse. Please try again.'));
        }

        $result = $this->expenseService->parse($fileExpense->stored_path, $fileExpense->id);    
        

        if ($result === 0) {
            return redirect()
                ->route('file_expenses.index', ['locale' => app()->getLocale(), 'fileExpense' => $fileExpense->id])
                ->with('error', __('Parse Limit Reached').' '.Carbon::parse($user->parsing_limit_refresh)->diffForHumans());
        }

        if ($result === 2) {
            return redirect()
                ->route('file_expenses.index', ['locale' => app()->getLocale(), 'fileExpense' => $fileExpense->id])
                ->with('error', __('Failed to parse file. Please try again.'));
        }

        if ($result === 400) {
            return redirect()
                ->route('file_expenses.index', ['locale' => app()->getLocale(), 'fileExpense' => $fileExpense->id])
                ->with('error', __('Failed to parse file. Please try again.'));
        }

        return redirect()
            ->route('file_expenses.review', ['locale' => app()->getLocale(), 'fileExpense' => $fileExpense->id])
            ->with('success', __('File successfully sent for parsing. You will be notified once the process is complete.'));
    }

    public function review($locale, FileExpense $fileExpense)
    {
        //
    }
}
