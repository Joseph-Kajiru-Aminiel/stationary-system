@extends('admin.layout')
@section('title','Dashboard')
@section('content')
<x-page-header title="Habari za {{ now()->hour < 12 ? 'asubuhi' : (now()->hour < 18 ? 'mchana' : 'jioni') }}, {{ auth()->user()->name }}" eyebrow="Muhtasari wa biashara">
    <form method="GET" class="flex items-center gap-2">
        <select name="period" class="h-10 rounded-[10px] border-slate-200 bg-white text-sm dark:border-slate-700 dark:bg-slate-900" onchange="this.form.submit()">
            @foreach(['today'=>'Leo','week'=>'Wiki','month'=>'Mwezi','year'=>'Mwaka','custom'=>'Tarehe maalum'] as $key=>$label)<option value="{{ $key }}" @selected($period==$key)>{{ $label }}</option>@endforeach
        </select>
        @if($period==='custom')<input type="date" name="date" value="{{ $customDate }}" class="h-10 rounded-[10px] border-slate-200 bg-white text-sm dark:border-slate-700 dark:bg-slate-900" onchange="this.form.submit()">@endif
        <button type="submit" class="h-10 rounded-[10px] border border-slate-200 px-3 text-sm font-bold dark:border-slate-700" title="Onyesha upya" aria-label="Onyesha upya">↻</button>
    </form>
</x-page-header>
@if($stats['lowStockCount'])
<x-alert-banner tone="orange" title="Dhumini: {{ $stats['lowStockCount'] }} bidhaa zinahitaji kuagizwa"><p class="mt-1 text-sm">Angalia orodha ya stoo chini ili usiishie bila bidhaa.</p></x-alert-banner>
@endif
<div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <x-stat-card label="Mauzo" :value="number_format($stats['sales'],0,'.',',').' TZS'" icon="Tsh" tone="blue" :change="$stats['salesChange']"/>
    <x-stat-card label="Faida halisi" :value="number_format($stats['profit'],0,'.',',').' TZS'" icon="↗" tone="green"/>
    <x-stat-card label="Miamala" :value="number_format($stats['transactions'])" icon="≡" tone="blue"/>
    <x-stat-card label="Madeni ya wateja" :value="number_format($stats['debt'],0,'.',',').' TZS'" icon="!" tone="orange"/>
    <x-stat-card label="Matumizi" :value="number_format($stats['expenses'],0,'.',',').' TZS'" icon="−" tone="red"/>
    <x-stat-card label="Thamani ya stoo" :value="number_format($stats['stockValue'],0,'.',',').' TZS'" icon="▣" tone="green"/>
</div>
<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-12">
    <x-chart-card title="Mauzo na faida" subtitle="Siku 30 zilizopita" class="xl:col-span-8"><div class="h-72"><canvas id="adminSalesChart"></canvas></div></x-chart-card>
    <x-chart-card title="Malipo kwa njia" subtitle="Kwa kipindi ulichochagua" class="xl:col-span-4"><div class="mx-auto h-72 max-w-xs"><canvas id="paymentChart"></canvas></div></x-chart-card>
    <x-chart-card title="Mauzo kwa kategoria" class="xl:col-span-5"><div class="h-72"><canvas id="categoryChart"></canvas></div></x-chart-card>
    <section class="rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900 xl:col-span-7">
        <div class="flex items-center justify-between"><h2 class="font-display text-base font-bold">Bidhaa 5 bora</h2><a href="{{ route('admin.bidhaa.index') }}" class="text-sm font-bold text-blue-700 dark:text-blue-400">Tazama zote</a></div>
        <div class="mt-5 space-y-4">@forelse($stats['topProducts'] as $product)<div><div class="flex justify-between gap-3 text-sm"><span class="font-semibold">{{ $product->name }}</span><b>{{ number_format($product->quantity) }} ziliuzwa</b></div><div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800"><div class="h-full rounded-full bg-blue-600" style="width:{{ max(8,($product->quantity/max(1,$stats['topProducts']->max('quantity')))*100) }}%"></div></div></div>@empty<x-empty-state text="Bado hakuna mauzo ya bidhaa."/>@endforelse</div>
    </section>
</div>
<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-12">
    <section class="rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900 xl:col-span-4"><h2 class="font-display font-bold">Wafanyakazi bora</h2><div class="mt-4 space-y-3">@forelse($stats['cashiers'] as $cashier)<div class="flex items-center justify-between rounded-[10px] bg-slate-50 px-3 py-3 dark:bg-slate-800/60"><div><p class="font-bold">{{ $cashier->cashier_name }}</p><p class="text-xs text-slate-500">{{ $cashier->transactions }} mauzo</p></div><b class="text-sm">{{ number_format($cashier->total) }} TZS</b></div>@empty<x-empty-state/>@endforelse</div></section>
    <section class="rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900 xl:col-span-4"><h2 class="font-display font-bold">Wateja wenye madeni makubwa</h2><div class="mt-4 space-y-3">@forelse($stats['debtCustomers'] as $debt)<div class="flex items-center justify-between gap-3"><div class="min-w-0"><p class="truncate font-bold">{{ $debt->customer_name }}</p><p class="text-xs text-slate-500">{{ $debt->customer_phone }}</p></div><div class="text-right"><b class="block text-sm text-orange-700">{{ number_format($debt->balance) }} TZS</b><a href="https://wa.me/255{{ ltrim(preg_replace('/\D/','',$debt->customer_phone),'0') }}" target="_blank" class="text-xs font-bold text-green-700">Kumbusha</a></div></div>@empty<x-empty-state text="Hakuna madeni ya muda huu."/>@endforelse</div></section>
    <section class="rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900 xl:col-span-4"><h2 class="font-display font-bold">Stoo inayoisha</h2><div class="mt-4 space-y-3">@forelse($stats['lowStock'] as $product)<div class="flex items-center justify-between"><div><p class="font-bold">{{ $product->name }}</p><p class="text-xs text-orange-700">Imesalia {{ $product->stock }}</p></div><a href="{{ route('stock.dashboard') }}" class="rounded-lg bg-orange-50 px-3 py-2 text-xs font-bold text-orange-800 dark:bg-orange-950/30">Agiza</a></div>@empty<x-empty-state text="Stoo zote ziko salama."/>@endforelse</div></section>
