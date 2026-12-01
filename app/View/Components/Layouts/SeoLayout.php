<?php

namespace App\View\Components\Layouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SeoLayout extends Component
{
    public function __construct(
        public string $title,
        public string $description,
        public string $canonical,
        public ?string $ogImage = null,
        public ?string $structuredData = null,
        public string $robots = 'index, follow',
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.layouts.seo-layout');
    }
}
