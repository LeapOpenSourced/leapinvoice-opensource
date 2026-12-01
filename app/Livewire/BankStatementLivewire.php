<?php

namespace App\Livewire;

use App\Helpers\ExpenseDbHelper;
use App\Models\BankStatementFile;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class BankStatementLivewire extends Component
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
        $statements = BankStatementFile::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('livewire.bank-statement-livewire', [
            'bankStatements' => $statements, 'expenses' => $this->getAllExpenses(),
        ]);
    }

    public function getHasProcessingProperty()
    {
        return BankStatementFile::where('user_id', auth()->id())
            ->where('parsed', false)
            ->where('parsing', true)
            ->exists();
    }
}
