<div class="space-y-6">
    <section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Projects</h1>
            <p class="mt-1 text-sm text-slate-500">Track project health, deadlines, and manager ownership.</p>
        </div>
        <x-app-button>
            Create Project
        </x-app-button>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="grid grid-cols-1 gap-3 lg:grid-cols-4">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Search projects or clients"
                class="h-11 rounded-xl border border-slate-300 bg-white px-3 text-sm outline-none ring-slate-200 focus:border-slate-400 focus:ring-2"
            >
            <select wire:model.live="status" class="h-11 rounded-xl border border-slate-300 bg-white px-3 text-sm outline-none ring-slate-200 focus:border-slate-400 focus:ring-2">
                <option value="all">All statuses</option>
                <option value="on track">On Track</option>
                <option value="at risk">At Risk</option>
                <option value="delayed">Delayed</option>
                <option value="review">Review</option>
            </select>
            <select wire:model.live="deadline" class="h-11 rounded-xl border border-slate-300 bg-white px-3 text-sm outline-none ring-slate-200 focus:border-slate-400 focus:ring-2">
                <option value="all">Any deadline</option>
                <option value="7">Due in 7 days</option>
                <option value="30">Due in 30 days</option>
            </select>
            <select wire:model.live="manager" class="h-11 rounded-xl border border-slate-300 bg-white px-3 text-sm outline-none ring-slate-200 focus:border-slate-400 focus:ring-2">
                <option value="all">All managers</option>
                @foreach($this->managers as $managerName)
                    <option value="{{ $managerName }}">{{ $managerName }}</option>
                @endforeach
            </select>
        </div>
    </section>

    <x-project-table :projects="$this->filteredProjects" :show-manager="true" :show-actions="true" />
</div>
