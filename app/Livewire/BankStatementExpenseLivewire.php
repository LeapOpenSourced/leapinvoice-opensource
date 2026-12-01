<?php

namespace App\Livewire;

use App\Helpers\ExpenseDbHelper;
use App\Models\BankStatementExpense;
use App\Models\BankStatementFile;
use Auth;
use Livewire\Component;
use Session;
use App\Support\TenantQuery;

class BankStatementExpenseLivewire extends Component
{
    use ExpenseDbHelper;

    public $bankStatement_id;

    public $bankStatementFile;

    public $confirmingDelete = null; // ✅ important

    public $expenseCategories;

    public $userParsingLimit = 0;

    public $renewAt;

    public $showMatcher = false;

    public $selectedExpenseId = null;

    public $matcherSearch = '';

    public $matcherExpenses = [];

    public $expenses = [];

    public array $matchCounts = [];

    protected $listeners = [
        'loadMatchCounts' => 'loadMatchCounts',
    ];

    public function openMatcher($expenseId)
    {
        $this->selectedExpenseId = $expenseId;
        $currency = Auth::user()->default_currency;
        $expense = BankStatementExpense::where('bank_statement_file_id', $this->bankStatement_id)->where('id', $this->selectedExpenseId)
            ->orderBy('deleted_at')
            ->withTrashed()
            ->first();

        $this->matcherExpenses = [];
        $this->matcherExpenses = $this->retrieveExpensesRate($currency, $expense);

        $this->showMatcher = true;
        // $this->resetPage(); // reset pagination
    }

    public function closeMatcher()
    {
        $this->showMatcher = false;
        $this->selectedExpenseId = null;
        $this->matcherExpenses = [];

    }

    public function selectMatch($expenseIdToMatch)
    {

        $expense = BankStatementExpense::where('bank_statement_file_id', $this->bankStatement_id)->where('id', $this->selectedExpenseId)
            ->orderBy('deleted_at')
            ->withTrashed()
            ->first();

        $expense->expense_id = $expenseIdToMatch;

        $expense->save();
        $expense->delete();

        $this->showMatcher = false;
        $this->reloadPage();
    }

    public function mount($bankStatement_id)
    {
        $this->bankStatement_id = $bankStatement_id;
        $this->bankStatementFile = BankStatementFile::findOrFail($bankStatement_id);

        $this->expenseCategories = $this->retrieveExpensesCategories();
        $this->userParsingLimit = Auth::user()->parsing_limit;
        $this->renewAt = Auth::user()->parsing_limit_refresh;

        $this->reloadPage();

    }

    public function deleteExpense($id)
    {
        BankStatementExpense::findOrFail($id)->delete();
        // reset confirm state
        $this->confirmingDelete = null;
        $this->reloadPage();

        session()->flash('success', __('http_messages.expense_deleted'));
    }

    public function render()
    {
        return view('livewire.bank-statement-expense-livewire');
    }

    public function updateAll($categoryId)
    {

        BankStatementExpense::where('bank_statement_file_id', $this->bankStatement_id)
            ->update(['category_id' => $categoryId ?: null]);

        $this->reloadPage();

    }

    public function reloadPage()
    {
        $this->expenses = BankStatementExpense::where('bank_statement_file_id', $this->bankStatement_id)->whereNull('expense_id')->orderBy('deleted_at')->withTrashed()->get();
        $this->loadMatchCounts();
    }

    public function restoreExpense($id)
    {
        BankStatementExpense::withTrashed()->where('id', $id)->restore();
        $this->reloadPage();
    }

    public function updateCategory($expenseId, $categoryId)
    {
        $expense = BankStatementExpense::where('id', $expenseId)
            ->where('bank_statement_file_id', $this->bankStatement_id)
            ->firstOrFail();

        if ($expense->expense_id && $categoryId == '') {

            return;
        }

        $expense->update([
            'category_id' => $categoryId ?: null,
        ]);

        if ($expense->expense_id) {
            $this->updateExpenseCategory($expense->expense_id, $categoryId ?? null);
        }

        $this->reloadPage();
    }

    public function loadMatchCounts()
    {
        $expenses = BankStatementExpense::where('bank_statement_file_id', $this->bankStatement_id)
            ->withTrashed()
            ->get(['id', 'description', 'counterparty']);

        $db = $this->tenantDb();
        $slug = Session::get('tenant.slug');

        foreach ($expenses as $expense) {

            $this->matchCounts[$expense->id] = TenantQuery::table('expenses', $slug, 'c')
                ->leftJoin('expense_categories as co', fn ($j) => $j->on('co.id', '=', 'c.category')->where('co.tenant_slug', '=', $slug))
                ->where(function ($query) use ($expense) {
                    $query->whereLike('co.name', $expense->counterparty)
                        ->orWhereLike('co.description', $expense->description)
                        ->orWhereLike('c.note', $expense->description)
                        ->orWhereLike('c.expense_name', $expense->counterparty);

                })

                ->count();

            // IMPORTANT: push update per iteration
            // $this->dispatch('match-count-updated');
        }
    }
}
