{{-- Brand colours, icons and theme colour from config/branding.php --}}
<style>{!! \App\Support\Branding::cssVariables() !!}</style>
<meta name="theme-color" content="{{ \App\Support\Branding::hex(600) }}">
@if ($favicon = \App\Support\Branding::url(config('branding.favicon')))
    <link rel="icon" href="{{ $favicon }}" sizes="any">
@endif
@if ($faviconSvg = \App\Support\Branding::url(config('branding.favicon_svg')))
    <link rel="icon" href="{{ $faviconSvg }}" type="image/svg+xml">
@endif
@if ($touchIcon = \App\Support\Branding::url(config('branding.apple_touch_icon')))
    <link rel="apple-touch-icon" href="{{ $touchIcon }}">
@endif
