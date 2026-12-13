@extends('store.layout')
@section('title','Fuatilia Oda')
@section('content')
<section class="mx-auto max-w-3xl px-4 py-12"><h1 class="text-3xl font-black">Fuatilia oda</h1><form class="mt-6 flex gap-3"><input name="order" value="{{ request('order') }}" placeholder="Mfano: JK-20261203120000" class="w-full rounded-xl border-slate-300"><button class="rounded-xl bg-blue-700 px-5 font-bold text-white">Tafuta</button></form>@if(request('order'))@if($order)<div class="mt-6 rounded-2xl border bg-white p-6"><p>Namba: <b>{{ $order->order_number }}</b></p><p class="mt-2">Hali: <b class="text-blue-700">{{ ucfirst($order->status) }}</b></p><p class="mt-2">Jumla: <b>Tsh {{ number_format($order->total) }}</b></p></div>@else<div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">Oda haijapatikana.</div>@endif@endif</section>
@endsection
