@props(['title'=>'Hakuna data','text'=>'Bado hakuna taarifa za kuonyesha.'])
<div {{ $attributes->merge(['class'=>'grid min-h-40 place-items-center rounded-xl border border-dashed border-slate-200 px-6 text-center dark:border-slate-800']) }}>
    <div><div class="mx-auto grid h-11 w-11 place-items-center rounded-xl bg-slate-100 text-xl text-slate-400 dark:bg-slate-800">○</div><p class="mt-3 font-bold text-slate-700 dark:text-slate-200">{{ $title }}</p><p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $text }}</p></div>
</div>
