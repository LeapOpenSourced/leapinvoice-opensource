<?php

namespace App\Livewire;

use App\Helpers\CustomerDbHelper;
use App\Models\Template;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TemplateForm extends Component
{
    use CustomerDbHelper;

    public $name;

    public $description;

    public $countrySelected;

    public $payment_modes = [];

    public $expense_categories = [];

    public $taxes = [];

    public $countries = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',

        'country' => 'required|integer',

        'payment_modes.*.name' => 'required|string|max:100',
        'payment_modes.*.description' => 'nullable|string|max:255',

        'expense_categories.*.name' => 'required|string|max:100',
        'expense_categories.*.description' => 'nullable|string|max:255',
        'expense_categories.*.vat_deductible_rate' => 'nullable|numeric|min:0|max:100',

        'taxes.*.name' => 'required|string|max:100',
        'taxes.*.rate' => 'required|numeric|min:0',
    ];

    public ?int $templateId = null;

    public function mount($templateId = null)
    {
        $this->payment_modes = [
            ['name' => '', 'description' => ''],
        ];

        $this->expense_categories = [
            ['name' => '', 'description' => '', 'vat_deductible_rate' => 0],
        ];

        $this->taxes = [
            ['name' => '', 'rate' => ''],
        ];

        if ($templateId) {
            $template = Template::findOrFail($templateId);

            $this->name = $template->name;
            $this->description = $template->description;
            $this->payment_modes = $template->payment_modes ?? [];
            $this->expense_categories = $template->expense_categories ?? [];
            $this->taxes = $template->taxes ?? [];

            $this->countrySelected = $template->country;
        }

        $this->countries = $this->retrieveCountries();
    }

    /* ---------------- Payment Modes ---------------- */
    public function addPaymentMode()
    {
        $this->payment_modes[] = ['name' => '', 'description' => ''];
    }

    public function removePaymentMode($index)
    {
        unset($this->payment_modes[$index]);
        $this->payment_modes = array_values($this->payment_modes);
    }

    /* ---------------- Expense Categories ---------------- */
    public function addExpenseCategory()
    {
        $this->expense_categories[] = ['name' => '', 'description' => '', 'vat_deductible_rate' => 0];
    }

    public function removeExpenseCategory($index)
    {
        unset($this->expense_categories[$index]);
        $this->expense_categories = array_values($this->expense_categories);
    }

    /* ---------------- Taxes ---------------- */
    public function addTax()
    {
        $this->taxes[] = ['name' => '', 'rate' => ''];
    }

    public function removeTax($index)
    {
        unset($this->taxes[$index]);
        $this->taxes = array_values($this->taxes);
    }

    /* ---------------- Save ---------------- */
    public function save()
    {
        $this->validate();
        $user = Auth::user();

        if (! $user->is_admin) {
            $this->dispatch('templateSaved');

            return;
        }

        Template::updateOrCreate(
            ['id' => $this->templateId],
            [
                'name' => $this->name,
                'description' => $this->description,
                'payment_modes' => $this->payment_modes,
                'expense_categories' => $this->expense_categories,
                'taxes' => $this->taxes,
                'country' => $this->countrySelected,
            ]
        );

        $this->dispatch('templateSaved');
    }

    public function render()
    {
        return view('livewire.template-form');
    }
}
