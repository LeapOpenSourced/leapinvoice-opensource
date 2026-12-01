<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class ResetParsingStatementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::where('parsing_limit_refresh', '<', now())
            ->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    $user->update([
                        'parsing_limit' => 3,
                        'parsing_limit_refresh' => now()->addDays(30),
                    ]);
                }
            });
    }
}
