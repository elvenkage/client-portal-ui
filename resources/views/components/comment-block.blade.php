@props([
    'comment',
])

<article class="rounded-2xl border border-slate-200 bg-white p-4">
    <div class="flex items-start gap-3">
        <img
            src="https://ui-avatars.com/api/?name={{ urlencode($comment['author'] ?? 'User') }}&background=e2e8f0&color=0f172a"
            alt="{{ $comment['author'] ?? 'User' }} avatar"
            class="h-9 w-9 rounded-lg"
        >
        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-2">
                <p class="text-sm font-semibold text-slate-800">{{ $comment['author'] ?? 'User' }}</p>
                @if(!empty($comment['timestamp']))
                    <span class="text-xs text-slate-500">{{ $comment['timestamp'] }}</span>
                @endif
            </div>
            <p class="mt-2 text-sm text-slate-600">{{ $comment['text'] ?? '' }}</p>
            @if(!empty($comment['attachments']))
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($comment['attachments'] as $attachment)
                        <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-xs text-slate-600">{{ $attachment }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</article>
