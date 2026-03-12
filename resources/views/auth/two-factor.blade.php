@extends('layouts.auth')

@section('content')
    <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/60">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 grid h-14 w-14 place-content-center rounded-2xl bg-slate-900 font-semibold text-white">AP</div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Two-factor verification</h1>
            <p class="mt-2 text-sm text-slate-500">Enter the 6-digit code from your authenticator app.</p>
        </div>

        <form class="space-y-5" method="POST" action="#">
            @csrf
            <div>
                <label for="code" class="mb-1.5 block text-sm font-medium text-slate-700">Verification code</label>
                <input id="code" name="code" type="text" inputmode="numeric" maxlength="6" class="h-11 w-full rounded-xl border border-slate-300 px-3 text-center text-lg tracking-[0.35em] outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200" placeholder="000000">
            </div>
            <button type="submit" class="h-11 w-full rounded-xl bg-slate-900 text-sm font-semibold text-white transition hover:bg-slate-800">
                Verify and continue
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">Did not get a code? <a href="#" class="font-medium text-slate-700">Use a recovery code</a></p>
    </div>
@endsection

