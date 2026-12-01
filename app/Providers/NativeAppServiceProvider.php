<?php

namespace App\Providers;

use App\Desktop\DesktopMode;
use Native\Desktop\Contracts\ProvidesPhpIni;
use Native\Desktop\Facades\Menu;
use Native\Desktop\Facades\Window;

/**
 * Desktop app entry point (NativePHP). On first launch the window shows the
 * setup screen (work locally or connect to a server); afterwards it opens
 * straight into the chosen mode. "Switch mode…" in the app menu goes back.
 */
class NativeAppServiceProvider implements ProvidesPhpIni
{
    public function boot(): void
    {
        $name = config('branding.name');

        Menu::create(
            Menu::app(),
            Menu::make(
                Menu::route('desktop.setup', __('Switch mode…')),
                Menu::separator(),
                Menu::reload(),
                Menu::devTools(),
            )->label($name),
            Menu::edit(),
            Menu::view(),
            Menu::window(),
        );

        Window::open()
            ->title($name)
            ->width(1280)
            ->height(820)
            ->minWidth(900)
            ->minHeight(600)
            ->rememberState()
            ->url(app(DesktopMode::class)->startUrl());
    }

    public function phpIni(): array
    {
        return [
            // Bank statement PDFs and AI parsing can take a while.
            'memory_limit' => '512M',
            'max_execution_time' => '120',
            'upload_max_filesize' => '20M',
            'post_max_size' => '25M',
        ];
    }
}
