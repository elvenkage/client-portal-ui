<div>
    @if($this->selectedTask)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4" wire:key="task-modal-{{ $this->selectedTask['id'] }}">
            <div class="max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-slate-900">{{ $this->selectedTask['title'] }}</h3>
                        <p class="mt-1 text-sm text-slate-500">Assignee: {{ $this->selectedTask['assignee'] }}</p>
                    </div>
                    <button type="button" wire:click="closeTask" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100">
                        <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <section class="space-y-5 lg:col-span-2">
                        <div>
                            <p class="mb-1 text-xs uppercase tracking-wide text-slate-500">Description</p>
                            <p class="text-sm text-slate-700">{{ $this->selectedTask['description'] }}</p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs uppercase tracking-wide text-slate-500">Subtasks checklist</p>
                            <div class="space-y-2">
                                @foreach($this->selectedTask['subtasks'] as $subtask)
                                    <label class="flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                        <input type="checkbox" @if($subtask['done']) checked @endif class="rounded border-slate-300 text-slate-900 focus:ring-slate-300">
                                        <span>{{ $subtask['title'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <p class="mb-2 text-xs uppercase tracking-wide text-slate-500">Files</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($this->selectedTask['files'] as $file)
                                    <span class="inline-flex items-center rounded-lg bg-slate-100 px-3 py-1.5 text-xs text-slate-700">{{ $file }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <p class="mb-2 text-xs uppercase tracking-wide text-slate-500">Comments</p>
                            <x-comment-block :comment="[
                                'author' => 'Jane Cooper',
                                'timestamp' => 'Today at 10:12',
                                'text' => 'Please keep the handoff notes concise for client review.',
                                'attachments' => []
                            ]" />
                            <textarea rows="3" placeholder="Add a comment..." class="mt-3 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none ring-slate-200 focus:border-slate-400 focus:ring-2"></textarea>
                        </div>
                    </section>

                    <aside class="space-y-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Priority</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">{{ $this->selectedTask['priority'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Deadline</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">{{ \Carbon\Carbon::parse($this->selectedTask['deadline'])->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Status</p>
                            <div class="mt-1">
                                <x-status-pill :value="ucwords(str_replace('-', ' ', $this->selectedTask['status']))" />
                            </div>
                        </div>
                        <div>
                            <p class="mb-2 text-xs uppercase tracking-wide text-slate-500">Activity log</p>
                            <div class="space-y-2">
                                @foreach($this->selectedTask['activity'] as $item)
                                    <div class="rounded-lg bg-white px-3 py-2 text-xs text-slate-600">{{ $item }}</div>
                                @endforeach
                            </div>
                        </div>
                    </aside>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <x-app-button variant="secondary" wire:click="closeTask">Close</x-app-button>
                    <x-app-button>Save changes</x-app-button>
                </div>
            </div>
        </div>
    @endif
</div>
