@extends('store.layout')
@section('title','Checkout')
@section('content')
<section class="mx-auto max-w-3xl px-4 py-12"><h1 class="text-3xl font-black">Kamilisha oda</h1><form method="POST" class="mt-6 grid gap-5 rounded-2xl border bg-white p-6">@csrf<input name="customer_name" required placeholder="Jina kamili" class="rounded-xl border-slate-300"><input name="phone" required placeholder="Namba ya simu" class="rounded-xl border-slate-300"><textarea name="address" required placeholder="Mahali / anwani" class="rounded-xl border-slate-300"></textarea><select name="delivery_type" class="rounded-xl border-slate-300"><option value="pickup">Chukua dukani</option><option value="delivery">Niletee - Tsh 5,000</option></select>@if($errors->any())<p class="text-red-600">{{ $errors->first() }}</p>@endif<button class="rounded-xl bg-yellow-400 py-4 font-black text-blue-950">Tuma oda</button></form></section>
@endsection
