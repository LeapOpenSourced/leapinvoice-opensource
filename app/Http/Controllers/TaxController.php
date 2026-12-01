<?php

namespace App\Http\Controllers;

use App\Helpers\TaxDbHelper;
use Illuminate\Http\Request;

class TaxController extends Controller
{
    use TaxDbHelper;

    //
    public function index($locale)
    {
        $taxes = $this->getTaxes(15);

        return view('tax.index', compact('taxes'));
    }

    public function create($locale)
    {
        return view('tax.create');
    }

    public function edit($locale, int $tax)
    {
        $tax = $this->getTax($tax);

        return view('tax.edit', compact('tax'));
    }

    public function update(Request $request, $locale, int $tax)
    {

        $validated = $request->validate([
            'tax_name' => ['required', 'string', 'max:255'],
            'tax_rate' => ['nullable', 'numeric', 'min:0'],

        ]);

        $payload = [
            'name' => $validated['tax_name'],
            'taxrate' => (float) ($validated['tax_rate'] ?? 0),
        ];

        $result = $this->updateTax($tax, $payload);

        if ($result) {
            return redirect()->route('tax.index', ['locale' => app()->getLocale()])
                ->with('status', __('http_messages.tax_updated'));
        }

        return redirect()->route('tax.index', ['locale' => app()->getLocale()])->with('error', __('http_messages.tax_error'));

    }

    public function store(Request $request, $locale)
    {
        $validated = $request->validate([
            'tax_name' => ['required', 'string', 'max:255'],
            'tax_rate' => ['nullable', 'numeric', 'min:0'],

        ]);

        $payload = [
            'name' => $validated['tax_name'],
            'taxrate' => (float) ($validated['tax_rate'] ?? 0),
        ];

        $result = $this->createTax($payload);

        if ($result) {
            return redirect()->route('tax.index', ['locale' => app()->getLocale()])
                ->with('status', __('http_messages.tax_created'));
        }

        return redirect()->route('tax.index', ['locale' => app()->getLocale()])->with('error', __('http_messages.tax_error'));

    }

    public function destroy(Request $request, $locale, int $tax)
    {
        $result = $this->removeTax($tax);

        if ($result === 2) {
            return redirect()->route('tax.index', ['locale' => app()->getLocale()])
                ->with('error', __('http_messages.tax_cannot_delete'));
        }

        if ($result) {
            return redirect()->route('tax.index', ['locale' => app()->getLocale()])->with('status', __('http_messages.tax_removed'));
        }

        return redirect()->route('tax.index', ['locale' => app()->getLocale()])->with('error', __('http_messages.tax_error'));
    }
}
