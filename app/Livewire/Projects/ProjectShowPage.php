<?php

namespace App\Livewire\Projects;

use Livewire\Component;

class ProjectShowPage extends Component
{
    public string $activeTab = 'overview';

    public int $projectId = 1;

    public array $project = [
        'name' => 'Phoenix Website Redesign',
        'client' => 'Phoenix Labs',
        'description' => 'Complete website redesign covering IA, UX/UI, CMS integration, content migration, QA, and post-launch optimization.',
        'status' => 'On Track',
        'progress' => 68,
        'deadline' => '2026-04-10',
        'manager' => 'Jane Cooper',
        'team' => ['Jane Cooper', 'Devon Lane', 'Wade Warren', 'Leslie Alexander'],
    ];

    public array $recentActivity = [
        ['type' => 'task moved', 'time' => 'Today 09:15', 'text' => 'Task "Finalize component library" moved to Review'],
        ['type' => 'comment added', 'time' => 'Today 11:40', 'text' => 'Client added feedback to homepage hero section'],
        ['type' => 'file uploaded', 'time' => 'Yesterday 15:20', 'text' => 'Brand guideline update uploaded'],
        ['type' => 'milestone completed', 'time' => 'Yesterday 17:45', 'text' => 'Discovery milestone marked complete'],
    ];

    public array $milestones = [
        ['name' => 'Discovery', 'status' => 'Completed', 'progress' => 100, 'start' => 'Mar 01', 'end' => 'Mar 07', 'offset' => 0, 'duration' => 20],
        ['name' => 'UX/UI Design', 'status' => 'On Track', 'progress' => 74, 'start' => 'Mar 08', 'end' => 'Mar 22', 'offset' => 22, 'duration' => 34],
        ['name' => 'Frontend Build', 'status' => 'On Track', 'progress' => 56, 'start' => 'Mar 20', 'end' => 'Apr 03', 'offset' => 45, 'duration' => 38],
        ['name' => 'QA & Launch', 'status' => 'To Do', 'progress' => 18, 'start' => 'Apr 01', 'end' => 'Apr 10', 'offset' => 68, 'duration' => 26],
    ];

    public array $tasks = [
        ['title' => 'Finalize style guide tokens', 'status' => 'In Progress', 'assignee' => 'Devon Lane'],
        ['title' => 'Implement hero section animation', 'status' => 'Review', 'assignee' => 'Wade Warren'],
        ['title' => 'QA responsive breakpoints', 'status' => 'To Do', 'assignee' => 'Leslie Alexander'],
    ];

    public array $files = [
        [
            'name' => 'Brand-Guidelines-v3.pdf',
            'uploader' => 'Jane Cooper',
            'updated' => 'Mar 10, 2026',
            'download_url' => '#',
            'external_url' => '#',
        ],
        [
            'name' => 'Homepage-Wireframes.fig',
            'uploader' => 'Wade Warren',
            'updated' => 'Mar 11, 2026',
            'download_url' => '#',
            'external_url' => '#',
        ],
        [
            'name' => 'Launch-Checklist.xlsx',
            'uploader' => 'Devon Lane',
            'updated' => 'Mar 12, 2026',
            'download_url' => '#',
            'external_url' => '#',
        ],
    ];

    public array $comments = [
        [
            'author' => 'Client Team',
            'timestamp' => 'Today at 11:40',
            'text' => 'Please prioritize mobile navigation refinements before Friday review.',
            'attachments' => ['mobile-nav-feedback.pdf'],
        ],
        [
            'author' => 'Jane Cooper',
            'timestamp' => 'Today at 12:08',
            'text' => 'Acknowledged. We moved that task into the current sprint and will share a preview tomorrow.',
            'attachments' => [],
        ],
    ];

    public function mount(int $project = 1): void
    {
        $this->projectId = $project;
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.projects.show')
            ->layout('layouts.app', ['title' => 'Project Details']);
    }
}
