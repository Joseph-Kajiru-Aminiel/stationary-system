@extends('store.layout')
@section('title','Ruhusa imekatazwa')
@section('content')
<div class="grid min-h-[60vh] place-items-center text-center">
    <div class="max-w-md">
        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-red-50 text-2xl font-black text-red-600 dark:bg-red-950/30">403</div>
        <h1 class="mt-5 font-display text-3xl font-extrabold">Huna ruhusa ya ukurasa huu</h1>
        <p class="mt-3 text-slate-500 dark:text-slate-400">Akaunti yako haina kipengele cha kufungua sehemu hii.</p>
        @php
            $user=auth()->user();
            $dashboard = $user?->hasRole('admin') || $user?->hasRole('Admin')
                ? route('admin.dashboard')
                : ($user?->hasRole('cashier') || $user?->hasRole('Cashier')
                    ? route('cashier.dashboard')
                    : ($user?->hasRole('stock_keeper') || $user?->hasRole('Stock Keeper') ? route('stock.dashboard') : route('home')));
        @endphp
        <a href="{{ $dashboard }}" class="mt-6 inline-flex rounded-[10px] bg-blue-700 px-5 py-3 text-sm font-bold text-white">Rudi kwenye dashboard</a>
    </div>
</div>
@endsection
