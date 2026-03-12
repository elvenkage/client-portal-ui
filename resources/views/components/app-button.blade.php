@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center rounded-xl font-semibold transition focus:outline-none focus:ring-2 focus:ring-offset-2';

    $variants = [
        'primary' => 'bg-slate-900 text-white hover:bg-slate-800 focus:ring-slate-300',
        'secondary' => 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 focus:ring-slate-300',
        'danger' => 'bg-rose-600 text-white hover:bg-rose-500 focus:ring-rose-300',
    ];

    $sizes = [
        'sm' => 'h-9 px-3 text-sm',
        'md' => 'h-11 px-4 text-sm',
        'lg' => 'h-12 px-5 text-sm',
    ];

    $classes = $base
        .' '.($variants[$variant] ?? $variants['primary'])
        .' '.($sizes[$size] ?? $sizes['md']);
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
