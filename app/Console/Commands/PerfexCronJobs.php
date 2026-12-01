<?php

namespace App\Console\Commands;

use Http;
use Illuminate\Console\Command;
use Log;

class PerfexCronJobs extends Command
{
    protected $signature = 'app:perfex-cron-jobs';

    protected $description = 'Trigger Perfex cron jobs';

    public function handle()
    {
        $url = config('services.perfex_crm.cron_url');

        if (blank($url)) {
            $this->warn('PERFEX_CRON_URL is not set; nothing to do.');

            return 0;
        }

        try {
            $response = Http::timeout(60)->get($url);

            if ($response->successful()) {
                $this->info('Perfex cron executed successfully.');
                Log::info('Perfex cron executed successfully.');
            } else {
                $this->error('Perfex cron failed: '.$response->status());
                Log::error('Perfex cron failed: '.$response->status());
            }
        } catch (\Exception $e) {
            $this->error('Error calling Perfex cron: '.$e->getMessage());
            Log::error('Error calling Perfex cron: '.$e->getMessage());
        }
    }
}
