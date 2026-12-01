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

    /**
     * Poll only while a bank statement is being parsed (or finished but not
     * yet announced). Polling on every page all the time kept the server
     * busy for nothing, which made the single-process desktop app sluggish.
     */
    public function shouldPoll(): bool
    {
        if (! auth()->check()) {
            return false;
        }

        return BankStatementFile::where('user_id', auth()->id())
            ->where(fn ($q) => $q->where('parsing', true)
                ->orWhere(fn ($q) => $q->where('parsed', true)->where('notified', false)))
            ->exists();
    }

    public function render()
    {
        return view('livewire.global-notifications', [
            'poll' => $this->shouldPoll(),
        ]);
    }
}
