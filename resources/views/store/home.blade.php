@extends('store.layout')
@section('title',$store['name'].' | Vifaa vya shule na ofisi Moshi')
@section('description','Agiza vifaa vya shule na ofisi, stationery na huduma za photocopy, printing, lamination na binding Moshi, Kilimanjaro.')
@push('structured-data')
<script type="application/ld+json">
{!! json_encode([
    '@context'=>'https://schema.org','@type'=>'Store','name'=>$store['name'],'url'=>route('home'),
    'telephone'=>$store['phone'],'address'=>['@type'=>'PostalAddress','streetAddress'=>$store['address'],'addressLocality'=>'Moshi','addressCountry'=>'TZ'],
    'openingHours'=>'Mo-Sa 08:00-18:00','priceRange'=>'TZS','currenciesAccepted'=>'TZS','paymentAccepted'=>'Cash, M-Pesa, Tigo Pesa, Airtel Money',
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) !!}
</script>
@endpush
@section('content')
<section class="relative isolate overflow-hidden bg-cream text-ink">
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_78%_34%,rgba(250,204,21,.16),transparent_25%),radial-gradient(circle_at_13%_80%,rgba(29,78,216,.45),transparent_30%)]"></div>
    <div class="mx-auto grid min-h-[520px] max-w-7xl items-center gap-8 px-4 py-10 sm:py-12 lg:min-h-[590px] lg:grid-cols-[1.05fr_.95fr] lg:py-14">
        <div class="max-w-2xl">
            <p class="inline-flex items-center gap-2 rounded-full border border-border bg-white px-3 py-1.5 text-xs font-bold tracking-wide text-primary"><span class="h-2 w-2 rounded-full bg-primary"></span>{{ $store['address'] }}</p>
            <h1 class="mt-5 font-display text-[2.4rem] font-semibold leading-[1.08] tracking-tight sm:text-5xl lg:text-[3.6rem]">Kila unachohitaji shuleni na ofisini, <span class="text-primary">sehemu moja.</span></h1>
            <p class="mt-4 max-w-xl text-base leading-7 text-muted sm:text-lg">Nunua stationery na vifaa vya ofisi. Chapisha, photocopy, laminate au bind nyaraka zako kwa urahisi.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('products') }}" class="btn-primary ripple-button min-h-12 px-6 py-3 shadow-lg">Agiza Sasa <span class="ml-2">→</span></a>
                <a href="{{ route('services') }}" class="ripple-button inline-flex min-h-12 items-center justify-center rounded-xl border border-white/20 px-5 py-3 font-bold text-white transition hover:bg-white/10 active:scale-[.97]">Huduma za Printing</a>
            </div>
            <div class="mt-7 flex flex-wrap gap-x-6 gap-y-2 border-t border-white/15 pt-5 text-xs font-semibold text-blue-100 sm:text-sm">
                <span>✓ Bei nafuu</span><span>✓ Bidhaa halisi</span><span>✓ Chukua dukani au delivery</span>
            </div>
        </div>
        <div class="relative mx-auto w-full max-w-lg">
            <div class="hero-float relative rounded-[2rem] border border-white/10 bg-white/10 p-4 shadow-2xl backdrop-blur-sm sm:p-6">
                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="min-h-32 rounded-2xl bg-white p-4 text-slate-950 sm:min-h-40 sm:p-5"><span class="text-4xl sm:text-5xl">📚</span><b class="mt-3 block">Daftari & vitabu</b><small class="text-slate-500">A4, A5 na zaidi</small></div>
                    <div class="min-h-32 rounded-2xl bg-yellow-400 p-4 text-slate-950 sm:min-h-40 sm:p-5"><span class="text-4xl sm:text-5xl">✏️</span><b class="mt-3 block">Kalamu & penseli</b><small>Shule na ofisi</small></div>
                    <div class="min-h-32 rounded-2xl bg-blue-700 p-4 text-white sm:min-h-40 sm:p-5"><span class="text-4xl sm:text-5xl">🖨️</span><b class="mt-3 block">Printing</b><small class="text-blue-100">A4, A3, rangi/B&W</small></div>
                    <div class="min-h-32 rounded-2xl bg-slate-100 p-4 text-slate-950 sm:min-h-40 sm:p-5"><span class="text-4xl sm:text-5xl">🎒</span><b class="mt-3 block">Mikoba & vifaa</b><small class="text-slate-500">Kwa shule na kazi</small></div>
                </div>
                <div class="absolute -right-3 -top-3 rounded-xl bg-white px-3 py-2 text-xs font-extrabold text-blue-800 shadow-lg sm:-right-5">Agiza kwa urahisi</div>
            </div>
        </div>
    </div>
</section>

