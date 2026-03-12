@props([
    'label',
    'icon' => 'home',
    'url' => '#',
    'active' => false,
])

@php
    $baseClasses = 'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition';
    $stateClasses = $active
        ? 'bg-slate-900 text-white shadow-sm'
        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
@endphp

<a
    href="{{ $url }}"
    class="{{ $baseClasses }} {{ $stateClasses }}"
    :class="sidebarCollapsed ? 'justify-center px-2' : ''"
    @if($active) aria-current="page" @endif
    :title="sidebarCollapsed ? '{{ $label }}' : ''"
>
    <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center">
        @switch($icon)
            @case('home')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 11 9-7 9 7m-2 2v8a1 1 0 0 1-1 1h-4v-6H10v6H6a1 1 0 0 1-1-1v-8" /></svg>
                @break
            @case('folder')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7.5A2.5 2.5 0 0 1 5.5 5h4l2 2H18.5A2.5 2.5 0 0 1 21 9.5v7A2.5 2.5 0 0 1 18.5 19h-13A2.5 2.5 0 0 1 3 16.5v-9Z" /></svg>
                @break
            @case('flag')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 21V4m0 0h10l-2.5 4L15 12H5" /></svg>
                @break
            @case('checklist')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 6 1.5 1.5L13 5m-4 7 1.5 1.5L13 11m-4 7 1.5 1.5L13 17m4-11h3m-3 6h3m-3 6h3" /></svg>
                @break
            @case('calendar')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v3m8-3v3m-11 4h14M5 7h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z" /></svg>
                @break
            @case('files')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h8l5 5v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm8 0v5h5" /></svg>
                @break
            @case('bell')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.86 17.08a2 2 0 0 0 1.76 1.05h1.76a1 1 0 0 0 .71-1.7l-.47-.47a2 2 0 0 1-.58-1.41V11a6 6 0 1 0-12 0v3.56a2 2 0 0 1-.58 1.41l-.47.47a1 1 0 0 0 .71 1.7h1.76a2 2 0 0 0 1.76-1.05m5.64 0H9.22" /></svg>
                @break
            @case('activity')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12h4l3-7 4 14 3-7h4" /></svg>
                @break
            @case('users')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" /></svg>
                @break
            @case('team')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m18 0v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75M10 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z" /></svg>
                @break
            @case('settings')
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.5 3.8a1 1 0 0 1 .98-.8h1.04a1 1 0 0 1 .98.8l.35 1.6a6.97 6.97 0 0 1 1.44.59l1.38-.86a1 1 0 0 1 1.25.18l.74.74a1 1 0 0 1 .18 1.25l-.86 1.38c.24.46.44.95.59 1.44l1.6.35a1 1 0 0 1 .8.98v1.04a1 1 0 0 1-.8.98l-1.6.35a6.97 6.97 0 0 1-.59 1.44l.86 1.38a1 1 0 0 1-.18 1.25l-.74.74a1 1 0 0 1-1.25.18l-1.38-.86c-.46.24-.95.44-1.44.59l-.35 1.6a1 1 0 0 1-.98.8h-1.04a1 1 0 0 1-.98-.8l-.35-1.6a6.97 6.97 0 0 1-1.44-.59l-1.38.86a1 1 0 0 1-1.25-.18l-.74-.74a1 1 0 0 1-.18-1.25l.86-1.38a6.97 6.97 0 0 1-.59-1.44l-1.6-.35a1 1 0 0 1-.8-.98v-1.04a1 1 0 0 1 .8-.98l1.6-.35c.15-.49.35-.98.59-1.44l-.86-1.38a1 1 0 0 1 .18-1.25l.74-.74a1 1 0 0 1 1.25-.18l1.38.86c.46-.24.95-.44 1.44-.59l.35-1.6ZM12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z" /></svg>
                @break
            @default
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke-width="1.8" /></svg>
        @endswitch
    </span>
    <span x-show="!sidebarCollapsed" x-cloak>{{ $label }}</span>
</a>
