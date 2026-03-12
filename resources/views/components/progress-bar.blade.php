@props([
    'value' => 0,
    'height' => 'h-2',
    'track' => 'bg-slate-100',
    'fill' => 'bg-slate-900',
])

@php
    $safeValue = max(0, min(100, (int) $value));
@endphp

<div class="{{ $height }} w-full rounded-full {{ $track }}">
    <div class="{{ $height }} rounded-full {{ $fill }}" style="width: {{ $safeValue }}%"></div>
</div>