<section aria-label="Faida za kununua kwetu" class="border-b border-slate-200 bg-white">
    <div class="mx-auto grid max-w-7xl grid-cols-2 divide-y divide-slate-100 px-4 py-2 sm:grid-cols-4 sm:divide-x sm:divide-y-0">
        @foreach([['⌂','Bei Nafuu'],['✓','Bidhaa Halisi'],['↗','Delivery ya Haraka'],['₮','M-Pesa · Tigo · Airtel']] as [$icon,$label])
            <div class="flex items-center gap-3 px-2 py-4 sm:justify-center"><span class="grid h-9 w-9 place-items-center rounded-xl bg-blue-50 font-bold text-blue-700">{{ $icon }}</span><span class="text-xs font-bold text-slate-700 sm:text-sm">{{ $label }}</span></div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-12 sm:py-16" x-reveal>
    <div class="flex items-end justify-between gap-4"><div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-blue-700">Pata unachohitaji</p><h2 class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">Nunua kwa kategoria</h2></div><a href="{{ route('products') }}" class="text-sm font-bold text-blue-700">Bidhaa zote →</a></div>
    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-8">
        @foreach($categories as $category)
        <a x-reveal data-delay="{{ $loop->index * 45 }}" href="{{ route('products',['category'=>$category->slug]) }}" class="category-card rounded-2xl border border-slate-200 bg-white p-4 transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-md">
            <span class="category-icon grid h-12 w-12 place-items-center rounded-xl bg-blue-50 text-2xl">{{ $category->icon ?: '📦' }}</span><b class="mt-3 block text-sm leading-5">{{ $category->name }}</b><small class="mt-1 block text-xs text-slate-500">{{ $category->products_count }} bidhaa</small>
        </a>
        @endforeach
    </div>
</section>

<section class="bg-white py-12 sm:py-16" x-reveal>
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-end justify-between gap-4"><div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-blue-700">Wateja wanapenda</p><h2 class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">Zinazouzwa zaidi</h2></div><a href="{{ route('products') }}" class="text-sm font-bold text-blue-700">Tazama zote →</a></div>
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4">@forelse($featured as $product)<div x-reveal data-delay="{{ $loop->index * 45 }}"><x-store-product-card :product="$product"/></div>@empty<x-empty-state title="Bidhaa zinaandaliwa" text="Tutarudi na bidhaa zinazouzwa zaidi hivi karibuni."/>@endforelse</div>
    </div>
</section>

@if($offers->isNotEmpty())
<section class="bg-lavender py-12 text-ink sm:py-14" x-reveal>
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-yellow-300">Bei maalum za sasa</p><h2 class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">Offers za Wiki</h2></div><p class="rounded-full bg-white/10 px-4 py-2 text-sm font-bold text-blue-50"><span class="offer-pulse mr-2 inline-block h-2 w-2 rounded-full bg-yellow-300"></span>Ofa inapatikana dukani</p></div>
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">@foreach($offers as $product)<div x-reveal data-delay="{{ $loop->index * 55 }}"><x-store-product-card :product="$product"/></div>@endforeach</div>
    </div>
</section>
@endif

<section class="mx-auto max-w-7xl px-4 py-12 sm:py-16" x-reveal>
    <div class="flex items-end justify-between gap-4"><div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-blue-700">Imeingia karibuni</p><h2 class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">Bidhaa mpya</h2></div><a href="{{ route('products') }}" class="text-sm font-bold text-blue-700">Tazama bidhaa →</a></div>
    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">@forelse($newest as $product)<div x-reveal data-delay="{{ $loop->index * 45 }}"><x-store-product-card :product="$product"/></div>@empty<x-empty-state/>@endforelse</div>
</section>

