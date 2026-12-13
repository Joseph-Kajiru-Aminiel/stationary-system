<!DOCTYPE html>
<html lang="sw" class="scroll-smooth" x-data="{ dark: localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches), drawer: false }" x-init="$watch('dark', v => { localStorage.theme=v?'dark':'light'; document.documentElement.classList.toggle('dark',v) }); document.documentElement.classList.toggle('dark',dark)">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Paneli') — JK Developer Stationary</title>
    <link rel="preconnect" href="https://fonts.bunny.net"><link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=playfair-display:500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased dark:bg-slate-950 dark:text-slate-100">
<div x-cloak x-show="drawer" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" @click="drawer=false" aria-hidden="true"></div>
<aside :class="drawer ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 flex w-[280px] flex-col border-r border-slate-200 bg-white px-3 py-4 transition-transform duration-200 dark:border-slate-800 dark:bg-slate-900 lg:translate-x-0 lg:w-[240px]">
    <div class="flex h-14 items-center justify-between px-2">
        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="JK Developer Stationary">
            <span class="grid h-10 w-10 place-items-center rounded-lg bg-primary font-display text-sm font-semibold text-white">JK</span>
            <span class="font-display text-sm font-semibold leading-tight text-ink dark:text-white">JK Developer<br><span class="text-primary dark:text-lavender">Stationary</span></span>
        </a>
        <button type="button" @click="drawer=false" class="grid h-9 w-9 place-items-center rounded-lg text-slate-500 lg:hidden" aria-label="Funga menyu">×</button>
    </div>
    @php $role = auth()->user()->getRoleNames()->first(); @endphp
    <p class="mx-3 mt-5 text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">{{ $role }}</p>
    <nav class="mt-2 flex-1 space-y-1 overflow-y-auto" aria-label="Menyu kuu">
        @can('reports.financial')<a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard')?'is-active':'' }}"><span>▦</span><span>Dashboard</span></a>@endcan
        @can('sales.view_own')@cannot('reports.financial')<a href="{{ route('cashier.dashboard') }}" class="sidebar-link {{ request()->routeIs('cashier.dashboard')?'is-active':'' }}"><span>▦</span><span>Dashboard</span></a>@endcannot @endcan
        @can('stock.view')@cannot('reports.financial')@cannot('sales.view_own')<a href="{{ route('stock.dashboard') }}" class="sidebar-link {{ request()->routeIs('stock.dashboard')?'is-active':'' }}"><span>▦</span><span>Dashboard</span></a>@endcannot @endcannot @endcan
        @can('sales.create')<a href="{{ route('cashier.dashboard') }}#pos" class="sidebar-link"><span>₸</span><span>Uza (POS)</span></a>@endcan
        @can('sales.view_all')<a href="{{ route('admin.workspace',['section'=>'sales']) }}" class="sidebar-link {{ request()->route('section')==='sales'?'is-active':'' }}"><span>≡</span><span>Mauzo</span></a>@endcan
        @can('sales.view_own')<a href="{{ route('cashier.workspace',['section'=>'my-sales']) }}" class="sidebar-link {{ request()->route('section')==='my-sales'?'is-active':'' }}"><span>≡</span><span>Mauzo Yangu</span></a>@endcan
        @can('customers.view')<a href="{{ auth()->user()->can('sales.view_all') ? route('admin.workspace',['section'=>'customers']) : route('cashier.workspace',['section'=>'customers']) }}" class="sidebar-link"><span>♙</span><span>Wateja na Madeni</span></a>@endcan
        @if($role!=='cashier')@can('products.view')<a href="{{ route('admin.bidhaa.index') }}" class="sidebar-link {{ request()->routeIs('admin.bidhaa.*')?'is-active':'' }}"><span>◇</span><span>Bidhaa</span></a>@endcan @endif
        @if($role!=='cashier')@can('stock.view')<a href="{{ route('stock.dashboard') }}" class="sidebar-link {{ request()->routeIs('stock.dashboard')?'is-active':'' }}"><span>▣</span><span>Stoo</span></a>@endcan @endif
        @can('products.view')@cannot('sales.view_all')<a href="{{ route('cashier.workspace',['section'=>'price-search']) }}" class="sidebar-link"><span>⌕</span><span>Tafuta Bei</span></a>@endcannot @endcan
        @if($role==='stock_keeper')@can('stock.receive')<a href="{{ route('stock.workspace',['section'=>'receiving']) }}" class="sidebar-link"><span>⇧</span><span>Pokea Bidhaa</span></a>@endcan @endif
        @can('stock.take')<a href="{{ route('stock.workspace',['section'=>'stock-take']) }}" class="sidebar-link"><span>✓</span><span>Stock Take</span></a>@endcan
        @can('purchases.view')<a href="{{ auth()->user()->can('reports.financial') ? route('admin.workspace',['section'=>'purchases']) : route('stock.workspace',['section'=>'purchases']) }}" class="sidebar-link"><span>▤</span><span>Manunuzi na Suppliers</span></a>@endcan
        @can('orders.view')<a href="{{ auth()->user()->can('reports.financial') ? route('admin.workspace',['section'=>'orders']) : route('cashier.workspace',['section'=>'orders']) }}" class="sidebar-link"><span>▧</span><span>Oda za Mtandaoni</span></a>@endcan
        @can('print_jobs.view')<a href="{{ auth()->user()->can('reports.financial') ? route('admin.workspace',['section'=>'printing']) : route('cashier.workspace',['section'=>'printing']) }}" class="sidebar-link"><span>▤</span><span>Printing</span></a>@endcan
        @can('expenses.manage')<a href="{{ route('admin.workspace',['section'=>'expenses']) }}" class="sidebar-link"><span>−</span><span>Matumizi</span></a>@endcan
        @can('reports.financial')<a href="{{ route('admin.workspace',['section'=>'reports']) }}" class="sidebar-link"><span>▥</span><span>Ripoti</span></a>@endcan
        @can('reports.stock')<a href="{{ auth()->user()->can('reports.financial') ? route('admin.workspace',['section'=>'stock-reports']) : route('stock.workspace',['section'=>'stock-reports']) }}" class="sidebar-link"><span>▥</span><span>Ripoti za Stoo</span></a>@endcan
        @can('products.print_barcode')<a href="{{ route('stock.workspace',['section'=>'barcode']) }}" class="sidebar-link"><span>▥</span><span>Barcode</span></a>@endcan
        @can('notifications.send')<a href="{{ route('admin.workspace',['section'=>'notifications']) }}" class="sidebar-link"><span>♢</span><span>Notifications</span></a>@endcan
        @can('users.manage')<a href="{{ route('admin.users.index') }}" class="sidebar-link"><span>♙</span><span>Watumiaji</span></a>@endcan
        @can('settings.manage')<a href="{{ route('admin.settings.store') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*')?'is-active':'' }}"><span>⚙</span><span>Settings</span></a>@endcan
        @can('audit.view')<a href="{{ route('admin.workspace',['section'=>'audit']) }}" class="sidebar-link"><span>◷</span><span>Audit Log</span></a>@endcan
        @can('shift.close')<a href="{{ route('cashier.workspace',['section'=>'shift']) }}" class="sidebar-link"><span>◷</span><span>Funga Zamu</span></a>@endcan
        <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*')?'is-active':'' }}"><span>♙</span><span>{{ auth()->user()->can('reports.financial')?'Profile':'Profile Yangu' }}</span></a>
    </nav>
    <div class="border-t border-slate-200 px-2 pt-3 dark:border-slate-800">
        <div class="flex items-center gap-3 rounded-[10px] px-2 py-2"><span class="grid h-9 w-9 place-items-center rounded-full bg-blue-100 font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span><div class="min-w-0"><p class="truncate text-sm font-bold">{{ auth()->user()->name }}</p><p class="text-xs text-slate-500">{{ $role }}</p></div></div>
    </div>
