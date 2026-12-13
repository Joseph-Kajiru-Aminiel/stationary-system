<x-guest-layout>
    <h1 class="font-display text-3xl font-extrabold text-slate-950 dark:text-white">Badilisha nenosiri la muda</h1>
    <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Kwa usalama wa akaunti yako, weka nenosiri jipya kabla ya kutumia mfumo.</p>
    <form method="POST" action="{{ route('password.force.update') }}" class="mt-6 space-y-4">
        @csrf @method('PUT')
        <div class="auth-field relative"><input id="password" type="password" name="password" autocomplete="new-password" required placeholder="Nenosiri jipya" class="auth-input"><label for="password" class="auth-label">Nenosiri jipya</label>@error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
        <div class="auth-field relative"><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required placeholder="Rudia nenosiri" class="auth-input"><label for="password_confirmation" class="auth-label">Rudia nenosiri</label></div>
        <button class="auth-button">Hifadhi nenosiri jipya</button>
    </form>
</x-guest-layout>