<section class="bg-white py-12 sm:py-16" x-reveal>
    <div class="mx-auto max-w-7xl px-4"><div class="max-w-xl"><p class="text-xs font-extrabold uppercase tracking-[.18em] text-blue-700">Huduma za dukani</p><h2 class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">Nyaraka zako, zimekamilika</h2><p class="mt-2 text-sm leading-6 text-slate-600">Chagua huduma unayohitaji, tuma faili au fika dukani upate msaada.</p></div>
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach([['▤','Photocopy','Nakala za haraka, rangi au nyeusi-nyeupe'],['▣','Printing','Chapa faili A4/A3 kwa ubora'],['◇','Lamination','Linda vyeti, picha na nyaraka'],['▥','Binding','Funga ripoti na kazi za shule']] as [$icon,$name,$desc])
            <article x-reveal data-delay="{{ $loop->index * 55 }}" class="rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5"><span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-700 text-lg font-bold text-white">{{ $icon }}</span><h3 class="mt-4 font-display font-bold">{{ $name }}</h3><p class="mt-2 text-xs leading-5 text-slate-600 sm:text-sm">{{ $desc }}</p></article>
            @endforeach
        </div>
        <a href="{{ route('services') }}" class="mt-5 inline-flex rounded-xl bg-blue-700 px-5 py-3 text-sm font-extrabold text-white transition hover:bg-blue-800">Pata bei papo hapo →</a>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-12 sm:py-16" x-reveal>
    <div class="max-w-xl"><p class="text-xs font-extrabold uppercase tracking-[.18em] text-blue-700">Rahisi kuanza</p><h2 class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">Jinsi ya kuagiza</h2></div>
    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        @foreach([['01','Chagua bidhaa','Tafuta bidhaa unazohitaji na ziweke kwenye kikapu.'],['02','Tuma oda na ulipe','Jaza mawasiliano, kisha chagua kuchukua au delivery.'],['03','Pokea oda yako','Tutakujulisha oda ikiwa tayari kuchukuliwa au kuletwa.']] as [$num,$title,$text])
        <article class="rounded-2xl border border-slate-200 bg-white p-5"><span class="font-display text-3xl font-extrabold text-blue-700">{{ $num }}</span><h3 class="mt-3 font-display font-bold">{{ $title }}</h3><p class="mt-2 text-sm leading-6 text-slate-600">{{ $text }}</p></article>
        @endforeach
    </div>
</section>

<section class="bg-blue-50 py-12 sm:py-16" x-reveal>
    <div class="mx-auto max-w-7xl px-4"><p class="text-xs font-extrabold uppercase tracking-[.18em] text-blue-700">Wateja wetu</p><h2 class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">Huduma inayokurudisha</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            @foreach([['Asha M.','Nilipata vifaa vyote vya shule sehemu moja. Oda iliandaliwa haraka.'],['Juma H.','Printing safi na huduma nzuri. Nitarudi tena.'],['Neema P.','Bei nzuri na walinisaidia kuchagua vifaa sahihi.']] as [$name,$quote])
            <blockquote class="rounded-2xl border border-blue-100 bg-white p-5"><div class="text-yellow-500" aria-label="Nyota tano">★★★★★</div><p class="mt-3 text-sm leading-6 text-slate-700">“{{ $quote }}”</p><footer class="mt-4 text-sm font-extrabold">{{ $name }}</footer></blockquote>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-4xl px-4 py-12 sm:py-16" x-data="{active:null}" x-reveal>
    <p class="text-xs font-extrabold uppercase tracking-[.18em] text-blue-700">Msaada</p><h2 class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">Maswali ya kawaida</h2>
    <div class="mt-6 divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-white px-5">
        @foreach([['Je, naweza kuagiza bila akaunti?','Ndiyo. Jaza jina na namba ya simu wakati wa checkout; akaunti haihitajiki.'],['Naweza kuchukua oda dukani?','Ndiyo, chagua “Kuchukua dukani” wakati wa kuagiza.'],['Mnakubali malipo gani?','Tunapokea Cash na huduma za M-Pesa, Tigo Pesa na Airtel Money.'],['Ninafuatiliaje oda yangu?','Tumia namba ya oda uliyopewa kwenye ukurasa wa Fuatilia Oda.']] as $i=>[$q,$a])
        <div class="py-4"><button class="faq-trigger flex w-full items-center justify-between gap-4 text-left font-bold" @click="active=active=== {{ $i }} ? null : {{ $i }}" :aria-expanded="active=== {{ $i }}"><span>{{ $q }}</span><span class="faq-icon text-xl text-blue-700">+</span></button><div class="faq-panel" :class="active=== {{ $i }} ? 'is-open' : ''"><div><p class="pt-3 text-sm leading-6 text-slate-600">{{ $a }}</p></div></div></div>
        @endforeach
    </div>
</section>

<section class="bg-white py-12 sm:py-16" x-reveal>
    <div class="mx-auto grid max-w-7xl gap-6 px-4 md:grid-cols-2">
        <div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-blue-700">Karibu dukani</p><h2 class="mt-2 font-display text-2xl font-extrabold">Tupo {{ $store['address'] }}</h2><p class="mt-3 text-sm text-slate-600">Saa za kazi: {{ $store['hours'] }}</p><a href="tel:{{ $store['phone'] }}" class="mt-4 inline-flex rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white">Piga simu {{ $store['phone'] }}</a></div>
        <div class="min-h-56 overflow-hidden rounded-2xl border border-slate-200 bg-slate-100"><iframe title="Ramani ya Moshi, Tanzania" src="https://www.google.com/maps?q=Moshi%2C%20Tanzania&output=embed" width="100%" height="240" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
    </div>
</section>
@endsection
