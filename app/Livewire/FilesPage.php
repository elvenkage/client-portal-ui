<?php

namespace App\Livewire;

use Livewire\Component;

class FilesPage extends Component
{
    public array $files = [
        ['name' => 'Brand-Guidelines-v3.pdf', 'uploader' => 'Jane Cooper', 'updated' => 'Mar 10, 2026', 'download_url' => '#', 'external_url' => '#'],
        ['name' => 'Homepage-Wireframes.fig', 'uploader' => 'Wade Warren', 'updated' => 'Mar 11, 2026', 'download_url' => '#', 'external_url' => '#'],
        ['name' => 'Launch-Checklist.xlsx', 'uploader' => 'Devon Lane', 'updated' => 'Mar 12, 2026', 'download_url' => '#', 'external_url' => '#'],
    ];

    public function render()
    {
        return view('livewire.files.index')
            ->layout('layouts.app', ['title' => 'Files']);
    }
}
