@props(['href','#'=>null,'icon'=>'','tone'=>'blue'])
@php $tones=['blue'=>'bg-primary text-white','yellow'=>'bg-blush text-primary','slate'=>'bg-lavender text-primary dark:bg-slate-800 dark:text-slate-200','green'=>'bg-success text-white','orange'=>'bg-warning text-white']; @endphp
<a href="{{ $href }}" {{ $attributes->merge(['class'=>'quick-action flex min-h-24 flex-col justify-between rounded-[12px] p-4 transition hover:-translate-y-0.5 active:scale-[0.98] '.$tones[$tone]]) }}>
    <span class="text-xl" aria-hidden="true">{{ $icon }}</span><span class="mt-4 text-sm font-bold">{{ $slot }}</span>
</a>
