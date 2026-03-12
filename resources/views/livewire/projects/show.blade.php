<div class="space-y-6">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <div class="mb-2 flex flex-wrap items-center gap-2">
                    <x-status-pill :value="$project['status']" />
                    <span class="text-xs text-slate-500">Deadline {{ \Carbon\Carbon::parse($project['deadline'])->format('M d, Y') }}</span>
                </div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $project['name'] }}</h1>
                <p class="mt-2 text-sm text-slate-600">{{ $project['client'] }} • Managed by {{ $project['manager'] }}</p>
            </div>
            <div class="w-full max-w-md">
                <div class="mb-1 flex items-center justify-between text-xs text-slate-500">
                    <span>Project progress</span>
                    <span>{{ $project['progress'] }}%</span>
                </div>
                <x-progress-bar :value="$project['progress']" height="h-2.5" />
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
        <nav class="flex flex-wrap gap-1">
            @foreach(['overview' => 'Overview', 'milestones' => 'Milestones', 'tasks' => 'Tasks', 'files' => 'Files', 'comments' => 'Comments', 'activity' => 'Activity', 'gantt' => 'Gantt Timeline'] as $key => $label)
                <x-tab-button :active="$activeTab === $key" wire:click="setTab('{{ $key }}')">
                    {{ $label }}
                </x-tab-button>
            @endforeach
        </nav>
    </section>

    @if($activeTab === 'overview')
        <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                <h2 class="text-lg font-semibold text-slate-900">Project Description</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $project['description'] }}</p>

                <h3 class="mt-7 text-sm font-semibold text-slate-900">Project Team</h3>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($project['team'] as $member)
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">{{ $member }}</span>
                    @endforeach
                </div>

                <h3 class="mt-7 text-sm font-semibold text-slate-900">Recent Activity</h3>
                <div class="mt-3 space-y-3">
                    @foreach($recentActivity as $activity)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <div class="mb-1 flex items-center justify-between">
                                <x-status-pill :value="ucwords($activity['type'])" />
                                <span class="text-xs text-slate-500">{{ $activity['time'] }}</span>
                            </div>
                            <p class="text-sm text-slate-700">{{ $activity['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </article>

            <aside class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Milestone Progress</h2>
                <div class="mt-5 space-y-4">
                    @foreach($milestones as $milestone)
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">{{ $milestone['name'] }}</span>
                                <span class="text-slate-500">{{ $milestone['progress'] }}%</span>
                            </div>
                            <x-progress-bar :value="$milestone['progress']" />
                        </div>
                    @endforeach
                </div>
            </aside>
        </section>
    @endif

    @if($activeTab === 'milestones')
        <section class="grid grid-cols-1 gap-4 xl:grid-cols-2">
            @foreach($milestones as $milestone)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-3 flex items-start justify-between gap-3">
                        <h3 class="text-base font-semibold text-slate-900">{{ $milestone['name'] }}</h3>
                        <x-status-pill :value="$milestone['status']" />
                    </div>
                    <p class="text-xs text-slate-500">{{ $milestone['start'] }} - {{ $milestone['end'] }}</p>
                    <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                        <span>Progress</span>
                        <span>{{ $milestone['progress'] }}%</span>
                    </div>
                    <div class="mt-2">
                        <x-progress-bar :value="$milestone['progress']" />
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    @if($activeTab === 'tasks')
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Tasks</h2>
            <div class="mt-4 space-y-3">
                @foreach($tasks as $task)
                    <div class="rounded-xl border border-slate-200 p-4">
                        <p class="font-medium text-slate-800">{{ $task['title'] }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $task['assignee'] }} • {{ $task['status'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if($activeTab === 'files')
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Project Files</h2>
                <x-app-button variant="secondary" size="sm">Upload File</x-app-button>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($files as $file)
                    <x-file-card :file="$file" />
                @endforeach
            </div>
        </section>
    @endif

    @if($activeTab === 'comments')
        <section class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <label class="mb-2 block text-sm font-semibold text-slate-800">Add a comment</label>
                <textarea rows="3" placeholder="Share an update with the client or internal team..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none ring-slate-200 focus:border-slate-400 focus:ring-2"></textarea>
                <div class="mt-3 flex items-center justify-between">
                    <button type="button" class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
                        Attach file
                    </button>
                    <x-app-button size="sm">Post Comment</x-app-button>
                </div>
            </div>
            <div class="space-y-3">
                @foreach($comments as $comment)
                    <x-comment-block :comment="$comment" />
                @endforeach
            </div>
        </section>
    @endif

    @if($activeTab === 'activity')
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Activity Timeline</h2>
            <div class="mt-5 space-y-4">
                @foreach($recentActivity as $activity)
                    <div class="relative pl-6">
                        <span class="absolute left-0 top-2 h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-pill :value="ucwords($activity['type'])" />
                            <span class="text-xs text-slate-500">{{ $activity['time'] }}</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-700">{{ $activity['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if($activeTab === 'gantt')
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Gantt Timeline</h2>
            <p class="mt-1 text-sm text-slate-500">Simple milestone and phase timeline view.</p>
            <div class="mt-5 space-y-4">
                @foreach($milestones as $milestone)
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-slate-700">{{ $milestone['name'] }}</span>
                            <span class="text-xs text-slate-500">{{ $milestone['start'] }} - {{ $milestone['end'] }}</span>
                        </div>
                        <div class="relative h-8 rounded-lg bg-slate-100">
                            <div
                                class="absolute top-1 h-6 rounded-md bg-slate-900"
                                style="left: {{ $milestone['offset'] }}%; width: {{ $milestone['duration'] }}%;"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
