<div class="space-y-6">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Activity Logs</h1>
        <p class="mt-1 text-sm text-slate-500">System-wide timeline of project actions.</p>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="space-y-4">
            @foreach($events as $event)
                <div class="relative pl-6">
                    <span class="absolute left-0 top-2 h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status-pill :value="ucwords($event['type'])" />
                        <span class="text-xs text-slate-500">{{ $event['time'] }}</span>
                    </div>
                    <p class="mt-1 text-sm text-slate-700">{{ $event['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</div>
