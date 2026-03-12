@props([
    'file',
])

<article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="mb-4 flex h-28 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50">
        <svg class="h-8 w-8 max-h-8 max-w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h8l5 5v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm8 0v5h5" />
        </svg>
    </div>
    <p class="truncate text-sm font-semibold text-slate-800">{{ $file['name'] }}</p>
    <p class="mt-1 text-xs text-slate-500">{{ $file['uploader'] ?? 'Unknown' }} • {{ $file['updated'] ?? '' }}</p>
    <div class="mt-4 flex items-center gap-2">
        <a href="{{ $file['download_url'] ?? '#' }}" class="inline-flex items-center rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">Download</a>
        <a href="{{ $file['external_url'] ?? '#' }}" target="_blank" class="inline-flex items-center rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100">Open</a>
    </div>
</article>
