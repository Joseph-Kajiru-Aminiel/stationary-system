@extends('store.layout')
@section('title','Huduma')
@section('content')
<section class="mx-auto max-w-7xl px-4 py-12"><h1 class="text-4xl font-black">Huduma zetu</h1><div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-4">@foreach([['Photocopy','Nakala za haraka rangi na nyeusi-nyeupe'],['Printing','PDF na Word, A4/A3, rangi au B/W'],['Lamination','Kuhifadhi hati na picha kwa muda mrefu'],['Binding','Kufunga nyaraka kwa usahihi']] as [$name,$text])<article class="rounded-2xl border bg-white p-6 shadow-sm"><div class="text-4xl">🖨️</div><h2 class="mt-4 text-xl font-bold">{{ $name }}</h2><p class="mt-2 text-slate-600">{{ $text }}</p></article>@endforeach</div></section>
@endsection
