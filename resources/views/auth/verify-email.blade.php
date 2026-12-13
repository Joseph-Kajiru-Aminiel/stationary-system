<x-guest-layout>
    <div class="auth-stagger mb-6 text-center">
        <div class="mx-auto mb-5 grid h-16 w-16 place-items-center rounded-2xl bg-blue-50 text-brand-700 dark:bg-slate-900 dark:text-blue-400">✓</div>
        <h2 class="font-display text-3xl font-extrabold text-slate-950 dark:text-white">Thibitisha barua pepe</h2>
        <p class="mt-3 text-sm leading-6 text-slate-500 dark:text-slate-400">Tumekutumia kiungo cha uthibitisho. Fungua barua pepe yako na ubofye kiungo kabla ya kuendelea.</p>
    </div>
    @if (session('status') == 'verification-link-sent')
        <div class="auth-stagger mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-700">✓ Kiungo kipya kimetumwa.</div>
    @endif
    <div class="auth-stagger flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="auth-button ripple-button">Tuma kiungo tena</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-2 text-sm font-bold text-slate-500 hover:text-brand-700 dark:text-slate-400">Ondoka</button>
        </form>
    </div>
</x-guest-layout>
