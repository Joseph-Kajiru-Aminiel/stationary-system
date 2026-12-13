@extends('store.layout')
@section('title','Kikapu')
@section('content')
<section class="mx-auto max-w-5xl px-4 py-12"><h1 class="text-3xl font-black">Kikapu chako</h1>@php($cart=session('cart',[]))<div class="mt-6 rounded-2xl border bg-white p-5">@if($cart)@foreach($cart as $item)<div class="flex items-center justify-between border-b py-4"><div><b>{{ $item['name'] }}</b><p class="text-sm text-slate-500">{{ $item['quantity'] }} × Tsh {{ number_format($item['price']) }}</p></div><b>Tsh {{ number_format($item['quantity']*$item['price']) }}</b></div>@endforeach<div class="mt-5 flex justify-end"><a href="{{ route('checkout') }}" class="rounded-xl bg-blue-700 px-6 py-3 font-bold text-white">Endelea na Checkout</a></div>@else<p class="text-slate-500">Kikapu kiko tupu.</p>@endif</div></section>
@endsection
