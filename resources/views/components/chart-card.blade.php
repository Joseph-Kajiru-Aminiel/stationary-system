@props(['title','subtitle'=>null])
<section {{ $attributes->merge(['class'=>'rounded-lg border border-border bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900']) }}>
    <div class="flex items-start justify-between gap-3">
        <div><h2 class="font-display text-base font-bold text-slate-950 dark:text-white">{{ $title }}</h2>@if($subtitle)<p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>@endif</div>
    </div>
    <div class="mt-5">{{ $slot }}</div>
</section>
