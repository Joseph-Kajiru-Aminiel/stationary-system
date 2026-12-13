<x-guest-layout>
    <div class="auth-stagger mb-6 text-center">
        <div class="mx-auto mb-5 grid h-16 w-16 place-items-center rounded-2xl bg-blue-50 text-brand-700 dark:bg-slate-900 dark:text-blue-400"><svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 7l9 6 9-6"/></svg></div>
        <h2 class="font-display text-3xl font-extrabold text-slate-950 dark:text-white">Umesahau nenosiri?</h2>
        <p class="mt-3 text-sm leading-6 text-slate-500 dark:text-slate-400">Usijali. Weka barua pepe yako na tutatuma kiungo cha kuweka jipya.</p>
    </div>
    <x-auth-session-status class="auth-stagger mb-4" :status="session('status')" />
    @if (session('status'))
        <div class="auth-stagger mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-700 dark:border-green-900 dark:bg-green-950/30 dark:text-green-400">✓ Kiungo cha kuweka nenosiri kimetumwa.</div>
    @endif
    <form method="POST" action="{{ route('password.email') }}" class="@if($errors->any()) auth-error-shake @endif">
        @csrf
        <div class="auth-stagger auth-field relative mb-5">
            <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Barua pepe">
            <label for="email" class="auth-label">Barua pepe</label>
            @error('email')<p class="mt-2 text-sm font-medium text-danger" role="alert">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="auth-button auth-stagger ripple-button">Tuma kiungo cha kuweka nenosiri</button>
        <a href="{{ route('login') }}" class="auth-stagger mt-5 block text-center text-sm font-bold text-brand-700 dark:text-blue-400">Rudi kuingia</a>
    </form>
</x-guest-layout>
