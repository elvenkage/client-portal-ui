@php
    $title = $title ?? 'Client Portal';
    $user = auth()->user();
    $isClient = $user && (method_exists($user, 'isClient') ? $user->isClient() : (($user->role ?? null) === 'client'));

    $internalNavigation = [
        ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
        ['label' => 'Projects', 'icon' => 'folder', 'route' => 'projects.index'],
        ['label' => 'Milestones', 'icon' => 'flag', 'route' => 'milestones.index'],
        ['label' => 'Tasks', 'icon' => 'checklist', 'route' => 'tasks.index'],
        ['label' => 'Calendar', 'icon' => 'calendar', 'route' => 'calendar.index'],
        ['label' => 'Files', 'icon' => 'files', 'route' => 'files.index'],
        ['label' => 'Notifications', 'icon' => 'bell', 'route' => 'notifications.index'],
        ['label' => 'Activity Logs', 'icon' => 'activity', 'route' => 'activity.index'],
        ['label' => 'Clients', 'icon' => 'users', 'route' => '#'],
        ['label' => 'Users', 'icon' => 'team', 'route' => '#'],
        ['label' => 'Settings', 'icon' => 'settings', 'route' => '#'],
    ];

    $clientNavigation = [
        ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
        ['label' => 'Projects', 'icon' => 'folder', 'route' => 'projects.index'],
        ['label' => 'Files', 'icon' => 'files', 'route' => 'files.index'],
        ['label' => 'Activity', 'icon' => 'activity', 'route' => 'activity.index'],
        ['label' => 'Notifications', 'icon' => 'bell', 'route' => 'notifications.index'],
    ];

    $navigation = $isClient ? $clientNavigation : $internalNavigation;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Agency Portal</title>
    <style>[x-cloak]{display:none !important;}</style>
    @vite(['resources/css/app.css','resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
<div class="min-h-screen" x-data="portalLayout()" x-init="init()">
    <aside
        class="fixed inset-y-0 left-0 z-40 hidden flex-col border-r border-slate-200 bg-white transition-all duration-300 lg:flex"
        :class="sidebarCollapsed ? 'w-20' : 'w-72'"
    >
        <div class="flex h-16 items-center justify-between border-b border-slate-100 px-4">
            <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-content-center rounded-xl bg-slate-900 text-sm font-semibold text-white">AP</div>
                <div x-show="!sidebarCollapsed" x-cloak class="min-w-0">
                    <p class="truncate text-sm font-semibold tracking-tight text-slate-900">Agency Portal</p>
                    <p class="truncate text-xs text-slate-500">Client Workspace</p>
                </div>
            </a>
            <button
                type="button"
                @click="toggleSidebar"
                class="hidden rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 lg:inline-flex"
                :title="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            >
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
            @foreach($navigation as $item)
                @php
                    $active = $item['route'] !== '#' && request()->routeIs($item['route']);
                    $url = $item['route'] === '#' ? '#' : route($item['route']);
                @endphp
                <x-sidebar-link :label="$item['label']" :icon="$item['icon']" :url="$url" :active="$active" />
            @endforeach
        </nav>
    </aside>

    <div class="fixed inset-0 z-50 bg-slate-950/30 lg:hidden" x-show="mobileSidebarOpen" x-cloak @click="mobileSidebarOpen = false"></div>
    <aside
        class="fixed inset-y-0 left-0 z-50 w-72 border-r border-slate-200 bg-white shadow-xl transition-transform lg:hidden"
        :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >
        <div class="flex h-16 items-center justify-between border-b border-slate-100 px-5">
            <div class="flex min-w-0 items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-content-center rounded-xl bg-slate-900 text-sm font-semibold text-white">AP</div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold tracking-tight text-slate-900">Agency Portal</p>
                    <p class="truncate text-xs text-slate-500">Client Workspace</p>
                </div>
            </div>
            <button type="button" @click="mobileSidebarOpen = false" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700">
                <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="space-y-1 overflow-y-auto px-3 py-4">
            @foreach($navigation as $item)
                @php
                    $active = $item['route'] !== '#' && request()->routeIs($item['route']);
                    $url = $item['route'] === '#' ? '#' : route($item['route']);
                @endphp
                <x-sidebar-link :label="$item['label']" :icon="$item['icon']" :url="$url" :active="$active" />
            @endforeach
        </nav>
    </aside>

    <div class="min-h-screen transition-all duration-300" :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-72'">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-[1600px] items-center justify-between px-6">
                <div class="flex flex-1 items-center gap-3">
                    <button type="button" @click="mobileSidebarOpen = true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
                        <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="relative w-full max-w-xl">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 max-h-5 max-w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.04 6.04a7.5 7.5 0 0 0 10.61 10.61Z" />
                        </svg>
                        <input
                            type="search"
                            placeholder="Search projects, tasks, files..."
                            class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm text-slate-700 outline-none ring-slate-200 transition placeholder:text-slate-400 focus:border-slate-300 focus:bg-white focus:ring-2"
                        >
                    </div>
                </div>

                <div class="ml-4 flex items-center gap-1">
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" class="relative rounded-xl p-2.5 text-slate-600 hover:bg-slate-100" @click="open = !open">
                            <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-rose-500"></span>
                            <svg class="h-5 w-5 max-h-5 max-w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.86 17.08a2 2 0 0 0 1.76 1.05h1.76a1 1 0 0 0 .71-1.7l-.47-.47a2 2 0 0 1-.58-1.41V11a6 6 0 1 0-12 0v3.56a2 2 0 0 1-.58 1.41l-.47.47a1 1 0 0 0 .71 1.7h1.76a2 2 0 0 0 1.76-1.05m5.64 0H9.22" />
                            </svg>
                        </button>
                        <div
                            x-show="open"
                            x-cloak
                            x-transition
                            @click.outside="open = false"
                            class="absolute right-0 mt-2 w-80 rounded-2xl border border-slate-200 bg-white p-3 shadow-lg"
                        >
                            <div class="mb-2 flex items-center justify-between px-2">
                                <p class="text-sm font-semibold text-slate-900">Notifications</p>
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">3 new</span>
                            </div>
                            <div class="space-y-2 text-sm text-slate-600">
                                <a href="{{ route('notifications.index') }}" class="block rounded-xl bg-slate-50 p-3 hover:bg-slate-100">New comment on Website Redesign <span class="block text-xs text-slate-500">2m ago</span></a>
                                <a href="{{ route('notifications.index') }}" class="block rounded-xl bg-slate-50 p-3 hover:bg-slate-100">Milestone Phase 2 QA due tomorrow <span class="block text-xs text-slate-500">18m ago</span></a>
                                <a href="{{ route('notifications.index') }}" class="block rounded-xl bg-slate-50 p-3 hover:bg-slate-100">Client uploaded 3 new files <span class="block text-xs text-slate-500">1h ago</span></a>
                            </div>
                        </div>
                    </div>

                    <div class="relative" x-data="{ open: false }">
                        <button type="button" class="flex items-center gap-2 rounded-xl px-2 py-1.5 hover:bg-slate-100" @click="open = !open">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name ?? 'Portal User') }}&background=0f172a&color=fff" alt="User avatar" class="h-9 w-9 rounded-lg">
                            <span class="hidden text-sm font-medium text-slate-700 sm:block">{{ $user->name ?? 'Portal User' }}</span>
                            <svg class="hidden h-5 w-5 max-h-5 max-w-5 text-slate-500 sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div
                            x-show="open"
                            x-cloak
                            x-transition
                            @click.outside="open = false"
                            class="absolute right-0 mt-2 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-lg"
                        >
                            <a href="#" class="block rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-100">Profile</a>
                            <a href="#" class="block rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-100">Account Settings</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm text-rose-600 hover:bg-rose-50">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-[1600px] px-6 py-6">
            {{ $slot }}
        </main>
    </div>
</div>

<script>
    function portalLayout() {
        return {
            mobileSidebarOpen: false,
            sidebarCollapsed: false,
            init() {
                this.sidebarCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
            },
            toggleSidebar() {
                this.sidebarCollapsed = !this.sidebarCollapsed;
                localStorage.setItem('sidebar-collapsed', this.sidebarCollapsed ? 'true' : 'false');
            },
        };
    }
</script>

@livewireScripts
</body>
</html>
