<x-guest-layout>
    <div class="auth-stagger mb-6">
        <p class="text-sm font-bold text-brand-700 dark:text-blue-400">Akaunti mpya</p>
        <h2 class="mt-1 font-display text-3xl font-extrabold text-slate-950 dark:text-white">Jisajili</h2>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Unda akaunti ya kusimamia biashara yako.</p>
    </div>
    <form method="POST" action="{{ route('register') }}" x-data="{ show: false, showConfirm: false, password: '', loading: false }" @submit="loading = true" class="@if($errors->any()) auth-error-shake @endif">
        @csrf
        @foreach([
            ['name','Jina kamili','text','name','user'],
            ['email','Barua pepe','email','username','mail']
        ] as [$field,$label,$type,$autocomplete,$icon])
        <div class="auth-stagger auth-field relative mb-4">
            <input id="{{ $field }}" class="auth-input" type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" required @if($field === 'name') autofocus @endif autocomplete="{{ $autocomplete }}" placeholder="{{ $label }}">
            <label for="{{ $field }}" class="auth-label">{{ $label }}</label>
            @error($field)<p class="mt-2 text-sm font-medium text-danger" role="alert">{{ $message }}</p>@enderror
        </div>
        @endforeach
        <div class="auth-stagger auth-field relative mb-3">
            <input id="password" class="auth-input" :type="show ? 'text' : 'password'" name="password" x-model="password" required autocomplete="new-password" placeholder="Nenosiri">
            <label for="password" class="auth-label">Nenosiri</label>
            <button type="button" @click="show = !show" class="absolute right-3.5 top-3.5 text-slate-400" aria-label="Onyesha au ficha nenosiri">◎</button>
            @error('password')<p class="mt-2 text-sm font-medium text-danger" role="alert">{{ $message }}</p>@enderror
        </div>
        <div class="auth-stagger mb-5">
            <div class="grid grid-cols-4 gap-1">
                <span class="h-1.5 rounded-full" :class="password.length >= 1 ? 'bg-danger' : 'bg-slate-200 dark:bg-slate-700'"></span>
                <span class="h-1.5 rounded-full" :class="password.length >= 6 ? 'bg-warning' : 'bg-slate-200 dark:bg-slate-700'"></span>
                <span class="h-1.5 rounded-full" :class="password.length >= 9 ? 'bg-brand-500' : 'bg-slate-200 dark:bg-slate-700'"></span>
                <span class="h-1.5 rounded-full" :class="password.length >= 12 ? 'bg-success' : 'bg-slate-200 dark:bg-slate-700'"></span>
            </div>
            <p class="mt-1.5 text-xs text-slate-500">Angalau herufi 8, pamoja na namba na herufi kubwa.</p>
        </div>
        <div class="auth-stagger auth-field relative mb-5">
            <input id="password_confirmation" class="auth-input" :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" placeholder="Rudia nenosiri">
            <label for="password_confirmation" class="auth-label">Rudia nenosiri</label>
            <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3.5 top-3.5 text-slate-400" aria-label="Onyesha au ficha uthibitisho">◎</button>
        </div>
        <button type="submit" class="auth-button auth-stagger ripple-button" :disabled="loading">
            <span x-show="!loading">Jisajili</span><svg x-show="loading" class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="4"/><path class="opacity-75" d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="4"/></svg>
        </button>
        <p class="auth-stagger mt-5 text-center text-sm text-slate-500">Una akaunti tayari? <a href="{{ route('login') }}" class="font-bold text-brand-700 dark:text-blue-400">Ingia</a></p>
    </form>
</x-guest-layout>
