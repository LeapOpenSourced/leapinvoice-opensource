<?php

namespace App\Http\Controllers;

use App\Helpers\CustomerDbHelper;
use App\Helpers\ExpenseDbHelper;
use Illuminate\Http\Request;

class PaymentModeController extends Controller
{
    use CustomerDbHelper;

    //
    use ExpenseDbHelper;

    public function index(Request $request, $locale)
    {
        $payment_modes = $this->getPaymentModes(false, 15);

        return view('expenses.payment-modes.index', compact(['payment_modes']));
    }

    public function create($locale)
    {
        if (! $this->hasPaymentModes()) {
            return view('expenses.payment-modes.create-payment-required', ['from' => 'payment']);
        }

        return view('expenses.payment-modes.create-payment', ['locale' => app()->getLocale()]);
    }

    public function store(Request $request, $locale)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_default' => ['nullable', 'bool'],

        ]);

        $payload = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'selected_by_default' => $validated['is_default'] ?? 0,
        ];

        $result = $this->createPaymentMode($payload);

        if ($result) {
            if ($request->input('from') === 'invoice') {
                return redirect()
                    ->route('invoices.create', ['locale' => app()->getLocale()])
                    ->with('status', __('http_messages.payment_mode_created'));
            }

            if ($request->input('from') === 'settings') {
                return redirect()
                    ->route('profile.edit', ['locale' => app()->getLocale()])
                    ->with('status', __('http_messages.payment_mode_created'))
                    ->with('current_page', 'invoice');
            }

            return redirect()->route('modes.index', ['locale' => app()->getLocale()])->with('status', __('http_messages.payment_mode_created'));
        }

        return redirect()->route('modes.index', ['locale' => app()->getLocale()])->with('error', __('http_messages.payment_mode_error'));

    }

    public function destroy(Request $request, $locale, int $mode)
    {
        $result = $this->removeMode($mode);

        $from = $request->input('from');
        $profileRedirect = redirect()
            ->route('profile.edit', ['locale' => app()->getLocale()])
            ->with('current_page', 'invoice');

        if ($result === 2) {
            return $from === 'settings'
                ? $profileRedirect->with('error', __('http_messages.payment_mode_cannot_delete'))
                : redirect()->route('modes.index', ['locale' => app()->getLocale()])->with('error', __('http_messages.payment_mode_cannot_delete'));
        }

        if ($result) {
            return $from === 'settings'
                ? $profileRedirect->with('status', __('http_messages.payment_mode_removed'))
                : redirect()->route('modes.index', ['locale' => app()->getLocale()])->with('status', __('http_messages.payment_mode_removed'));
        }

        return $from === 'settings'
            ? $profileRedirect->with('error', __('http_messages.payment_mode_error'))
            : redirect()->route('modes.index', ['locale' => app()->getLocale()])->with('error', __('http_messages.payment_mode_error'));
    }

    public function edit(Request $request, $locale, int $mode)
    {
        $payment_mode = $this->getPaymentMode($mode);

        return view('expenses.payment-modes.edit', compact('payment_mode'));
    }

    public function update(Request $request, $locale, int $mode)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_default' => ['nullable', 'bool'],

        ]);

        $payload = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'selected_by_default' => $validated['is_default'] ?? 0,
        ];

        $result = $this->updatePaymentMode($mode, $payload);

        if ($result) {
            return redirect()->route('modes.index', ['locale' => app()->getLocale()])->with('status', __('http_messages.payment_mode_updated'));
        }

        return redirect()->route('modes.index', ['locale' => app()->getLocale()])->with('error', __('http_messages.payment_mode_error'));

    }
}
