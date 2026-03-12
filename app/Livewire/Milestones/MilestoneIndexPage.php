<?php

namespace App\Livewire\Milestones;

use Livewire\Component;

class MilestoneIndexPage extends Component
{
    public ?int $selectedMilestoneId = 1;

    public array $milestones = [
        [
            'id' => 1,
            'title' => 'Discovery & Strategy',
            'description' => 'Kickoff, stakeholder interviews, and project requirement mapping.',
            'status' => 'Completed',
            'deadline' => '2026-03-01',
            'progress' => 100,
            'tasks' => ['Kickoff call', 'Technical audit', 'Delivery roadmap'],
        ],
        [
            'id' => 2,
            'title' => 'UX/UI Design',
            'description' => 'Wireframes, design system setup, and page-level mockups.',
            'status' => 'On Track',
            'deadline' => '2026-03-22',
            'progress' => 74,
            'tasks' => ['Homepage wireframes', 'Component library', 'Client review feedback'],
        ],
        [
            'id' => 3,
            'title' => 'Frontend Implementation',
            'description' => 'Livewire blade build and responsive QA cycles.',
            'status' => 'At Risk',
            'deadline' => '2026-04-02',
            'progress' => 45,
            'tasks' => ['Layout shell', 'Project pages', 'Accessibility pass'],
        ],
    ];

    public function selectMilestone(int $milestoneId): void
    {
        $this->selectedMilestoneId = $milestoneId;
    }

    public function getSelectedMilestoneProperty(): ?array
    {
        foreach ($this->milestones as $milestone) {
            if ($milestone['id'] === $this->selectedMilestoneId) {
                return $milestone;
            }
        }

        return null;
    }

    public function render()
    {
        return view('livewire.milestones.index')
            ->layout('layouts.app', ['title' => 'Milestones']);
    }
}
