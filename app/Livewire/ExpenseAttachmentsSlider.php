<?php

namespace App\Livewire;

use App\Helpers\ExpenseDbHelper;
use App\Models\ExpenseAttachment;
use Livewire\Component;

class ExpenseAttachmentsSlider extends Component
{
    public $expenseId;

    public $attachments = [];

    public $show = false;

    use ExpenseDbHelper;

    protected $listeners = [
        'expenseAttachments:show' => 'open', // frontend dispatch listens to this
    ];

    public function open($expenseId)
    {
        $this->expenseId = $expenseId;
        $this->loadAttachments();
        $this->show = true;
    }

    public function close()
    {
        $this->show = false;
    }

    public function loadAttachments()
    {
        if ($this->expenseId) {

            $this->attachments = $this->getExpenseAttachments($this->expenseId);
        }
    }

    public function deleteAttachment($attachmentId)
    {
        $attachment = ExpenseAttachment::findOrFail($attachmentId);
        \Storage::disk($attachment->disk)->delete($attachment->file_path);
        $attachment->delete();

        $this->loadAttachments();
    }

    public function render()
    {
        return view('livewire.expense-attachments-slider');
    }
}
