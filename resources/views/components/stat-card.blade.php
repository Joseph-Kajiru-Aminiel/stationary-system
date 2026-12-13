@props(['label','value','icon','change'=>null,'tone'=>'blue','spark'=>[]])
@php
$tones=['blue'=>'bg-lavender text-primary dark:bg-primary/20 dark:text-lavender','green'=>'bg-mint text-success','orange'=>'bg-warning/10 text-warning','red'=>'bg-danger/10 text-danger'];
@endphp
<article {{ $attributes->merge(['class'=>'dashboard-card rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $label }}</p>
            <p class="mt-2 truncate font-display text-2xl font-extrabold text-slate-950 dark:text-white">{{ $value }}</p>
        </div>
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-[10px] {{ $tones[$tone] ?? $tones['blue'] }}" aria-hidden="true">{{ $icon }}</span>
    </div>
    @if(!is_null($change))
        <div class="mt-3 flex items-center gap-1 text-xs font-bold {{ $change >= 0 ? 'text-green-600' : 'text-red-600' }}">
            <span aria-hidden="true">{{ $change >= 0 ? '↗' : '↘' }}</span>
            <span>{{ abs($change) }}%</span>
            <span class="font-normal text-slate-400">dhidi ya kipindi kilichopita</span>
        </div>
    @endif
</article>
