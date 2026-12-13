<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" x-data="{ dark: localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }" x-init="$watch('dark', value => { localStorage.theme = value ? 'dark' : 'light'; document.documentElement.classList.toggle('dark', value) }); document.documentElement.classList.toggle('dark', dark)">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'JK Developer Stationary') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=playfair-display:500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="page-enter min-h-screen bg-lavender font-sans text-ink antialiased dark:bg-slate-950 dark:text-slate-100">
        <main class="min-h-screen lg:grid lg:grid-cols-[55%_45%]">
            <aside class="auth-brand-panel relative hidden h-screen overflow-hidden bg-gradient-to-br from-primary-dark via-primary to-primary-dark px-12 text-white lg:flex lg:flex-col lg:justify-between lg:py-10">
                <div class="absolute -left-20 -top-20 h-72 w-72 rounded-full border border-white/10"></div>
                <div class="absolute -right-32 top-1/3 h-80 w-80 rounded-full bg-white/[0.04]"></div>
                <div class="absolute bottom-20 left-1/4 h-px w-[70%] rotate-12 bg-white/10"></div>

                <a href="{{ route('home') }}" class="relative z-10 flex items-center gap-3">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-white text-lg font-black text-brand-700 shadow-xl">JK</span>
                    <span class="font-display text-xl font-bold">JK Developer <span class="text-yellow-300">Stationary</span></span>
                </a>

                <div class="relative z-10 max-w-xl">
                    <p class="mb-5 text-sm font-bold uppercase tracking-[0.22em] text-yellow-300">Usimamizi wa duka kwa kasi</p>
                    <h1 class="font-display text-5xl font-extrabold leading-[1.08]">Kila unachohitaji shuleni na ofisini, <span class="text-yellow-300">sehemu moja.</span></h1>
                    <div class="mt-10 grid grid-cols-3 gap-3">
                        <div class="auth-float rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-md"><svg class="mb-3 h-7 w-7 text-yellow-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16v13H4zM8 3h8v4H8zM8 11h8M8 15h5"/></svg><p class="text-xs font-semibold leading-5">Stoo inafuatiliwa kiotomatiki</p></div>
                        <div class="auth-float-delay rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-md"><svg class="mb-3 h-7 w-7 text-yellow-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M7 9h4M7 13h8"/></svg><p class="text-xs font-semibold leading-5">M-Pesa, Tigo na Airtel</p></div>
                        <div class="auth-float rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-md"><svg class="mb-3 h-7 w-7 text-yellow-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19V5M4 19h16M8 15l3-3 3 2 4-6"/></svg><p class="text-xs font-semibold leading-5">Ripoti za mauzo papo hapo</p></div>
                    </div>
                </div>
                <p class="relative z-10 text-sm text-blue-100">Moshi, Kilimanjaro · Tanzania</p>
            </aside>

            <section class="relative flex min-h-screen items-center justify-center bg-lavender px-5 py-8 lg:px-12 lg:bg-cream">
                <div class="absolute inset-x-0 top-0 h-40 rounded-b-[2.5rem] bg-gradient-to-br from-brand-900 to-brand-700 lg:hidden">
                    <a href="{{ route('home') }}" class="flex h-24 items-center gap-3 px-5 text-white">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-white text-base font-black text-brand-700">JK</span>
                        <span class="font-display font-bold">JK Developer <span class="text-yellow-300">Stationary</span></span>
                    </a>
                </div>
                <div class="relative z-10 mt-20 w-full max-w-md lg:mt-0">
                    <div class="absolute -right-1 -top-12 flex gap-2 lg:-top-20">
                        <button type="button" @click="dark = !dark" class="grid h-10 w-10 place-items-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:-translate-y-0.5 dark:border-slate-700 dark:bg-slate-900 dark:text-yellow-300" :aria-label="dark ? 'Washa mwanga' : 'Washa giza'">
                            <svg x-show="!dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.8A9 9 0 1111.2 3 7 7 0 0021 12.8z"/></svg>
                            <svg x-show="dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41"/></svg>
                        </button>
                    </div>
                    <div class="auth-form-enter rounded-lg border border-border bg-white px-6 py-7 shadow-xl shadow-primary/10 lg:px-8 lg:py-8 dark:bg-slate-950">
                        {{ $slot }}
                        <a href="{{ route('home') }}" class="mt-7 flex items-center justify-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-brand-700 dark:text-slate-400 dark:hover:text-blue-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                            Rudi kwenye website
                        </a>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
