@extends('layouts.storefront')

@section('title', 'JK Stationary | Duka la Vifaa vya Shule na Ofisi')
@section('description', 'Pata daftari za spiral, kalamu za gel, planners, mikoba na vifaa vyote vya shule na ofisi kutoka JK Stationary.')

@section('content')
    @php
        $waBase = 'https://wa.me/' . $whatsappNumber;
        $placeholderImage = asset('images/product-placeholder.svg');
    @endphp

    {{-- 3. Hero Section (Cream background, 460-520px on desktop, 2 columns) --}}
    <section id="nyumbani" class="bg-cream">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 px-6 py-10 lg:h-[500px] lg:grid-cols-12 lg:gap-10 lg:py-0">
            {{-- Left Column: Copy, CTAs & Slider Dots --}}
            <div class="flex flex-col justify-center lg:col-span-6 lg:pr-4">
                <p id="hero-badge" class="text-xs font-bold uppercase tracking-[0.22em] text-primary">
                    {{ $heroSlides[0]['badge'] }}
                </p>

                <h1 class="mt-3 font-display text-4xl font-bold leading-[1.08] tracking-tight text-ink sm:text-5xl lg:text-[54px]">
                    <span id="hero-title-1" class="block">{{ $heroSlides[0]['title_line_1'] }}</span>
                    <span id="hero-title-2" class="block text-primary">{{ $heroSlides[0]['title_line_2'] }}</span>
                </h1>

                <p id="hero-desc" class="mt-4 max-w-xl text-[15px] leading-relaxed text-muted sm:text-base">
                    {{ $heroSlides[0]['description'] }}
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3.5">
                    <a href="{{ route('products') }}"
                       class="inline-flex min-h-[46px] items-center justify-center rounded-lg bg-primary px-7 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-primary-hover sm:text-[13px]">
                        NUNUA SASA
                    </a>
                    <a href="#kategoria"
                       class="inline-flex min-h-[46px] items-center justify-center rounded-lg border border-primary bg-transparent px-7 py-3 text-xs font-bold uppercase tracking-wider text-primary transition hover:bg-primary hover:text-white sm:text-[13px]">
                        TAZAMA KATEGORIA
                    </a>
                </div>

                {{-- 3 Slider Dots --}}
                <div class="mt-8 flex items-center gap-2.5" role="tablist" aria-label="Slaidi za mwanzo">
                    @foreach($heroSlides as $index => $slide)
                        <button type="button"
                                data-hero-dot="{{ $index }}"
                                aria-label="Slaidi ya {{ $index + 1 }}"
                                aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                class="hero-dot h-2.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-7 bg-primary' : 'w-2.5 bg-line hover:bg-primary/40' }}">
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Right Column: Full-bleed Stationery Image --}}
            <div class="relative h-[300px] w-full overflow-hidden rounded-2xl bg-soft sm:h-[380px] lg:col-span-6 lg:h-[500px] lg:rounded-none">
                @foreach($heroSlides as $index => $slide)
                    <img src="{{ asset($slide['image']) }}"
                         alt="{{ $slide['image_alt'] }}"
                         loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                         data-hero-img="{{ $index }}"
                         onerror="this.onerror=null;this.src='{{ $placeholderImage }}';"
                         class="hero-slide-img absolute inset-0 h-full w-full object-cover transition-opacity duration-500 {{ $index === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}">
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Feature Strip (5 items with vertical dividers) --}}
    <section aria-label="Faida za huduma zetu" class="border-y border-line bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-2 divide-y divide-line px-6 sm:grid-cols-3 lg:grid-cols-5 lg:divide-x lg:divide-y-0">
            @foreach($features as $feature)
                <div class="flex items-center gap-3.5 px-3 py-5 lg:justify-center lg:px-4">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-sky text-primary">
                        @switch($feature['icon'])
                            @case('truck')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10 17h4V5H2v12h3"/>
                                    <path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5v8h1"/>
                                    <circle cx="7.5" cy="17.5" r="2.5"/>
                                    <circle cx="17.5" cy="17.5" r="2.5"/>
                                </svg>
                                @break
                            @case('wallet')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="6" width="20" height="14" rx="2"/>
                                    <path d="M2 10h20"/>
                                    <path d="M16 14h2"/>
                                </svg>
                                @break
                            @case('badge')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 14.4 7.2 16.9l.9-5.4L4.2 7.7l5.4-.8L12 2z"/>
                                </svg>
                                @break
                            @case('tag')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/>
                                    <circle cx="7" cy="7" r="1.5"/>
                                </svg>
                                @break
                            @default
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                </svg>
                        @endswitch
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-bold leading-tight text-ink">{{ $feature['title'] }}</p>
                        <p class="mt-0.5 text-xs leading-snug text-muted">{{ $feature['subtitle'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 5. NUNUA KWA KATEGORIA (7 circular cards, 112px soft circles) --}}
    <section id="kategoria" class="mx-auto max-w-7xl px-6 py-12 md:py-16">
        <div class="text-center">
            <h2 class="font-display text-2xl font-bold uppercase tracking-wider text-ink sm:text-3xl">
                NUNUA KWA KATEGORIA
            </h2>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-4 lg:grid-cols-7 lg:gap-6">
            @foreach($categories as $category)
                @php
                    $categoryWaLink = $waBase . '?text=' . rawurlencode('Habari JK Stationary, nahitaji kuagiza bidhaa za kategoria ya ' . $category['name'] . '.');
                @endphp
                <div class="group flex flex-col items-center text-center">
                    <a href="{{ $categoryWaLink }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="flex h-28 w-28 items-center justify-center overflow-hidden rounded-full bg-soft ring-1 ring-line/60 transition duration-200 group-hover:-translate-y-1 group-hover:ring-primary">
                        <img src="{{ asset($category['image']) }}"
                             alt="{{ $category['name'] }}"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='{{ $placeholderImage }}';"
                             class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                    </a>
                    <h3 class="mt-3.5 text-xs font-bold uppercase tracking-wide text-ink sm:text-[13px]">
                        {{ $category['name'] }}
                    </h3>
                    <a href="{{ $categoryWaLink }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="mt-1 text-xs font-semibold text-primary underline-offset-4 transition hover:text-primary-hover hover:underline">
                        Agiza
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 6. ZINAZOUZWA ZAIDI (Carousel: 6 desktop, 4 tablet, 2 mobile) --}}
    <section id="zinazouzwa-zaidi" class="mx-auto max-w-7xl px-6 pb-12 md:pb-16">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-display text-2xl font-bold uppercase tracking-wide text-ink sm:text-3xl">
                ZINAZOUZWA ZAIDI
            </h2>
            <a href="{{ $waBase . '?text=' . rawurlencode('Habari JK Stationary, naomba orodha kamili ya bidhaa zote na bei zake.') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="text-xs font-bold uppercase tracking-wider text-primary transition hover:text-primary-hover sm:text-sm">
                ULIZA ORODHA KAMILI &rarr;
            </a>
        </div>

        <div class="relative mt-7">
            {{-- Left Carousel Arrow --}}
            <button id="carousel-prev"
                    type="button"
                    aria-label="Bidhaa zilizotangulia"
                    class="absolute -left-3 top-1/2 z-10 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-line bg-white text-ink shadow-md transition hover:border-primary hover:bg-primary hover:text-white disabled:cursor-not-allowed disabled:opacity-40">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6"/>
                </svg>
            </button>

            {{-- Carousel Viewport --}}
            <div id="bestsellers-track" class="scrollbar-hide flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth py-1">
                @foreach($bestsellers as $product)
                    @php
                        $productWaText = 'Habari JK Stationary, nahitaji kuagiza: ' . $product['name'] . ' (Tsh ' . number_format($product['sell_price'], 0) . ').';
                        $productWaLink = $waBase . '?text=' . rawurlencode($productWaText);
                    @endphp
                    <article class="flex w-[calc((100%-16px)/2)] shrink-0 snap-start flex-col rounded-xl border border-line bg-white p-3 transition hover:border-primary/40 hover:shadow-md md:w-[calc((100%-48px)/4)] lg:w-[calc((100%-80px)/6)]">
                        <div class="relative aspect-square w-full overflow-hidden rounded-lg bg-[#F8FAFC]">
                            <img src="{{ asset($product['image']) }}"
                                 alt="{{ $product['name'] }}"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='{{ $placeholderImage }}';"
                                 class="h-full w-full object-cover transition duration-300 hover:scale-105">
                            @if(!empty($product['discount_percent']) && $product['discount_percent'] > 0)
                                <span class="absolute left-2 top-2 rounded-full bg-accent px-2.5 py-0.5 text-xs font-bold text-ink shadow-sm">
                                    -{{ $product['discount_percent'] }}%
                                </span>
                            @endif
                        </div>

                        <div class="mt-3 flex flex-1 flex-col">
                            <h3 class="line-clamp-1 text-sm font-semibold text-ink" title="{{ $product['name'] }}">
                                {{ $product['name'] }}
                            </h3>
                            <p class="mt-1 line-clamp-2 min-h-[2rem] text-xs leading-4 text-muted">
                                {{ $product['description'] }}
                            </p>

                            <div class="mt-2.5 flex flex-wrap items-baseline gap-2">
                                <span class="text-sm font-bold text-ink">
                                    Tsh {{ number_format($product['sell_price'], 0) }}
                                </span>
                                @if(!empty($product['old_price']))
                                    <span class="text-xs text-muted line-through">
                                        Tsh {{ number_format($product['old_price'], 0) }}
                                    </span>
                                @endif
                            </div>

                            <a href="{{ $productWaLink }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mt-3 inline-flex w-full items-center justify-center rounded-lg bg-primary px-3 py-2 text-center text-xs font-semibold text-white transition hover:bg-primary-hover">
                                Agiza WhatsApp
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Right Carousel Arrow --}}
            <button id="carousel-next"
                    type="button"
                    aria-label="Bidhaa zinazofuata"
                    class="absolute -right-3 top-1/2 z-10 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-line bg-white text-ink shadow-md transition hover:border-primary hover:bg-primary hover:text-white disabled:cursor-not-allowed disabled:opacity-40">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 18 6-6-6-6"/>
                </svg>
            </button>
        </div>
    </section>

    {{-- 7. Two Side-by-Side Promo Banners (220px height, rounded) --}}
    <section id="ofa" class="mx-auto max-w-7xl px-6 pb-12 md:pb-16">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            {{-- Left Banner: Sky (#E8F0FE) --}}
            <div class="grid min-h-[220px] grid-cols-12 items-center overflow-hidden rounded-2xl bg-sky">
                <div class="col-span-7 p-6 sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-primary">
                        OFA YA MUDA MFUPI
                    </p>
                    <h2 class="mt-2 font-display text-2xl font-bold leading-tight text-ink sm:text-3xl">
                        Punguzo hadi 25%
                    </h2>
                    <p class="mt-1.5 text-sm text-muted">
                        Kwenye stationary zilizochaguliwa
                    </p>
                    <a href="#zinazouzwa-zaidi"
                       class="mt-4 inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-primary-hover">
                        TAZAMA OFA
                    </a>
                </div>
                <div class="col-span-5 h-full min-h-[220px]">
                    <img src="{{ asset('images/banner-offers.svg') }}"
                         alt="Ofa ya stationary zilizochaguliwa JK Stationary"
                         loading="lazy"
                         onerror="this.onerror=null;this.src='{{ $placeholderImage }}';"
                         class="h-full w-full object-cover">
                </div>
            </div>

            {{-- Right Banner: Mint (#E3F4EC) --}}
            <div class="grid min-h-[220px] grid-cols-12 items-center overflow-hidden rounded-2xl bg-mint">
                <div class="col-span-7 p-6 sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-primary">
                        BIDHAA MPYA
                    </p>
                    <h2 class="mt-2 font-display text-2xl font-bold leading-tight text-ink sm:text-3xl">
                        Vitu Vipya, Mawazo Mapya
                    </h2>
                    <p class="mt-1.5 text-sm text-muted">
                        Mkusanyiko mpya wa planners na kalamu
                    </p>
                    <a href="{{ route('products') }}"
                       class="mt-4 inline-flex items-center justify-center rounded-lg bg-primary px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-primary-hover">
                        GUNDUA
                    </a>
                </div>
                <div class="col-span-5 h-full min-h-[220px]">
                    <img src="{{ asset('images/banner-new.jpg') }}"
                         alt="Bidhaa mpya za stationary JK Stationary"
                         loading="lazy"
                         onerror="this.onerror=null;this.src='{{ $placeholderImage }}';"
                         class="h-full w-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- 8. Newsletter Strip (Light sky background) --}}
    <section aria-label="Jiunge na taarifa za ofa" class="bg-sky">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-6 py-10 md:flex-row md:items-center md:py-12">
            <div class="flex items-center gap-4">
                <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white text-primary shadow-sm">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                    </svg>
                </span>
                <div>
                    <h2 class="font-display text-xl font-bold text-ink sm:text-2xl">
                        Endelea kupata habari
                    </h2>
                    <p class="mt-1 text-sm text-muted">
                        Pokea taarifa za ofa mpya na punguzo moja kwa moja.
                    </p>
                </div>
            </div>

            <form id="newsletter-whatsapp-form" class="flex w-full flex-col gap-3 sm:flex-row md:w-auto md:min-w-[430px]">
                <label for="newsletter-email" class="sr-only">Barua pepe yako</label>
                <input id="newsletter-email"
                       type="email"
                       required
                       placeholder="Weka barua pepe yako..."
                       class="h-12 flex-1 rounded-lg border border-line bg-white px-4 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                <button type="submit"
                        class="inline-flex h-12 shrink-0 items-center justify-center rounded-lg bg-primary px-7 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-primary-hover sm:text-[13px]">
                    JIUNGE
                </button>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Hero 3-slide auto-rotation every 6 seconds
        var slidesData = @json($heroSlides);
        var currentSlide = 0;
        var badgeEl = document.getElementById('hero-badge');
        var title1El = document.getElementById('hero-title-1');
        var title2El = document.getElementById('hero-title-2');
        var descEl = document.getElementById('hero-desc');
        var dotBtns = document.querySelectorAll('.hero-dot');
        var slideImgs = document.querySelectorAll('.hero-slide-img');
        var heroTimer = null;

        function setHeroSlide(index) {
            if (!slidesData.length) return;
            currentSlide = (index + slidesData.length) % slidesData.length;
            var slide = slidesData[currentSlide];

            if (badgeEl) badgeEl.textContent = slide.badge;
            if (title1El) title1El.textContent = slide.title_line_1;
            if (title2El) title2El.textContent = slide.title_line_2;
            if (descEl) descEl.textContent = slide.description;

            dotBtns.forEach(function (dot, i) {
                var active = i === currentSlide;
                dot.setAttribute('aria-selected', active ? 'true' : 'false');
                dot.classList.toggle('w-7', active);
                dot.classList.toggle('bg-primary', active);
                dot.classList.toggle('w-2.5', !active);
                dot.classList.toggle('bg-line', !active);
            });

            slideImgs.forEach(function (img, i) {
                var active = i === currentSlide;
                img.classList.toggle('opacity-100', active);
                img.classList.toggle('opacity-0', !active);
                img.classList.toggle('pointer-events-none', !active);
            });
        }

        function startHeroRotation() {
            if (heroTimer) clearInterval(heroTimer);
            heroTimer = setInterval(function () {
                setHeroSlide(currentSlide + 1);
            }, 6000);
        }

        dotBtns.forEach(function (dot) {
            dot.addEventListener('click', function () {
                var idx = parseInt(dot.getAttribute('data-hero-dot'), 10);
                setHeroSlide(idx);
                startHeroRotation();
            });
        });

        startHeroRotation();

        // 2. Bestsellers carousel arrows
        var track = document.getElementById('bestsellers-track');
        var prevBtn = document.getElementById('carousel-prev');
        var nextBtn = document.getElementById('carousel-next');

        function updateCarouselArrows() {
            if (!track || !prevBtn || !nextBtn) return;
            var maxScroll = track.scrollWidth - track.clientWidth;
            prevBtn.disabled = track.scrollLeft <= 4;
            nextBtn.disabled = track.scrollLeft >= maxScroll - 4;
        }

        if (track && prevBtn && nextBtn) {
            prevBtn.addEventListener('click', function () {
                var step = Math.max(track.clientWidth * 0.75, 220);
                track.scrollBy({ left: -step, behavior: 'smooth' });
            });

            nextBtn.addEventListener('click', function () {
                var step = Math.max(track.clientWidth * 0.75, 220);
                track.scrollBy({ left: step, behavior: 'smooth' });
            });

            track.addEventListener('scroll', updateCarouselArrows, { passive: true });
            window.addEventListener('resize', updateCarouselArrows);
            updateCarouselArrows();
        }

        // 3. Newsletter form -> opens WhatsApp with entered email
        var newsletterForm = document.getElementById('newsletter-whatsapp-form');
        var emailInput = document.getElementById('newsletter-email');
        if (newsletterForm && emailInput) {
            newsletterForm.addEventListener('submit', function (event) {
                event.preventDefault();
                var email = emailInput.value.trim();
                if (!email) {
                    emailInput.focus();
                    return;
                }
                var text = 'Habari JK Stationary, ningependa kujiunga kupokea taarifa za ofa na bidhaa mpya. Barua pepe yangu ni: ' + email;
                var url = 'https://wa.me/{{ $whatsappNumber }}?text=' + encodeURIComponent(text);
                window.open(url, '_blank', 'noopener,noreferrer');
            });
        }
    });
</script>
@endpush
