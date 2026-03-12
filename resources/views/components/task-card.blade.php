@props([
    'task',
    'draggable' => false,
    'onDragStart' => null,
    'onClick' => null,
])

@php
    $priorityClasses = match (strtolower($task['priority'] ?? 'low')) {
        'high' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'medium' => 'bg-amber-50 text-amber-700 ring-amber-200',
        default => 'bg-slate-100 text-slate-700 ring-slate-200',
    };
@endphp

<button
    type="button"
    @if($draggable) draggable="true" @endif
    @if($onDragStart) @dragstart="{{ $onDragStart }}" @endif
    @if($onClick) wire:click="{{ $onClick }}" @endif
    class="w-full rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-slate-300 hover:shadow"
>
    <p class="text-sm font-semibold text-slate-800">{{ $task['title'] }}</p>

    <div class="mt-3 flex items-center justify-between">
        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $priorityClasses }}">
            {{ $task['priority'] }}
        </span>
        <span class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($task['deadline'])->format('M d') }}</span>
    </div>

    <div class="mt-3 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <img
                src="https://ui-avatars.com/api/?name={{ urlencode($task['assignee']) }}&background=e2e8f0&color=0f172a"
                alt="{{ $task['assignee'] }} avatar"
                class="h-6 w-6 rounded-md"
            >
            <span class="text-xs text-slate-500">{{ $task['assignee'] }}</span>
        </div>
        <span class="text-xs text-slate-500">{{ $task['comments'] }} comments</span>
    </div>
</button>
