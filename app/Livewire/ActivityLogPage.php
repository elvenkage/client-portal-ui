<?php

namespace App\Livewire;

use Livewire\Component;

class ActivityLogPage extends Component
{
    public array $events = [
        ['type' => 'task created', 'text' => 'Task "Finalize hero copy" created by Jane Cooper', 'time' => 'Today 09:10'],
        ['type' => 'task moved', 'text' => 'Task moved from In Progress to Review', 'time' => 'Today 11:40'],
        ['type' => 'comment added', 'text' => 'Client left feedback on mobile nav', 'time' => 'Today 13:05'],
        ['type' => 'file uploaded', 'text' => 'Brand guidelines uploaded', 'time' => 'Yesterday 16:20'],
        ['type' => 'milestone completed', 'text' => 'Discovery milestone completed', 'time' => 'Yesterday 17:40'],
    ];

    public function render()
    {
        return view('livewire.activity.index')
            ->layout('layouts.app', ['title' => 'Activity Logs']);
    }
}
