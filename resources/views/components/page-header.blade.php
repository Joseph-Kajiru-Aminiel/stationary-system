@props(['title','eyebrow'=>null])
<header {{ $attributes->merge(['class'=>'flex flex-wrap items-end justify-between gap-4']) }}>
    <div>
        @if($eyebrow)<p class="text-sm font-semibold text-blue-700 dark:text-blue-400">{{ $eyebrow }}</p>@endif
        <h1 class="mt-1 font-display text-2xl font-extrabold text-slate-950 dark:text-white sm:text-3xl">{{ $title }}</h1>
    </div>
    {{ $slot }}
</header>
