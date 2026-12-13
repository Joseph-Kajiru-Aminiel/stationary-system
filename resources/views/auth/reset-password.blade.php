<x-guest-layout>
    <div class="auth-stagger mb-7">
        <p class="text-sm font-bold text-brand-700 dark:text-blue-400">Rejesha akaunti</p>
        <h2 class="mt-1 font-display text-3xl font-extrabold text-slate-950 dark:text-white">Weka nenosiri jipya</h2>
    </div>
    <form method="POST" action="{{ route('password.store') }}" x-data="{ show: false }" class="@if($errors->any()) auth-error-shake @endif">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        @foreach([['email','Barua pepe','email','old-email',$request->email],['password','Nenosiri jipya','password','new-password','']] as [$field,$label,$type,$autocomplete,$value])
        <div class="auth-stagger auth-field relative mb-4">
            <input id="{{ $field }}" class="auth-input" type="{{ $type === 'password' ? 'password' : 'email' }}" name="{{ $field }}" value="{{ $value ?: old($field) }}" required @if($field === 'email') autofocus @endif autocomplete="{{ $autocomplete }}" placeholder="{{ $label }}">
            <label for="{{ $field }}" class="auth-label">{{ $label }}</label>
            @error($field)<p class="mt-2 text-sm font-medium text-danger" role="alert">{{ $message }}</p>@enderror
        </div>
        @endforeach
        <div class="auth-stagger auth-field relative mb-5">
            <input id="password_confirmation" class="auth-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Rudia nenosiri">
            <label for="password_confirmation" class="auth-label">Rudia nenosiri</label>
        </div>
        <button type="submit" class="auth-button auth-stagger ripple-button">Weka nenosiri jipya</button>
    </form>
</x-guest-layout>
