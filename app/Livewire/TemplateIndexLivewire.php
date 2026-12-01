<?php

namespace App\Livewire;

use App\Helpers\ExpenseDbHelper;
use App\Helpers\TaxDbHelper;
use App\Models\Template;
use Auth;
use Livewire\Component;

class TemplateIndexLivewire extends Component
{
    use ExpenseDbHelper, TaxDbHelper;

    /* =======================
     |  STATE
     ======================= */

    public bool $showForm = false;

    public bool $previewOpen = false;

    public bool $deleteOpen = false;

    public ?int $editingTemplateId = null;

    public ?int $previewModalId = null;

    public ?int $deleteId = null;

    protected $listeners = [
        'templateSaved' => 'refreshList',
        'apply-template' => 'applyTemplate',
    ];

    /* =======================
     |  FORM
     ======================= */

    public function openForm(): void
    {
        $this->resetModals();
        $this->showForm = true;
    }

    public function editTemplate(int $id): void
    {
        $this->resetModals();
        $this->editingTemplateId = $id;
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->editingTemplateId = null;
    }

    /* =======================
     |  PREVIEW
     ======================= */

    public function showPreviewModal(int $id): void
    {
        $this->resetModals();
        $this->previewModalId = $id;
        $this->previewOpen = true;
    }

    public function closePreviewModal(): void
    {
        $this->previewOpen = false;
        $this->previewModalId = null;
    }

    /* =======================
     |  DELETE
     ======================= */

    public function confirmDelete(int $id): void
    {
        $this->resetModals();
        $this->deleteId = $id;
        $this->deleteOpen = true;
    }

    public function cancelDelete(): void
    {
        $this->deleteOpen = false;
        $this->deleteId = null;
    }

    public function deleteTemplate(): void
    {
        if (! $this->deleteId) {
            return;
        }

        Template::findOrFail($this->deleteId)->delete();

        $this->cancelDelete();
        session()->flash('success', __('http_messages.template_deleted_success'));
    }

    /* =======================
     |  APPLY
     ======================= */

    public function applyTemplate(int $id): void
    {
        $template = Template::findOrFail($id);

        if ($template->payment_modes) {
            $this->setPaymentModeLive($template->payment_modes);
        }

        if ($template->taxes) {
            $this->setTaxesLive($template->taxes);
        }

        if ($template->expense_categories) {
            $this->setExpenseCategoriesLive($template->expense_categories);
        }

        session()->flash('success', __('http_messages.template_applied_success'));
    }

    /* =======================
     |  RESET
     ======================= */

    private function resetModals(): void
    {
        $this->reset([
            'showForm',
            'previewOpen',
            'deleteOpen',
            'editingTemplateId',
            'previewModalId',
            'deleteId',
        ]);
    }

    public function refreshList(): void
    {
        $this->resetModals();
    }

    /* =======================
     |  RENDER
     ======================= */

    public function render()
    {
        if (Auth::user()->is_admin) {
            return view('livewire.template-index-livewire', [
                'templates' => Template::latest()->get(),
            ]);
        }

        return view('livewire.template-index-livewire', [
            'templates' => Template::where('country', Auth::user()->country)->latest()->get(),
        ]);
    }

    /* =======================
     |  HELPERS
     ======================= */

    private function setExpenseCategoriesLive(array $categories): void
    {
        foreach ($categories as $c) {
            $categoryId = $this->createExpenseCategory([
                'name' => $c['name'],
                'description' => $c['description'] ?? '',
            ]);

            if ($categoryId) {
                $this->upsertExpenseCategoryVatRate((int) $categoryId, (float) ($c['vat_deductible_rate'] ?? 0));
            }
        }
    }

    private function setPaymentModeLive(array $modes): void
    {
        foreach ($modes as $m) {
            $this->createPaymentMode([
                'name' => $m['name'],
                'description' => $m['description'] ?? '',
                'selected_by_default' => 0,
            ]);
        }
    }

    private function setTaxesLive(array $taxes): void
    {
        foreach ($taxes as $t) {
            $this->createTax([
                'name' => $t['name'],
                'taxrate' => $t['rate'] ?? 0,
            ]);
        }
    }
}
