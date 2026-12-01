<?php

namespace App\Livewire;

use App\Models\BankStatementFile;
use Livewire\Component;

class GlobalNotifications extends Component
{
    public array $notifications = [];

    public function checkNotifications()
    {
        $statements = BankStatementFile::where('user_id', auth()->id())
            ->where('parsed', true)
            ->where('notified', false)
            ->latest()
            ->get();

        foreach ($statements as $statement) {

            $this->notifications[] = [
                'id' => $statement->id,
                'message' => $statement->original_name.' parsed successfully.',
            ];

            $statement->update([
                'notified' => true,
            ]);
        }
    }

    public function remove($index)
    {
        unset($this->notifications[$index]);

        $this->notifications = array_values($this->notifications);
    }

    public function render()
    {
        return view('livewire.global-notifications');
    }
}
