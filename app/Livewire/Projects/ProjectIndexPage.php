<?php

namespace App\Livewire\Projects;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Component;

class ProjectIndexPage extends Component
{
    public string $search = '';
    public string $status = 'all';
    public string $deadline = 'all';
    public string $manager = 'all';

    public array $projects = [
        ['id' => 1, 'name' => 'Phoenix Website Redesign', 'client' => 'Phoenix Labs', 'status' => 'On Track', 'progress' => 68, 'deadline' => '2026-04-10', 'manager' => 'Jane Cooper'],
        ['id' => 2, 'name' => 'Atlas CRM Rollout', 'client' => 'Atlas Logistics', 'status' => 'At Risk', 'progress' => 44, 'deadline' => '2026-03-28', 'manager' => 'Devon Lane'],
        ['id' => 3, 'name' => 'Crescent Rebrand', 'client' => 'Crescent Health', 'status' => 'On Track', 'progress' => 73, 'deadline' => '2026-04-02', 'manager' => 'Wade Warren'],
        ['id' => 4, 'name' => 'Onboarding Automation', 'client' => 'Northwind Retail', 'status' => 'Delayed', 'progress' => 29, 'deadline' => '2026-03-24', 'manager' => 'Jane Cooper'],
        ['id' => 5, 'name' => 'Mobile App QA Sprint', 'client' => 'Evergreen Studio', 'status' => 'Review', 'progress' => 82, 'deadline' => '2026-03-22', 'manager' => 'Leslie Alexander'],
    ];

    public function getManagersProperty(): array
    {
        return collect($this->projects)->pluck('manager')->unique()->sort()->values()->all();
    }

    public function getFilteredProjectsProperty(): Collection
    {
        return collect($this->projects)
            ->filter(function (array $project): bool {
                $matchesSearch = $this->search === ''
                    || str_contains(strtolower($project['name']), strtolower($this->search))
                    || str_contains(strtolower($project['client']), strtolower($this->search));

                $matchesStatus = $this->status === 'all' || strtolower($project['status']) === $this->status;
                $matchesManager = $this->manager === 'all' || $project['manager'] === $this->manager;

                $matchesDeadline = true;
                $projectDeadline = Carbon::parse($project['deadline']);
                if ($this->deadline === '7') {
                    $matchesDeadline = $projectDeadline->between(now(), now()->copy()->addDays(7));
                }
                if ($this->deadline === '30') {
                    $matchesDeadline = $projectDeadline->between(now(), now()->copy()->addDays(30));
                }

                return $matchesSearch && $matchesStatus && $matchesManager && $matchesDeadline;
            })
            ->values();
    }

    public function render()
    {
        return view('livewire.projects.index')
            ->layout('layouts.app', ['title' => 'Projects']);
    }
}
