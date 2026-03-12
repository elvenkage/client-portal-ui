<div class="space-y-6">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Milestones</h1>
        <p class="mt-2 text-sm text-slate-500">Track key delivery checkpoints and inspect related task checklists.</p>
    </section>

    <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-4 xl:col-span-2">
            @foreach($milestones as $milestone)
                <button
                    type="button"
                    wire:click="selectMilestone({{ $milestone['id'] }})"
                    class="w-full rounded-2xl border p-5 text-left shadow-sm transition {{ $selectedMilestoneId === $milestone['id'] ? 'border-slate-400 bg-slate-50' : 'border-slate-200 bg-white hover:border-slate-300' }}"
                >
                    <div class="mb-3 flex items-center justify-between gap-3">
                        <h2 class="text-lg font-semibold text-slate-900">{{ $milestone['title'] }}</h2>
                        <x-status-pill :value="$milestone['status']" />
                    </div>
                    <p class="text-sm leading-6 text-slate-600">{{ $milestone['description'] }}</p>
                    <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                        <span>Deadline {{ \Carbon\Carbon::parse($milestone['deadline'])->format('M d, Y') }}</span>
                        <span>{{ $milestone['progress'] }}%</span>
                    </div>
                    <div class="mt-2">
                        <x-progress-bar :value="$milestone['progress']" />
                    </div>
                </button>
            @endforeach
        </div>

        <aside class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900">Milestone Task List</h3>
            @if($this->selectedMilestone)
                <p class="mt-2 text-sm text-slate-500">{{ $this->selectedMilestone['title'] }}</p>
                <div class="mt-4 space-y-2">
                    @foreach($this->selectedMilestone['tasks'] as $task)
                        <label class="flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-2 text-sm text-slate-700">
                            <input type="checkbox" class="rounded border-slate-300 text-slate-900 focus:ring-slate-300">
                            <span>{{ $task }}</span>
                        </label>
                    @endforeach
                </div>
            @else
                <p class="mt-3 text-sm text-slate-500">Select a milestone to view its tasks.</p>
            @endif
        </aside>
    </section>
</div>
