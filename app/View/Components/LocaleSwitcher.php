<?php

namespace App\View\Components;

use App\Enums\Language\Translation;
use Illuminate\View\Component;

class LocaleSwitcher extends Component
{
    public array $locales;

    public string $current;

    public array $flags;

    public function __construct()
    {
        $this->locales = Translation::values(); // ['en','da','pl','hu','sv','no']
        $this->current = app()->getLocale();

        // Map flags for each locale
        $this->flags = [
            'en' => '🇺🇸',
            'da' => '🇩🇰',
            'pl' => '🇵🇱',
            'hu' => '🇭🇺',
            'sv' => '🇸🇪',
            'no' => '🇳🇴',
        ];
    }

    public function render()
    {
        return view('components.locale-switcher');
    }
}
