@props([
    'variant' => 'light', // light | dark | icon
    'size' => 'md',       // sm | md | lg
    'class' => '',
])

@php
    $heights = [
        'sm' => 'h-8',
        'md' => 'h-9 sm:h-10',
        'lg' => 'h-11',
    ];
    $heightClass = $heights[$size] ?? $heights['md'];

    $src = match ($variant) {
        'dark' => asset('images/brand/logo-horizontal-dark.svg'),
        'icon' => asset('images/brand/logo-icon.svg'),
        default => asset('images/brand/logo-horizontal-light.svg'),
    };
@endphp

<img
    src="{{ $src }}"
    alt="EVENTLOGIX"
    {{ $attributes->merge(['class' => "{$heightClass} w-auto max-w-full object-contain select-none {$class}"]) }}
>
