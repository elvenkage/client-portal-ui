<div class="space-y-6" x-data>
    <section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Task Management</h1>
            <p class="mt-1 text-sm text-slate-500">Manage delivery with Kanban and list views.</p>
        </div>
        <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-1 text-sm">
            <button
                type="button"
                wire:click="setView('kanban')"
                class="rounded-lg px-4 py-2 font-medium transition {{ $view === 'kanban' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}"
            >
                Kanban Board
            </button>
            <button
                type="button"
                wire:click="setView('list')"
                class="rounded-lg px-4 py-2 font-medium transition {{ $view === 'list' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600' }}"
            >
                List View
            </button>
        </div>
    </section>

    @if($view === 'kanban')
        <section class="grid grid-cols-1 gap-4 xl:grid-cols-4">
            @foreach(['todo' => 'To Do', 'in-progress' => 'In Progress', 'review' => 'Review', 'completed' => 'Completed'] as $statusKey => $statusLabel)
                <article
                    class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
                    x-data="{ over: false }"
                    @dragover.prevent="over = true"
                    @dragleave.prevent="over = false"
                    @drop.prevent="over = false; const taskId = Number($event.dataTransfer.getData('task-id')); if (taskId) { $wire.moveTask(taskId, '{{ $statusKey }}'); }"
                    :class="over ? 'ring-2 ring-slate-300' : ''"
                >
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-700">{{ $statusLabel }}</h2>
                        <span class="rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-500">{{ count($this->tasksFor($statusKey)) }}</span>
                    </div>

                    <div class="space-y-3">
                        @foreach($this->tasksFor($statusKey) as $task)
                            <x-task-card
                                :task="$task"
                                :draggable="true"
                                on-drag-start="$event.dataTransfer.setData('task-id', '{{ $task['id'] }}')"
                                :on-click="'openTask(' . $task['id'] . ')'"
                            />
                        @endforeach
                    </div>
                </article>
            @endforeach
        </section>
    @else
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                    <tr class="text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Priority</th>
                        <th class="px-6 py-3">Assignee</th>
                        <th class="px-6 py-3">Deadline</th>
                        <th class="px-6 py-3">Comments</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach($tasks as $task)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-6 py-4 font-medium text-slate-800">
                                <button type="button" wire:click="openTask({{ $task['id'] }})" class="hover:text-slate-900">{{ $task['title'] }}</button>
                            </td>
                            <td class="px-6 py-4">{{ $task['priority'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $task['assignee'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($task['deadline'])->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $task['comments'] }}</td>
                            <td class="px-6 py-4"><x-status-pill :value="ucwords(str_replace('-', ' ', $task['status']))" /></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    @include('livewire.tasks._task-detail-modal')
</div>
