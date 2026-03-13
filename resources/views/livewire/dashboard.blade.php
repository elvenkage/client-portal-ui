<div class="space-y-8">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-semibold text-slate-900">Welcome back, {{ auth()->user()->name ?? 'Team' }}</h1>
        <p class="mt-2 text-sm text-slate-500">Agency delivery status, deadlines, and collaboration activity in one place.</p>
    </section>

    <section class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
        @foreach($stats as $stat)
            <x-stat-card :label="$stat['label']" :value="$stat['value']" :change="$stat['change']" />
        @endforeach
    </section>

    <section class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
            <h2 class="text-lg font-semibold text-slate-900">Recent Activity</h2>
            <div class="mt-5 space-y-5">
                @foreach($recentActivity as $activity)
                    <div class="flex items-start gap-3">
                        <span class="mt-2 h-2 w-2 rounded-full bg-slate-300"></span>
                        <div>
                            <p class="text-sm font-medium text-slate-700">{{ $activity['event'] }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $activity['project'] }} • {{ $activity['time'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="space-y-4 xl:col-span-3">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Project Overview</h2>
                <a href="{{ route('projects.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">View all projects</a>
            </div>
            <x-project-table :projects="$projectOverview" />
        </article>
    </section>
</div>
