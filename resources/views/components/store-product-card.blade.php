@props(['product'])
<article class="product-card group overflow-hidden rounded-lg border border-border bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
    <a href="{{ route('product.show',$product) }}" class="block">
        <div class="product-image relative aspect-square overflow-hidden bg-lavender">
            @if($product->images->first())
                <img src="{{ asset('storage/'.$product->images->first()->path) }}" alt="{{ $product->name }}" width="360" height="360" loading="lazy" decoding="async" onerror="this.style.display='none';this.nextElementSibling?.classList.remove('hidden')" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                <div class="hidden h-full place-items-center bg-lavender" aria-label="Picha ya bidhaa haipatikani">
                    <svg class="h-20 w-20 text-primary" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2"><rect x="10" y="12" width="44" height="40" rx="5" fill="#FAF7F2"/><path d="M17 44l9-10 8 7 7-8 6 9"/><circle cx="23" cy="23" r="4"/></svg>
                </div>
            @else
                <div class="grid h-full place-items-center bg-lavender" aria-hidden="true">
                    <svg class="h-20 w-20 text-primary" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 11h30v42H17z" fill="white"/><path d="M23 20h18M23 27h18M23 34h12M23 43h18" stroke-linecap="round"/><path d="M12 15h5v38h-5z" fill="#EDE7F6"/></svg>
                </div>
            @endif
            @if($product->offer_price && $product->offer_price < $product->sell_price)
                <span class="absolute left-3 top-3 rounded-full bg-yellow-400 px-2.5 py-1 text-[11px] font-extrabold text-slate-950">Offer</span>
            @elseif($product->created_at?->gt(now()->subDays(30)))
                <span class="absolute left-3 top-3 rounded-full bg-primary px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wide text-white">Mpya</span>
            @endif
        </div>
    </a>
    <div class="p-4">
        @if($product->category)<p class="text-xs font-bold uppercase tracking-wide text-primary">{{ $product->category->name }}</p>@endif
        <a href="{{ route('product.show',$product) }}" class="mt-1 block min-h-11 font-bold leading-5 text-ink hover:text-primary">{{ $product->name }}</a>
        <div class="mt-3 flex items-end justify-between gap-2">
            <div>
                @if($product->offer_price && $product->offer_price < $product->sell_price)
                    <span class="block text-xs text-slate-400 line-through">{{ number_format($product->sell_price) }} TZS</span>
                    <strong class="text-lg font-extrabold text-primary-dark">{{ number_format($product->offer_price) }} TZS</strong>
                @else
                    <strong class="text-lg font-extrabold text-primary-dark">{{ number_format($product->sell_price) }} TZS</strong>
                @endif
            </div>
            <form method="POST" action="{{ route('cart.add',$product) }}">@csrf
                <button type="submit" class="ripple-button rounded-xl bg-yellow-400 px-3 py-2 text-sm font-extrabold text-slate-950 transition hover:bg-yellow-300 focus-visible:ring-2 focus-visible:ring-blue-700" aria-label="Ongeza {{ $product->name }} kikapuni">+</button>
            </form>
        </div>
        @if($product->stock > 0 && $product->stock <= $product->low_stock_alert)<p class="mt-2 text-xs font-semibold text-orange-700">Zimebaki {{ $product->stock }}</p>@endif
    </div>
</article>
