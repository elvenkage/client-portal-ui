<?php

namespace App\Livewire;

use Livewire\Component;

class CalendarPage extends Component
{
    public string $filter = 'all';

    public array $events = [
        ['title' => 'Phoenix Website Deadline', 'date' => '2026-04-10', 'type' => 'Project deadline'],
        ['title' => 'UX/UI Milestone Due', 'date' => '2026-03-22', 'type' => 'Milestone deadline'],
        ['title' => 'Authentication UI Task Due', 'date' => '2026-03-20', 'type' => 'Task deadline'],
    ];

    public function render()
    {
        return view('livewire.calendar.index')
            ->layout('layouts.app', ['title' => 'Calendar']);
    }
}
