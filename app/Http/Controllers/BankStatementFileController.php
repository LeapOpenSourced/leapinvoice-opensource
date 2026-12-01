<?php

namespace App\Http\Controllers;

use App\Contracts\BankStatementContract;
use App\Helpers\CustomerDbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Models\BankStatementExpense;
use App\Models\BankStatementFile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class BankStatementFileController extends Controller
{
    use CustomerDbHelper;
    use ExpenseDbHelper;

    public BankStatementContract $bankStatementService;

    public function __construct(BankStatementContract $bankStatementContract)
    {
        $this->bankStatementService = $bankStatementContract;
    }

    /**
     * Display a listing of the resource.
     */
    public function index($locale)
    {
        //
        return view('bank_statements.index');
    }

    public function review($locale, BankStatementFile $bankStatementFile)
    {
        if ($bankStatementFile->expenses()->count() == 0) {
            $bankStatementFile->parsed = false;
            $bankStatementFile->save();

            return redirect()
                ->route('bank_statements.index', ['locale' => app()->getLocale()])
                ->with('error', __('bank_expense.please_parse_first'));
        }

        return view('bank_statements.expenses', compact('bankStatementFile'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function remove($locale, BankStatementExpense $bankStatementExpense)
    {
        $id = $bankStatementExpense->bankStatementFile;
        $bankStatementExpense->delete();

        return redirect()
            ->route('bank_statements.review', ['locale' => app()->getLocale(), 'bankStatementFile' => $id])
            ->with('success', __('bank_expense.expense_removed'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $locale)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:pdf|max:1024',
        ]);

        $file = $request->file('file');
        $user = Auth::user();

        $path = $file->store("{$user->id}/bank_statements", 'local');

        $is_save = BankStatementFile::create([
            'user_id' => $user->id,
            'original_name' => $file->getClientOriginalName(),
            'stored_path' => $path,
            'tenant_id' => $user->tenant_id,
            'extension' => $file->getClientOriginalExtension(),
        ]);

        if (! $is_save) {
            return redirect()
                ->route('bank_statements.index', ['locale' => app()->getLocale()])
                ->with('error', __('bank_expense.bank_statement_failed_to_save'));
        }

        return redirect()
            ->route('bank_statements.index', ['locale' => app()->getLocale()])
            ->with('success', __('bank_expense.bank_statement_saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, BankStatementFile $bankStatementFile)
    {
        $user = Auth::user();
        if ($bankStatementFile->user_id !== $user->id) {
            abort(403);
        }
        $fullPath = storage_path('app/private/'.$bankStatementFile->stored_path);

        return response()->download(
            $fullPath,
            $bankStatementFile->name
        );
    }

    public function parse($locale, BankStatementFile $bankStatementFile)
    {
        $user = Auth::user();

        if ($bankStatementFile->converted || $bankStatementFile->parsed) {
            return redirect()
                ->route('bank_statements.index', ['locale' => app()->getLocale(), 'bankStatementFile' => $bankStatementFile->id])
                ->with('error', __('bank_expense.failed_to_parse'));
        }
        $result = $this->bankStatementService->parse($bankStatementFile->stored_path, $bankStatementFile->id);

        if ($result === 0) {
            return redirect()
                ->route('bank_statements.index', ['locale' => app()->getLocale(), 'bankStatementFile' => $bankStatementFile->id])
                ->with('error', __('bank_expense.parse_limit_reached').' '.Carbon::parse($user->parsing_limit_refresh)->diffForHumans());
        }

        if ($result === 2) {
            return redirect()
                ->route('bank_statements.index', ['locale' => app()->getLocale(), 'bankStatementFile' => $bankStatementFile->id])
                ->with('error', __('bank_expense.failed_to_parse'));
        }

        if ($result === 400) {
            return redirect()
                ->route('bank_statements.index', ['locale' => app()->getLocale(), 'bankStatementFile' => $bankStatementFile->id])
                ->with('error', __('bank_expense.failed_to_parse'));
        }

        return redirect()
            ->route('bank_statements.review', ['locale' => app()->getLocale(), 'bankStatementFile' => $bankStatementFile->id])
            ->with('success', __('bank_expense.bank_statement_parsed'));
    }

    public function to_expense($locale, BankStatementFile $bankStatementFile)
    {
        $expenses = $bankStatementFile->expenses()->whereNotNull('category_id')->get();
        $currencies = $this->retrieveCurrencies(customArray: true);
        $slug = Session::get('tenant.slug');
        // force create bank statement paymentmode
        $payload = [
            'name' => 'Bank Statement',
            'description' => 'Bank Statement',
            'selected_by_default' => 0,
        ];

        $payment_mode = $this->createPaymentModeOverride($payload);

        foreach ($expenses as $expense) {
            $payload = array_filter([
                'expense_name' => $expense->counterparty ?? 'Unknown Expense',
                'note' => $expense->description ?? '',
                'category' => $expense->category_id,
                'amount' => $expense->amount ?? 0,
                'date' => $expense->transaction_date ?? now(),
                'clientid' => $expense->reference_no ?? 0,
                'currency' => $currencies[$expense->currency] ?? $currencies['USD'] ?? null,
                'tax' => $expense->tax ?? 0,
                'tax2' => $expense->total_tax ?? 0,
                'addedfrom' => 4,
                'billable' => false,
                'project_id' => $bankStatementFile->id,
                'create_invoice_billable' => 0,
                'dateadded' => $expense->date ?? now(),
                'paymentmode' => $payment_mode ?? 'Bank Statement',
                'reference_no' => '',
                'recurring' => null,
                'repeat_every_custom' => null,
                'repeat_type_custom' => null,
            ], static fn ($value) => $value !== null && $value !== '');
            $id = $this->createExpense($payload);

            // Remove pending expenses if submitted
            $expense->update([
                'expense_id' => $id,
                'slug' => $slug,
            ]);
        }

        $bankStatementFile->expenses()->onlyTrashed()->forceDelete();
        $bankStatementFile->converted = true;
        $bankStatementFile->save();

        // $this->bankStatementService->delete($bankStatementFile);
        return redirect()
            ->route('bank_statements.index', ['locale' => app()->getLocale()])
            ->with('success', __('bank_expense.bank_statement_converted'));

    }

    public function to_expense_match(Request $request, $locale, BankStatementFile $bankStatementFile)
    {
        $selectedExpense = $request->target_expense;
        $targetExpense = $request->expense_id;
        $currencies = $this->retrieveCurrencies(customArray: true);
        $slug = Session::get('tenant.slug');
        // force create bank statement paymentmode
        $payload = [
            'name' => 'Bank Statement',
            'description' => 'Bank Statement',
            'selected_by_default' => 0,
        ];

        $expense = BankStatementExpense::where('bank_statement_file_id', '=', $bankStatementFile->id)->where('id', $targetExpense)->first();

        if (! $expense) {
            abort(404);
        }

        $perfex_expense = $this->retrieveExpense($selectedExpense);

        $payment_mode = $this->createPaymentModeOverride($payload);

        $payload = array_filter([
            'expense_name' => $expense->counterparty ?? 'Unknown Expense',
            'note' => $expense->description ?? '',
            'category' => $perfex_expense->category ?? 0,
            'amount' => $expense->amount ?? 0,
            'date' => $expense->transaction_date ?? now(),
            'clientid' => $selectedExpense ?? 0,
            'currency' => $currencies[$expense->currency] ?? $currencies['USD'] ?? null,
            'tax' => $expense->tax ?? 0,
            'tax2' => $expense->total_tax ?? 0,
            'addedfrom' => 4,
            'billable' => false,
            'project_id' => $bankStatementFile->id,
            'create_invoice_billable' => 0,
            'dateadded' => $expense->date ?? now(),
            'paymentmode' => $payment_mode ?? 'Bank Statement',
            'reference_no' => '',
            'recurring' => null,
            'repeat_every_custom' => null,
            'repeat_type_custom' => null,
        ], static fn ($value) => $value !== null && $value !== '');
        $id = $this->createExpense($payload);

        // Remove pending expenses if submitted
        $expense->update([
            'expense_id' => $selectedExpense,
            'slug' => $slug,
        ]);

        $expense->delete();

        // $this->bankStatementService->delete($bankStatementFile);
        return redirect()
            ->route('bank_statements.review', ['locale' => app()->getLocale(), 'bankStatementFile' => $bankStatementFile->id])
            ->with('success', __('Expense matched.'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BankStatementFile $bankStatementFile)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BankStatementFile $bankStatementFile)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, BankStatementFile $bankStatementFile)
    {
        //

        $this->bankStatementService->delete($bankStatementFile);

        return redirect()
            ->route('bank_statements.index', ['locale' => app()->getLocale()])
            ->with('success', __('bank_expense.bank_statement_deleted'));
    }
}
