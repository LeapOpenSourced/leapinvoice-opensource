@props(['accent' => 'text-teal-600', 'imgClass' => 'h-9 w-auto'])
@php
    $logo = \App\Support\Branding::url(config('branding.logo'));
    $name = \App\Support\Branding::name();
@endphp
@if ($logo)
    <img src="{{ $logo }}" alt="{{ $name }}" {{ $attributes->merge(['class' => $imgClass]) }}>
@elseif ($name === 'LeapInvoice')
    <span {{ $attributes }}>Leap<span class="{{ $accent }}">Invoice</span></span>
@else
    <span {{ $attributes }}>{{ $name }}</span>
@endif
