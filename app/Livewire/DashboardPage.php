<?php

namespace App\Livewire;

use Livewire\Component;

class DashboardPage extends Component
{
    public array $stats = [
        ['label' => 'Active Projects', 'value' => '18', 'change' => '+4 this month'],
        ['label' => 'Completed Projects', 'value' => '42', 'change' => '+9 this quarter'],
        ['label' => 'Upcoming Deadlines', 'value' => '6', 'change' => '2 due this week'],
        ['label' => 'Assigned Tasks', 'value' => '31', 'change' => '8 in review'],
    ];

    public array $recentActivity = [
        ['time' => '09:15', 'event' => 'Client approved Homepage wireframes', 'project' => 'Phoenix Website Redesign'],
        ['time' => '10:40', 'event' => 'Milestone "Content Migration" marked complete', 'project' => 'Atlas CRM Rollout'],
        ['time' => '13:10', 'event' => 'New file uploaded: Brand Guidelines v3', 'project' => 'Crescent Rebrand'],
        ['time' => '15:45', 'event' => 'Task moved to Review by Jane Cooper', 'project' => 'Onboarding Automation'],
    ];

    public array $projectOverview = [
        ['name' => 'Phoenix Website Redesign', 'client' => 'Phoenix Labs', 'status' => 'On Track', 'progress' => 68, 'deadline' => '2026-04-10'],
        ['name' => 'Atlas CRM Rollout', 'client' => 'Atlas Logistics', 'status' => 'At Risk', 'progress' => 44, 'deadline' => '2026-03-28'],
        ['name' => 'Crescent Rebrand', 'client' => 'Crescent Health', 'status' => 'On Track', 'progress' => 73, 'deadline' => '2026-04-02'],
        ['name' => 'Onboarding Automation', 'client' => 'Northwind Retail', 'status' => 'Delayed', 'progress' => 29, 'deadline' => '2026-03-24'],
    ];

    public function render()
    {
        return view('livewire.dashboard')
            ->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
