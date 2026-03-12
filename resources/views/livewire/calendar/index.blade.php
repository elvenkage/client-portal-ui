<div class="space-y-6">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Calendar</h1>
        <p class="mt-1 text-sm text-slate-500">View project, milestone, and task deadlines.</p>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-4 flex flex-wrap gap-2">
            <x-app-button variant="secondary" size="sm">My Tasks</x-app-button>
            <x-app-button variant="secondary" size="sm">My Projects</x-app-button>
            <x-app-button variant="secondary" size="sm">All Projects</x-app-button>
        </div>
        <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-3">
            @foreach($events as $event)
                <article class="rounded-xl border border-slate-200 p-4">
                    <p class="text-sm font-semibold text-slate-800">{{ $event['title'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ \Carbon\Carbon::parse($event['date'])->format('M d, Y') }}</p>
                    <p class="mt-2 text-xs text-slate-600">{{ $event['type'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</div>
