<x-guest-layout>
    <div class="auth-stagger mb-7">
        <p class="text-sm font-bold text-brand-700 dark:text-blue-400">Ingia kwenye akaunti</p>
        <h2 class="mt-1 font-display text-3xl font-extrabold text-slate-950 dark:text-white">Karibu tena 👋</h2>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Ingia kusimamia duka lako.</p>
    </div>
    <x-auth-session-status class="auth-stagger mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}" x-data="{ show: false, loading: false, remember: false }" @submit="loading = true" class="@if($errors->any()) auth-error-shake @endif">
        @csrf
        <div class="auth-stagger auth-field relative mb-5">
            <svg class="absolute left-3.5 top-3.5 h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
            <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Barua pepe">
            <label for="email" class="auth-label">Barua pepe</label>
            @error('email')<p class="mt-2 text-sm font-medium text-danger" role="alert">{{ $message }}</p>@enderror
        </div>
        <div class="auth-stagger auth-field relative mb-5">
            <svg class="absolute left-3.5 top-3.5 h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/></svg>
            <input id="password" class="auth-input" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="Nenosiri">
            <label for="password" class="auth-label">Nenosiri</label>
            <button type="button" @click="show = !show" class="absolute right-3.5 top-3.5 text-slate-400 hover:text-slate-700" :aria-label="show ? 'Ficha nenosiri' : 'Onyesha nenosiri'">
                <svg x-show="!show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg x-show="show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.5 5.2A10.8 10.8 0 0112 5c6.5 0 10 7 10 7a15 15 0 01-3.1 3.8M6.2 6.2C3.5 8.2 2 12 2 12s3.5 7 10 7c1.3 0 2.5-.3 3.5-.7"/></svg>
            </button>
            @error('password')<p class="mt-2 text-sm font-medium text-danger" role="alert">{{ $message }}</p>@enderror
        </div>
        <div class="auth-stagger mb-6 flex items-center justify-between">
            <label for="remember_me" class="flex cursor-pointer items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                <button type="button" @click="remember = !remember" class="relative h-6 w-11 rounded-full transition" :class="remember ? 'bg-brand-700' : 'bg-slate-300 dark:bg-slate-700'" role="switch" :aria-checked="remember">
                    <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow transition" :class="remember ? 'translate-x-5' : 'translate-x-0'"></span>
                </button>
                <input id="remember_me" type="checkbox" name="remember" x-model="remember" class="sr-only">Nikumbuke
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-brand-700 hover:underline dark:text-blue-400" href="{{ route('password.request') }}">Umesahau nenosiri?</a>
            @endif
        </div>
        <button type="submit" class="auth-button auth-stagger ripple-button" :disabled="loading">
            <span x-show="!loading">Ingia</span>
            <svg x-show="loading" class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="4"/><path class="opacity-75" d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="4"/></svg>
        </button>
    </form>
</x-guest-layout>
