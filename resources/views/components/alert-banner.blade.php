@props(['tone'=>'orange','title'])
@php $tones=['orange'=>'border-orange-200 bg-orange-50 text-orange-950 dark:border-orange-900/50 dark:bg-orange-950/30 dark:text-orange-100','red'=>'border-red-200 bg-red-50 text-red-950 dark:border-red-900/50 dark:bg-red-950/30 dark:text-red-100','blue'=>'border-blue-200 bg-blue-50 text-blue-950 dark:border-blue-900/50 dark:bg-blue-950/30 dark:text-blue-100']; @endphp
<div role="alert" {{ $attributes->merge(['class'=>'mb-6 flex items-center justify-between gap-4 rounded-[12px] border px-4 py-3 '.$tones[$tone]]) }}>
    <div><p class="font-bold">{{ $title }}</p>{{ $slot }}</div>
</div>
