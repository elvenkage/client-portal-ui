@props([
    'projects',
    'showManager' => false,
    'showActions' => false,
])

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
            <tr class="text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-6 py-3">Project</th>
                <th class="px-6 py-3">Client</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Progress</th>
                <th class="px-6 py-3">Deadline</th>
                @if($showManager)
                    <th class="px-6 py-3">Project Manager</th>
                @endif
                @if($showActions)
                    <th class="px-6 py-3">Actions</th>
                @endif
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
            @forelse($projects as $project)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $project['name'] }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $project['client'] }}</td>
                    <td class="px-6 py-4"><x-status-pill :value="$project['status']" /></td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-28">
                                <x-progress-bar :value="$project['progress']" />
                            </div>
                            <span class="text-xs font-medium text-slate-600">{{ $project['progress'] }}%</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($project['deadline'])->format('M d, Y') }}</td>
                    @if($showManager)
                        <td class="px-6 py-4 text-slate-600">{{ $project['manager'] ?? '-' }}</td>
                    @endif
                    @if($showActions)
                        <td class="px-6 py-4">
                            <a href="{{ route('projects.show', $project['id']) }}" class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                Open
                            </a>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 5 + ($showManager ? 1 : 0) + ($showActions ? 1 : 0) }}" class="px-6 py-12 text-center text-sm text-slate-500">
                        No projects found for the selected filters.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
