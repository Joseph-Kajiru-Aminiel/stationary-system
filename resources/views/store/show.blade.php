@extends('store.layout')
@section('title',$product->name.' | JK Developer Stationary')
@push('structured-data')
<script type="application/ld+json">{!! json_encode([
    '@context'=>'https://schema.org','@type'=>'Product','name'=>$product->name,
    'description'=>$product->description,'sku'=>$product->sku,
    'image'=>$product->images->first()?asset('storage/'.$product->images->first()->path):null,
    'offers'=>['@type'=>'Offer','priceCurrency'=>'TZS','price'=>$product->offer_price ?? $product->sell_price,
        'availability'=>$product->stock>0?'https://schema.org/InStock':'https://schema.org/OutOfStock',
        'url'=>route('product.show',$product)],
],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) !!}</script>
@endpush
@section('content')
<section class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-2"><div class="grid min-h-96 place-items-center overflow-hidden rounded-3xl bg-gradient-to-br from-slate-100 to-blue-100">@if($product->images->first())<img src="{{ asset('storage/'.$product->images->first()->path) }}" alt="{{ $product->name }}" width="720" height="720" fetchpriority="high" decoding="async" class="h-full max-h-[34rem] w-full object-contain">@else<span class="text-8xl" aria-hidden="true">📦</span>@endif</div><div><p class="font-bold text-blue-700">{{ $product->category->name }}</p><h1 class="mt-2 text-4xl font-black">{{ $product->name }}</h1>@if($product->offer_price && $product->offer_price<$product->sell_price)<p class="mt-4 text-sm text-slate-500 line-through">{{ number_format($product->sell_price) }} TZS</p><p class="text-3xl font-black text-blue-800">{{ number_format($product->offer_price) }} TZS</p>@else<p class="mt-4 text-3xl font-black text-blue-800">{{ number_format($product->sell_price) }} TZS</p>@endif<p class="mt-5 leading-7 text-slate-600">{{ $product->description }}</p><p class="mt-4 text-sm {{ $product->stock>0?'text-green-700':'text-red-700' }}">{{ $product->stock>0?'Ipo stoo':'Imeisha stoo' }}</p><form method="POST" action="{{ route('cart.add',$product) }}" class="mt-7">@csrf<button @disabled($product->stock<1) class="rounded-xl bg-yellow-400 px-8 py-4 font-black text-blue-950 disabled:cursor-not-allowed disabled:opacity-50">Weka Kikapuni</button></form></div></section>
@endsection
