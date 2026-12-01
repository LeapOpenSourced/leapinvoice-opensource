<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ResetParsingLimit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:reset-parsing-limit';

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
        User::where('parsing_limit_refresh', '<', now())
            ->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    $user->update([
                        'parsing_limit' => 3,
                        'scan_limit' => 20,
                        'parsing_limit_refresh' => now()->addDays(30),
                    ]);
                }
            });
    }
}
