<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CheckFreeUsageLimit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-free-usage-limit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        User::where('usage_refresh', '<', now())
            ->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    $user->update([
                        'usage_limit' => 5,
                        'usage_refresh' => now()->addDays(7),
                    ]);
                }
            });
    }
}
