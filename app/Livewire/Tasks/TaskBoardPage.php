<?php

namespace App\Livewire\Tasks;

use Livewire\Component;

class TaskBoardPage extends Component
{
    public string $view = 'kanban';

    public ?int $selectedTaskId = null;

    public array $tasks = [
        [
            'id' => 1,
            'title' => 'Finalize homepage hero copy',
            'priority' => 'High',
            'assignee' => 'Jane Cooper',
            'deadline' => '2026-03-18',
            'comments' => 4,
            'status' => 'todo',
            'description' => 'Align copy with latest brand positioning and CTA strategy.',
            'subtasks' => [
                ['title' => 'Review competitor messaging', 'done' => true],
                ['title' => 'Draft primary CTA copy', 'done' => false],
                ['title' => 'Client sign-off', 'done' => false],
            ],
            'files' => ['Hero-Copy-v2.docx', 'Messaging-Brief.pdf'],
            'activity' => ['Task created by Jane Cooper', 'Priority changed to High'],
        ],
        [
            'id' => 2,
            'title' => 'Implement authentication flow UI',
            'priority' => 'Medium',
            'assignee' => 'Devon Lane',
            'deadline' => '2026-03-20',
            'comments' => 2,
            'status' => 'in-progress',
            'description' => 'Build login, 2FA, and account error states in Livewire views.',
            'subtasks' => [
                ['title' => 'Login screen spacing pass', 'done' => true],
                ['title' => '2FA screen states', 'done' => false],
                ['title' => 'Accessibility labels', 'done' => false],
            ],
            'files' => ['Auth-Flows.fig'],
            'activity' => ['Moved from To Do to In Progress'],
        ],
        [
            'id' => 3,
            'title' => 'Review responsive spacing system',
            'priority' => 'Low',
            'assignee' => 'Wade Warren',
            'deadline' => '2026-03-16',
            'comments' => 1,
            'status' => 'review',
            'description' => 'Validate spacing tokens and tablet breakpoints before QA handoff.',
            'subtasks' => [
                ['title' => 'Desktop spacing check', 'done' => true],
                ['title' => 'Tablet spacing check', 'done' => true],
                ['title' => 'Mobile spacing check', 'done' => false],
            ],
            'files' => ['Spacing-Tokens.json'],
            'activity' => ['Moved from In Progress to Review'],
        ],
        [
            'id' => 4,
            'title' => 'Upload design handoff package',
            'priority' => 'High',
            'assignee' => 'Leslie Alexander',
            'deadline' => '2026-03-14',
            'comments' => 6,
            'status' => 'completed',
            'description' => 'Prepare figma exports and final asset set for client portal download.',
            'subtasks' => [
                ['title' => 'Export design assets', 'done' => true],
                ['title' => 'Upload package', 'done' => true],
                ['title' => 'Notify client', 'done' => true],
            ],
            'files' => ['Design-Handoff.zip', 'Readme.md'],
            'activity' => ['Task completed by Leslie Alexander'],
        ],
    ];

    public function setView(string $view): void
    {
        if (in_array($view, ['kanban', 'list'], true)) {
            $this->view = $view;
        }
    }

    public function openTask(int $taskId): void
    {
        $this->selectedTaskId = $taskId;
    }

    public function closeTask(): void
    {
        $this->selectedTaskId = null;
    }

    public function moveTask(int $taskId, string $status): void
    {
        if (!in_array($status, ['todo', 'in-progress', 'review', 'completed'], true)) {
            return;
        }

        foreach ($this->tasks as &$task) {
            if ($task['id'] === $taskId) {
                $task['status'] = $status;
                break;
            }
        }

        unset($task);
    }

    public function getSelectedTaskProperty(): ?array
    {
        foreach ($this->tasks as $task) {
            if ($task['id'] === $this->selectedTaskId) {
                return $task;
            }
        }

        return null;
    }

    public function tasksFor(string $status): array
    {
        return array_values(array_filter($this->tasks, fn (array $task): bool => $task['status'] === $status));
    }

    public function render()
    {
        return view('livewire.tasks.index')
            ->layout('layouts.app', ['title' => 'Tasks']);
    }
}
