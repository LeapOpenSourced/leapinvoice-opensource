<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class DeployTenants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:deploy-tenants';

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
        $this->info('Starting tenant deployment…');

        if (blank(config('app.deploy.url'))) {
            $this->warn('DEPLOY_API_URL is not set; nothing to do.');

            return 0;
        }

        try {
            $response = Http::timeout(10)->get(config('app.deploy.url'));

            if ($response->successful()) {
                $this->info('Perfex deploy endpoint triggered successfully.');
            } else {
                $this->warn('Perfex deploy endpoint responded with status: '.$response->status());
            }
        } catch (\Throwable $e) {
            $this->error('Failed to trigger deploy: '.$e->getMessage());

            return Command::FAILURE;
        }

        $this->info('Deploy command finished.');

        return Command::SUCCESS;
    }
}
