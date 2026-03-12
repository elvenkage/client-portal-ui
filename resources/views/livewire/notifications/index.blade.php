<div class="space-y-6">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Notifications</h1>
        <p class="mt-1 text-sm text-slate-500">Recent system and project updates.</p>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="space-y-2">
            @foreach($notifications as $notification)
                <article class="rounded-xl border px-4 py-3 {{ $notification['unread'] ? 'border-slate-300 bg-slate-50' : 'border-slate-200 bg-white' }}">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-medium text-slate-800">{{ $notification['title'] }}</p>
                        @if($notification['unread'])
                            <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                        @endif
                    </div>
                    <p class="mt-1 text-xs text-slate-500">{{ $notification['time'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</div>
