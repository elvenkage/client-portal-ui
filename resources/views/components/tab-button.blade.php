@props([
    'active' => false,
])

<button
    type="button"
    {{ $attributes->merge([
        'class' => 'rounded-xl px-4 py-2 text-sm font-medium transition '.($active ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'),
    ]) }}
>
    {{ $slot }}
</button>