</div>
<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-12">
    <section class="rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900 xl:col-span-7"><h2 class="font-display font-bold">Vitendo vya haraka</h2><div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-5"><x-quick-action :href="route('admin.bidhaa.create')" icon="+" tone="blue">Ongeza bidhaa</x-quick-action><x-quick-action :href="route('cashier.dashboard')" icon="T" tone="yellow">Uza POS</x-quick-action><x-quick-action :href="route('admin.orders.index')" icon="+" tone="slate">Oda mpya</x-quick-action><x-quick-action :href="route('stock.dashboard')" icon="−" tone="orange" style="background:#D97706;color:white">Matumizi</x-quick-action><x-quick-action :href="route('admin.dashboard')" icon="▧" tone="slate">Ripoti</x-quick-action></div></section>
    <section class="rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900 xl:col-span-5"><h2 class="font-display font-bold">Shughuli za hivi karibuni</h2><div class="mt-4 space-y-3">@forelse($stats['auditLogs'] as $log)<div class="flex gap-3"><span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-blue-600"></span><div><p class="text-sm font-semibold">{{ $log->action }}</p><p class="text-xs text-slate-500">{{ $log->user?->name }} · {{ $log->created_at->diffForHumans() }}</p></div></div>@empty<x-empty-state text="Hakuna shughuli zilizorekodiwa."/>@endforelse</div></section>
</div>
<section class="mt-6 rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><h2 class="font-display font-bold">Oda za mtandaoni mpya</h2><x-data-table class="mt-4"><thead class="text-slate-500"><tr><th class="border-b py-3 dark:border-slate-800">Oda</th><th class="border-b py-3 dark:border-slate-800">Mteja</th><th class="border-b py-3 text-right dark:border-slate-800">Jumla</th><th class="border-b py-3 dark:border-slate-800">Hali</th></tr></thead><tbody>@forelse($stats['orders'] as $order)<tr class="border-b last:border-0 dark:border-slate-800"><td class="py-3 font-bold">{{ $order->order_number }}</td><td>{{ $order->customer_name ?: $order->customer?->name }}</td><td class="text-right font-semibold">{{ number_format($order->total) }} TZS</td><td><x-badge tone="{{ $order->status==='new'?'blue':($order->status==='ready'?'green':'orange') }}">{{ $order->status }}</x-badge></td></tr>@empty<tr><td colspan="4"><x-empty-state class="my-4"/></td></tr>@endforelse</tbody></x-data-table></section>
<script>
document.addEventListener('DOMContentLoaded',()=>{
 const dark=document.documentElement.classList.contains('dark'), grid=dark?'rgba(148,163,184,.12)':'rgba(148,163,184,.18)';
 Chart.defaults.font.family='Inter';
 new Chart(document.getElementById('adminSalesChart'),{type:'line',data:{labels:@json($stats['salesByDay']->pluck('date')),datasets:[{label:'Mauzo',data:@json($stats['salesByDay']->pluck('total')),borderColor:'#6B4E9B',backgroundColor:'rgba(107,78,155,.12)',fill:true,tension:.35},{label:'Faida',data:@json($stats['profitByDay']->pluck('profit')),borderColor:'#2E8B6A',backgroundColor:'rgba(46,139,106,.08)',fill:true,tension:.35}]},options:{responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},plugins:{legend:{position:'bottom'},tooltip:{callbacks:{label:c=>`${c.dataset.label}: ${Number(c.parsed.y).toLocaleString()} TZS`}}},scales:{x:{grid:{display:false}},y:{grid:{color:grid},ticks:{callback:v=>`${Number(v).toLocaleString()} TZS`}}}});
 new Chart(document.getElementById('paymentChart'),{type:'doughnut',data:{labels:@json($stats['paymentLabels']),datasets:[{data:@json($stats['paymentMethods']->pluck('total')),backgroundColor:['#6B4E9B','#2E8B6A','#D98E04','#D14343','#E3EFEA','#6B6880'],borderWidth:0}]},options:{responsive:true,maintainAspectRatio:false,cutout:'68%',plugins:{legend:{position:'bottom'}}}});
 new Chart(document.getElementById('categoryChart'),{type:'bar',data:{labels:@json($stats['categorySales']->pluck('name')),datasets:[{data:@json($stats['categorySales']->pluck('total')),backgroundColor:'#6B4E9B',borderRadius:6}]},options:{indexAxis:'y',responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{callbacks:{label:c=>`${Number(c.parsed.x).toLocaleString()} TZS`}}},scales:{x:{grid:{color:grid},ticks:{callback:v=>Number(v).toLocaleString()}},y:{grid:{display:false}}}});
});
</script>
@endsection
