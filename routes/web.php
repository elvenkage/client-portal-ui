<?php

use App\Livewire\DashboardPage;
use App\Livewire\CalendarPage;
use App\Livewire\FilesPage;
use App\Livewire\NotificationsPage;
use App\Livewire\ActivityLogPage;
use App\Livewire\Milestones\MilestoneIndexPage;
use App\Livewire\Projects\ProjectIndexPage;
use App\Livewire\Projects\ProjectShowPage;
use App\Livewire\Tasks\TaskBoardPage;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardPage::class);

Route::view('/login', 'auth.login')->name('login');
Route::view('/two-factor', 'auth.two-factor')->name('two-factor');

Route::get('/dashboard', DashboardPage::class)->name('dashboard');
Route::get('/projects', ProjectIndexPage::class)->name('projects.index');
Route::get('/projects/{project}', ProjectShowPage::class)->name('projects.show');
Route::get('/milestones', MilestoneIndexPage::class)->name('milestones.index');
Route::get('/tasks', TaskBoardPage::class)->name('tasks.index');
Route::get('/calendar', CalendarPage::class)->name('calendar.index');
Route::get('/files', FilesPage::class)->name('files.index');
Route::get('/notifications', NotificationsPage::class)->name('notifications.index');
Route::get('/activity', ActivityLogPage::class)->name('activity.index');

Route::post('/logout', function () {
    return redirect()->route('login');
})->name('logout');
