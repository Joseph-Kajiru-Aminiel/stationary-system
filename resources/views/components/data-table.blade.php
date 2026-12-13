@props(['compact'=>false])
<div {{ $attributes->merge(['class'=>'overflow-x-auto']) }}>
    <table class="w-full min-w-[640px] text-left text-sm">
        {{ $slot }}
    </table>
</div>
