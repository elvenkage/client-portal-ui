<div class="space-y-6">
    <section class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Files</h1>
            <p class="mt-1 text-sm text-slate-500">Centralized project files and client deliverables.</p>
        </div>
        <x-app-button>Upload File</x-app-button>
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach($files as $file)
            <x-file-card :file="$file" />
        @endforeach
    </section>
</div>
