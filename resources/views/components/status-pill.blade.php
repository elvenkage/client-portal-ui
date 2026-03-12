@props(['value'])

@php
    $map = [
        'active' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'on track' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'at risk' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'delayed' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'completed' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'review' => 'bg-violet-50 text-violet-700 ring-violet-200',
        'to do' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'in progress' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'task moved' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'comment added' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'file uploaded' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'milestone completed' => 'bg-violet-50 text-violet-700 ring-violet-200',
    ];

    $key = strtolower((string) $value);
    $classes = $map[$key] ?? 'bg-slate-100 text-slate-700 ring-slate-200';
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $classes }}">
    {{ $value }}
</span>

