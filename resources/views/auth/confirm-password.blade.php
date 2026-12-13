<x-guest-layout>
    <div class="auth-stagger mb-6">
        <h2 class="font-display text-3xl font-extrabold text-slate-950 dark:text-white">Thibitisha nenosiri</h2>
        <p class="mt-3 text-sm leading-6 text-slate-500 dark:text-slate-400">Hii ni eneo lenye ulinzi. Tafadhali thibitisha nenosiri lako kabla ya kuendelea.</p>
    </div>
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="auth-stagger auth-field relative mb-5">
            <input id="password" class="auth-input" type="password" name="password" required autocomplete="current-password" placeholder="Nenosiri">
            <label for="password" class="auth-label">Nenosiri</label>
            @error('password')<p class="mt-2 text-sm font-medium text-danger" role="alert">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="auth-button auth-stagger ripple-button">Thibitisha</button>
    </form>
</x-guest-layout>
