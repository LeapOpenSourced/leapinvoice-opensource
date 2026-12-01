<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class ScanTranslations extends Command
{
    protected $signature = 'lang:scan';

    protected $description = 'Scan Blade files for hardcoded strings';

    public function handle()
    {
        $path = resource_path('views');
        $this->info('Scanning Blade views...');

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $content = file_get_contents($file->getPathname());

            // Match plain text between tags
            preg_match_all('/>([^<>{}{@][^<]+)</', $content, $matches);

            foreach ($matches[1] as $text) {
                $text = trim($text);

                if (
                    strlen($text) > 2 &&
                    ! str_contains($text, '__(') &&
                    ! str_contains($text, '@lang')
                ) {
                    $this->line("📄 {$file->getFilename()} → \"{$text}\"");
                }
            }
        }

        $this->info('Scan complete.');
    }
}
