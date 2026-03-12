@extends('layouts.auth')

@section('content')
    <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/60">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 grid h-14 w-14 place-content-center rounded-2xl bg-slate-900 font-semibold text-white">AP</div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Welcome back</h1>
            <p class="mt-2 text-sm text-slate-500">Sign in to your agency client portal.</p>
        </div>

        <form class="space-y-5" method="POST" action="#">
            @csrf
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" class="h-11 w-full rounded-xl border border-slate-300 px-3 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200" placeholder="you@agency.com">
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                <input id="password" name="password" type="password" class="h-11 w-full rounded-xl border border-slate-300 px-3 text-sm outline-none focus:border-slate-400 focus:ring-2 focus:ring-slate-200" placeholder="Enter your password">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-slate-900 focus:ring-slate-300">
                    Remember me
                </label>
                <a href="#" class="font-medium text-slate-700 hover:text-slate-900">Forgot password?</a>
            </div>

            <button type="submit" class="h-11 w-full rounded-xl bg-slate-900 text-sm font-semibold text-white transition hover:bg-slate-800">
                Login
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">2FA enabled? Continue on the <a href="{{ route('two-factor') }}" class="font-medium text-slate-700">verification page</a>.</p>
    </div>
@endsection

