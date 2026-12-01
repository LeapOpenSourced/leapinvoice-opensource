<?php

namespace App\Livewire;

use App\Helpers\ExpenseDbHelper;
use App\Models\FileExpense;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class FileExpensesLiveWire extends Component
{

   use ExpenseDbHelper;
    use WithFileUploads;
    use WithPagination;

    public $file;

    protected $paginationTheme = 'tailwind';

    public $show = false;

    public function mount() {}

    public function close()
    {
        $this->show = false;
    }

    public function render()
    {
        $fileExpenses = FileExpense::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);


        return view('livewire.file-expenses-live-wire', [
            'fileExpenses' => $fileExpenses,
        ]);
    }

    public function getHasProcessingProperty()
    {
        return FileExpense::where('user_id', auth()->id())
            ->where('parsed', false)
            ->where('parsing', true)
            ->exists();
    }

}
