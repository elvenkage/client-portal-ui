<?php

namespace App\Livewire;

use Livewire\Component;

class NotificationsPage extends Component
{
    public array $notifications = [
        ['title' => 'New comment on Website Redesign', 'time' => '2m ago', 'unread' => true],
        ['title' => 'Milestone Phase 2 QA due tomorrow', 'time' => '18m ago', 'unread' => true],
        ['title' => 'Client uploaded 3 new files', 'time' => '1h ago', 'unread' => false],
    ];

    public function render()
    {
        return view('livewire.notifications.index')
            ->layout('layouts.app', ['title' => 'Notifications']);
    }
}
