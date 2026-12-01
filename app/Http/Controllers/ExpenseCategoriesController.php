<?php

namespace App\Http\Controllers;

use App\Helpers\CustomerDbHelper;
use App\Helpers\ExpenseDbHelper;
use App\Services\EconomicService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseCategoriesController extends Controller
{
    use CustomerDbHelper;
    use ExpenseDbHelper;
    //

    public function index($locale)
    {
        $categories = $this->retrieveExpensesCategories(false, 15);

        return view('expenses.category.index', compact(['categories']));
    }

    public function destroy(Request $request, $locale, int $category)
    {
        $result = $this->removeCategory($category);

        if ($result === 2) {
            return redirect()->route('expense.categories.index', ['locale' => app()->getLocale()])->with('error', __('http_messages.expense_cannot_delete'));
        }

        if ($result) {
            $this->deleteExpenseCategoryVatRate($category);

            return redirect()->route('expense.categories.index', ['locale' => app()->getLocale()])->with('status', __('http_messages.expense_deleted'));
        }

        return redirect()->route('expense.categories.index', ['locale' => app()->getLocale()])->with('error', __('http_messages.expense_error'));
    }

    public function edit($locale, int $expense)
    {
        $category = $this->getExpenseCategory($expense);

        $user = Auth::user();
        $economicAccounts = [];
        if ($user->hasEconomic()) {
            try {
                $service = EconomicService::fromUser($user);
                $resp = $service->getAccounts();
                if ($resp->successful()) {
                    $economicAccounts = array_filter(
                        $resp->json('collection') ?? [],
                        fn ($a) => ($a['accountType'] ?? '') === 'profitAndLoss' && ($a['debitCredit'] ?? '') === 'debit'
                    );
                }
            } catch (\Throwable) {
            }
        }

        return view('expenses.category.edit', compact('category', 'economicAccounts'));
    }

    public function update(Request $request, $locale, int $expense)
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'vat_deductible_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'economic_account_number' => ['nullable', 'integer', 'min:1'],
        ]);

        $payload = [
            'name' => $validated['category_name'],
            'description' => $validated['description'],
        ];

        $result = $this->updateCategory($expense, $payload);
        if ($result) {
            $this->upsertExpenseCategoryVatRate($expense, (float) ($validated['vat_deductible_rate'] ?? 0));
            $this->upsertExpenseCategoryEconomicAccount($expense, isset($validated['economic_account_number']) ? (int) $validated['economic_account_number'] : null);

            return redirect()->route('expense.categories.index', ['locale' => app()->getLocale()])->with('status', __('http_messages.expense_updated'));
        }

        return redirect()->route('expense.categories.index', ['locale' => app()->getLocale()])->with('error', __('http_messages.expense_error'));
    }

    public function importFromEconomic(Request $request, $locale)
    {
        $user = Auth::user();

        if (! $user->hasEconomic()) {
            return back()->withErrors(['error' => 'E-conomic is not connected.']);
        }

        try {
            $service = EconomicService::fromUser($user);
            $synced = $this->syncExpenseCategoriesFromEconomic($service);

            return redirect()
                ->route('expense.categories.index', ['locale' => app()->getLocale()])
                ->with('status', "Synced {$synced} expense categories from e-conomic.");

        } catch (\Throwable $e) {
            return back()->with('error', 'E-conomic sync failed: '.$e->getMessage());
        }
    }
}
