@props([
    'label',
    'value',
    'change' => null,
])

<article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
    <p class="text-sm text-slate-500">{{ $label }}</p>
    <p class="mt-3 text-3xl font-bold text-slate-900">{{ $value }}</p>
    @if($change)
        <p class="mt-2 text-xs font-medium text-emerald-600">{{ $change }}</p>
    @endif
</article>
