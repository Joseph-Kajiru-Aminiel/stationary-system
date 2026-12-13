@extends('store.layout')
@section('title','Wasiliana')
@section('content')
@php
    $phone=\App\Models\Setting::value('store_phone','+255 754 000 000');
    $email=\App\Models\Setting::value('store_email','');
    $address=\App\Models\Setting::value('store_address','Moshi, Kilimanjaro, Tanzania');
    $hours=\App\Models\Setting::value('store_hours','Jumatatu–Jumamosi, 2:00 asubuhi – 12:00 jioni');
    $digits=preg_replace('/\D/','',$phone);
    $waNumber=str_starts_with($digits,'0')?'255'.substr($digits,1):$digits;
@endphp
<section class="mx-auto max-w-5xl px-4 py-12">
    <h1 class="font-display text-4xl font-black">Wasiliana nasi</h1>
    <div class="mt-8 grid gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <b>Simu / WhatsApp</b><p class="mt-2"><a href="tel:{{ $phone }}" class="text-blue-700">{{ $phone }}</a></p>
            @if($email)<b class="mt-5 block">Barua pepe</b><p class="mt-2"><a href="mailto:{{ $email }}" class="text-blue-700">{{ $email }}</a></p>@endif
            <b class="mt-5 block">Anwani</b><p class="mt-2">{{ $address }}</p>
            <b class="mt-5 block">Saa za kazi</b><p class="mt-2">{{ $hours }}</p>
            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex rounded-xl bg-green-600 px-4 py-3 font-bold text-white">Tuandikie WhatsApp</a>
        </div>
        <div class="min-h-64 overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
            <iframe title="Ramani: {{ $address }}" src="https://www.google.com/maps?q={{ urlencode($address) }}&output=embed" width="100%" height="320" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>
@endsection