</aside>
<div class="lg:pl-[240px]">
    <header class="sticky top-0 z-30 h-16 border-b border-slate-200 bg-white/95 px-4 backdrop-blur-md dark:border-slate-800 dark:bg-slate-900/95 sm:px-6">
        <div class="flex h-full items-center justify-between gap-3">
            <div class="flex min-w-0 items-center gap-2"><button type="button" @click="drawer=true" class="grid h-10 w-10 shrink-0 place-items-center rounded-[10px] border border-slate-200 dark:border-slate-700 lg:hidden" aria-label="Fungua menyu">☰</button><h2 class="truncate font-display text-sm font-bold sm:text-base">@yield('title','Dashboard')</h2></div>
            <div class="flex items-center gap-2">
                <button type="button" class="hidden h-10 items-center gap-2 rounded-[10px] border border-slate-200 px-3 text-sm text-slate-500 dark:border-slate-700 md:flex" @click="$dispatch('open-search')" aria-label="Tafuta haraka"><span>⌕</span><span>Utafutaji</span><kbd class="rounded border px-1.5 py-0.5 text-[10px]">Ctrl K</kbd></button>
                <button type="button" @click="dark=!dark" class="grid h-10 w-10 place-items-center rounded-[10px] border border-slate-200 text-slate-600 dark:border-slate-700 dark:text-yellow-300" :aria-label="dark?'Washa mwanga':'Washa giza'"><span x-show="!dark">☾</span><span x-show="dark">☀</span></button>
                <div x-data="{open:false}" class="relative">
                    <button type="button" @click="open=!open" class="relative grid h-10 w-10 place-items-center rounded-[10px] border border-slate-200 dark:border-slate-700" aria-label="Arifa"><span>♢</span><span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-red-500"></span></button>
                    <div x-cloak x-show="open" @click.outside="open=false" x-transition class="absolute right-0 mt-2 w-72 rounded-[12px] border border-slate-200 bg-white p-3 shadow-xl dark:border-slate-700 dark:bg-slate-900"><p class="font-bold">Arifa</p><p class="mt-2 text-sm text-slate-500">Hakuna arifa mpya ambazo hazijasomwa.</p></div>
                </div>
                <div x-data="{open:false}" class="relative">
                    <button type="button" @click="open=!open" class="flex h-10 items-center gap-2 rounded-[10px] px-1 text-left" aria-label="Menyu ya mtumiaji"><span class="grid h-9 w-9 place-items-center rounded-full bg-blue-100 font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span></button>
                    <div x-cloak x-show="open" @click.outside="open=false" x-transition class="absolute right-0 mt-2 w-56 rounded-[12px] border border-slate-200 bg-white p-2 shadow-xl dark:border-slate-700 dark:bg-slate-900"><div class="px-3 py-2"><p class="truncate font-bold">{{ auth()->user()->name }}</p><p class="text-xs text-slate-500">{{ $role }}</p></div><a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800">Profile</a><form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full rounded-lg px-3 py-2 text-left text-sm font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-950/30">Toka</button></form></div>
                </div>
            </div>
        </div>
    </header>
    <main class="p-4 sm:p-6 lg:p-8">
        @if(session('success'))<div role="status" class="mb-5 rounded-[12px] border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800 dark:border-green-900 dark:bg-green-950/30 dark:text-green-300">{{ session('success') }}</div>@endif
        @if($errors->any())<div role="alert" class="mb-5 rounded-[12px] border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800 dark:border-red-900 dark:bg-red-950/30 dark:text-red-300">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
