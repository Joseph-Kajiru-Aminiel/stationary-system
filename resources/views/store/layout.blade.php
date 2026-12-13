<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','JK Developer Stationary | Vifaa vya shule na ofisi')</title>
    <meta name="description" content="@yield('description','Nunua vifaa vya shule na ofisi Moshi. Agiza stationery, printing, photocopy, lamination na binding kwa urahisi.')">
    <meta name="theme-color" content="#6B4E9B">
    <meta property="og:type" content="website"><meta property="og:title" content="@yield('title','JK Developer Stationary')"><meta property="og:description" content="@yield('description','Kila unachohitaji shuleni na ofisini, sehemu moja.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.bunny.net"><link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&family=playfair-display:500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('structured-data')
</head>
<body class="page-enter bg-slate-50 font-sans text-slate-900">
@php
    $storeName = \App\Models\Setting::value('store_name','JK Developer Stationary');
    $storePhone = \App\Models\Setting::value('store_phone','+255 754 000 000');
    $storeEmail = \App\Models\Setting::value('store_email','');
    $digits = preg_replace('/\D/','',$storePhone);
    $waNumber = str_starts_with($digits,'0') ? '255'.substr($digits,1) : ltrim($digits,'+');
@endphp
<header data-store-header class="sticky top-0 z-40 border-b border-border bg-white/95 backdrop-blur-xl transition duration-200">
    <div class="mx-auto flex min-h-16 max-w-7xl items-center gap-3 px-4 py-2">
        <button type="button" class="grid h-10 w-10 shrink-0 place-items-center rounded-lg border border-slate-200 md:hidden" @click="$dispatch('toggle-store-menu')" aria-label="Fungua menyu">☰</button>
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2" aria-label="{{ $storeName }} mwanzo"><span class="grid h-10 w-10 place-items-center rounded-lg bg-primary font-display font-semibold text-white">JK</span><span class="hidden font-display text-sm font-semibold leading-tight text-ink sm:block">{{ $storeName }}</span></a>
        <form action="{{ route('products') }}" method="GET" class="hidden min-w-0 flex-1 md:block">
            <label class="sr-only" for="store-search">Tafuta bidhaa</label>
            <div class="relative mx-auto max-w-xl"><svg class="absolute left-3 top-3 h-5 w-5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg><input id="store-search" type="search" name="q" value="{{ request('q') }}" placeholder="Tafuta daftari, kalamu, karatasi..." class="h-11 w-full rounded-lg border-border bg-cream pl-10 text-sm focus:border-primary focus:ring-primary"></div>
        </form>
        <nav class="hidden items-center gap-4 text-sm font-semibold lg:flex" aria-label="Menyu kuu"><a href="{{ route('products') }}" class="hover:text-blue-700">Bidhaa</a><a href="{{ route('services') }}" class="hover:text-blue-700">Huduma</a><a href="{{ route('track.show') }}" class="hover:text-blue-700">Fuatilia oda</a></nav>
        <a href="tel:{{ $storePhone }}" class="hidden rounded-xl border border-slate-200 px-3 py-2 text-sm font-bold md:block">{{ $storePhone }}</a>
        <button type="button" class="rounded-lg border border-slate-200 px-2 py-2 text-xs font-extrabold" aria-label="Lugha: Kiswahili">SW <span class="text-slate-400">/ EN</span></button>
        <a href="{{ route('cart') }}" class="relative rounded-lg bg-primary px-3 py-2.5 text-xs font-extrabold uppercase tracking-wide text-white transition hover:bg-primary-dark" aria-label="Fungua kikapu">
            <span>Kikapu</span>
            <span data-cart-count class="ml-1 inline-flex min-w-5 justify-center rounded-full bg-yellow-400 px-1.5 text-xs font-black text-slate-950">{{ collect(session('cart',[]))->sum('quantity') }}</span>
        </a>
    </div>
    <div x-data="{open:false}" @toggle-store-menu.window="open=!open" x-show="open" x-cloak x-transition class="border-t border-slate-100 bg-white px-4 py-3 md:hidden">
        <form action="{{ route('products') }}" method="GET"><input name="q" placeholder="Tafuta bidhaa..." class="h-11 w-full rounded-xl border-slate-200"></form>
        <nav class="mt-3 flex flex-wrap gap-4 text-sm font-semibold"><a href="{{ route('products') }}">Bidhaa</a><a href="{{ route('services') }}">Huduma</a><a href="{{ route('track.show') }}">Fuatilia oda</a><a href="{{ route('contact') }}">Wasiliana</a></nav>
    </div>
</header>
<main>@if(session('success'))<div class="mx-auto mt-4 max-w-7xl px-4"><div role="status" aria-live="polite" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">{{ session('success') }}</div></div>@endif @yield('content')</main>
<a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="whatsapp-ring fixed bottom-5 right-5 z-40 grid h-14 w-14 place-items-center rounded-full bg-green-600 text-xl font-black text-white shadow-lg" aria-label="Wasiliana nasi WhatsApp">W</a>
<footer class="mt-16 bg-primary-dark text-white">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:grid-cols-2 lg:grid-cols-4">
        <div><a href="{{ route('home') }}" class="flex items-center gap-3 text-white"><span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-700 font-black text-yellow-300">JK</span><b class="font-display">{{ $storeName }}</b></a><p class="mt-4 text-sm leading-6">Kila unachohitaji shuleni na ofisini, sehemu moja.</p></div>
        <div><b class="text-white">Nunua</b><div class="mt-4 grid gap-2 text-sm"><a href="{{ route('products') }}">Bidhaa zote</a><a href="{{ route('cart') }}">Kikapu</a><a href="{{ route('track.show') }}">Fuatilia oda</a><a href="{{ route('contact') }}">Wasiliana nasi</a></div></div>
        <div><b class="text-white">Huduma</b><div class="mt-4 grid gap-2 text-sm"><a href="{{ route('services') }}">Photocopy na Printing</a><a href="{{ route('services') }}">Lamination na Binding</a><p>M-Pesa · Tigo Pesa · Airtel Money</p></div></div>
        <div><b class="text-white">Tembelea duka</b><div class="mt-4 grid gap-2 text-sm"><p>{{ \App\Models\Setting::value('store_address','Moshi, Kilimanjaro, Tanzania') }}</p><p>{{ \App\Models\Setting::value('store_hours','Jumatatu–Jumamosi, 2:00 asubuhi – 12:00 jioni') }}</p><a href="tel:{{ $storePhone }}">{{ $storePhone }}</a>@if($storeEmail)<a href="mailto:{{ $storeEmail }}">{{ $storeEmail }}</a>@endif<a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer">WhatsApp</a></div></div>
    </div>
    <div class="border-t border-white/10 py-4 text-center text-xs text-slate-500">© {{ date('Y') }} {{ $storeName }} · Tanzania</div>
</footer>
</body>
</html>
