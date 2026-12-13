<!DOCTYPE html>
<html lang="sw" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'JK Stationary | Stationery Store Tanzania')</title>
    <meta name="description" content="@yield('description', 'JK Stationary — Daftari bora, kalamu, planners, mikoba na vifaa vyote vya shule na ofisi kwa bei nafuu Tanzania.')">
    <meta name="theme-color" content="#1E40AF">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#1E40AF',
                            hover: '#1E3A8A',
                        },
                        accent: '#F59E0B',
                        sky: '#E8F0FE',
                        soft: '#FFF4E0',
                        mint: '#E3F4EC',
                        cream: '#FAF8F3',
                        ink: '#111827',
                        muted: '#4B5563',
                        line: '#E5E7EB',
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <style>
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @stack('head')
</head>
<body class="bg-white font-sans text-ink antialiased selection:bg-primary selection:text-white">
    @php
        $waNumber = $whatsappNumber ?? '255679103431';
        $waHeaderLink = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Habari JK Stationary, nahitaji msaada wa bidhaa za stationary.');
    @endphp

    {{-- 1. Top Announcement Bar (40px, primary) --}}
    <div class="h-10 bg-primary text-white">
        <div class="mx-auto flex h-full max-w-7xl items-center justify-center px-6 text-[13px] font-medium">
            <div class="hidden items-center gap-5 md:flex">
                <span>Usafirishaji ndani ya mji</span>
                <span aria-hidden="true" class="text-white/50">|</span>
                <span>Punguzo kwa wateja wapya</span>
                <span aria-hidden="true" class="text-white/50">|</span>
                <span>Tunapokea M-Pesa, Tigo Pesa na Airtel Money</span>
            </div>
            <p id="mobile-topbar-text" class="truncate text-center md:hidden">Usafirishaji ndani ya mji • M-Pesa, Tigo &amp; Airtel</p>
        </div>
    </div>

    {{-- 2. Sticky Header (80px, white) --}}
    <header class="sticky top-0 z-40 h-20 border-b border-line bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex h-full max-w-7xl items-center justify-between gap-4 px-6">
            {{-- Left: Store Logo & Tagline --}}
            <a href="{{ route('home') }}" class="flex shrink-0 flex-col leading-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2" aria-label="JK Stationary Nyumbani">
                <span class="font-display text-lg font-bold uppercase tracking-[0.14em] text-ink sm:text-2xl">JK STATIONARY</span>
                <span class="mt-1 text-[12px] font-medium uppercase tracking-[0.24em] text-muted">STATIONERY STORE</span>
            </a>

            {{-- Center: Main Navigation (Desktop) --}}
            <nav aria-label="Menyu kuu" class="hidden items-center gap-7 text-[13px] font-semibold uppercase tracking-wider text-ink lg:flex">
                <a href="{{ route('home') }}#nyumbani" class="transition-colors hover:text-primary">NYUMBANI</a>
                <a href="{{ route('home') }}#kategoria" class="transition-colors hover:text-primary">KATEGORIA</a>
                <a href="{{ route('home') }}#zinazouzwa-zaidi" class="transition-colors hover:text-primary">ZINAZOUZWA ZAIDI</a>
                <a href="{{ route('home') }}#ofa" class="transition-colors hover:text-primary">OFA</a>
                <a href="{{ route('home') }}#mawasiliano" class="transition-colors hover:text-primary">MAWASILIANO</a>
            </nav>

            {{-- Right: Account, WhatsApp & Mobile Hamburger --}}
            <div class="flex shrink-0 items-center gap-2.5 sm:gap-3">
                <a href="{{ route('login') }}"
                   aria-label="Ingia kwenye akaunti"
                   title="Ingia kwenye akaunti"
                   class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-line text-ink transition hover:border-primary hover:bg-sky hover:text-primary">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21a8 8 0 0 0-16 0"/>
                        <circle cx="12" cy="8" r="4"/>
                    </svg>
                </a>

                <a href="{{ $waHeaderLink }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Wasiliana nasi WhatsApp"
                   class="inline-flex h-10 items-center justify-center gap-2 rounded-full bg-primary px-3.5 text-[13px] font-semibold text-white transition hover:bg-primary-hover sm:px-4">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.1.55 4.16 1.6 5.97L0 24l6.25-1.64a11.9 11.9 0 0 0 5.81 1.49h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.2-1.25-6.2-3.51-8.41Zm-8.46 18.35h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.22-3.71.97.99-3.62-.23-.37a9.9 9.9 0 0 1-1.52-5.26c0-5.48 4.46-9.94 9.95-9.94 2.66 0 5.15 1.03 7.03 2.91a9.87 9.87 0 0 1 2.91 7.03c0 5.48-4.46 9.94-9.95 9.94Zm5.45-7.44c-.3-.15-1.76-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.14-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
                    </svg>
                    <span class="hidden sm:inline">WhatsApp</span>
                </a>

                <button id="mobile-menu-toggle"
                        type="button"
                        aria-expanded="false"
                        aria-controls="mobile-menu-drawer"
                        aria-label="Fungua menyu"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-line text-ink transition hover:border-primary hover:text-primary lg:hidden">
                    <svg id="mobile-menu-icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="mobile-menu-icon-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-menu-drawer" class="hidden border-b border-line bg-white px-6 py-4 shadow-lg lg:hidden">
            <nav aria-label="Menyu ya simu" class="flex flex-col gap-1 text-sm font-semibold uppercase tracking-wide text-ink">
                <a href="{{ route('home') }}#nyumbani" class="mobile-nav-link rounded-lg px-3 py-2.5 transition hover:bg-sky hover:text-primary">NYUMBANI</a>
                <a href="{{ route('home') }}#kategoria" class="mobile-nav-link rounded-lg px-3 py-2.5 transition hover:bg-sky hover:text-primary">KATEGORIA</a>
                <a href="{{ route('home') }}#zinazouzwa-zaidi" class="mobile-nav-link rounded-lg px-3 py-2.5 transition hover:bg-sky hover:text-primary">ZINAZOUZWA ZAIDI</a>
                <a href="{{ route('home') }}#ofa" class="mobile-nav-link rounded-lg px-3 py-2.5 transition hover:bg-sky hover:text-primary">OFA</a>
                <a href="{{ route('home') }}#mawasiliano" class="mobile-nav-link rounded-lg px-3 py-2.5 transition hover:bg-sky hover:text-primary">MAWASILIANO</a>
                <div class="mt-2 flex items-center gap-3 border-t border-line pt-3">
                    <a href="{{ route('login') }}" class="flex-1 rounded-lg border border-line px-4 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-ink hover:border-primary hover:text-primary">Akaunti / Ingia</a>
                    <a href="{{ $waHeaderLink }}" target="_blank" rel="noopener noreferrer" class="flex-1 rounded-lg bg-primary px-4 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white hover:bg-primary-hover">WhatsApp</a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- 9. Footer --}}
    <footer id="mawasiliano" class="border-t border-line bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-6 py-12 sm:grid-cols-2 lg:grid-cols-4 lg:py-14">
            {{-- Column 1: Brand & Socials --}}
            <div>
                <a href="{{ route('home') }}" class="inline-block leading-none">
                    <span class="font-display text-xl font-bold uppercase tracking-[0.14em] text-ink">JK STATIONARY</span>
                    <span class="mt-1 block text-[12px] font-medium uppercase tracking-[0.24em] text-muted">STATIONERY STORE</span>
                </a>
                <p class="mt-4 text-sm leading-relaxed text-muted">
                    Duka lako la kuaminika kwa daftari, kalamu, planners na vifaa vyote vya shule na ofisi kwa bei nafuu Tanzania.
                </p>
                <div class="mt-5 flex items-center gap-3">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-ink transition hover:border-primary hover:bg-primary hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-ink transition hover:border-primary hover:bg-primary hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                        </svg>
                    </a>
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-ink transition hover:border-primary hover:bg-primary hover:text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.1.55 4.16 1.6 5.97L0 24l6.25-1.64a11.9 11.9 0 0 0 5.81 1.49h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.2-1.25-6.2-3.51-8.41Zm-8.46 18.35h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.22-3.71.97.99-3.62-.23-.37a9.9 9.9 0 0 1-1.52-5.26c0-5.48 4.46-9.94 9.95-9.94 2.66 0 5.15 1.03 7.03 2.91a9.87 9.87 0 0 1 2.91 7.03c0 5.48-4.46 9.94-9.95 9.94Zm5.45-7.44c-.3-.15-1.76-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.14-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Column 2: Bidhaa --}}
            <div>
                <h2 class="font-display text-base font-bold text-ink">Bidhaa</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-muted">
                    <li><a href="#kategoria" class="transition hover:text-primary">Daftari na Planners</a></li>
                    <li><a href="#kategoria" class="transition hover:text-primary">Kalamu na Penseli</a></li>
                    <li><a href="#kategoria" class="transition hover:text-primary">Vifaa vya Ofisi</a></li>
                    <li><a href="#kategoria" class="transition hover:text-primary">Mikoba na Sanaa</a></li>
                    <li><a href="{{ route('products') }}" class="font-medium text-primary transition hover:text-primary-hover">Bidhaa Zote →</a></li>
                </ul>
            </div>

            {{-- Column 3: Huduma kwa wateja --}}
            <div>
                <h2 class="font-display text-base font-bold text-ink">Huduma kwa wateja</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-muted">
                    <li>
                        <a href="tel:+255679103431" class="inline-flex items-center gap-2 transition hover:text-primary">
                            <span class="font-semibold text-ink">Simu:</span> +255679103431
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 transition hover:text-primary">
                            <span class="font-semibold text-ink">WhatsApp:</span> 255679103431
                        </a>
                    </li>
                    <li>
                        <a href="mailto:josephkajiru44@gmail.com" class="inline-flex items-center gap-2 break-all transition hover:text-primary">
                            <span class="font-semibold text-ink">Barua pepe:</span> josephkajiru44@gmail.com
                        </a>
                    </li>
                    <li>Jumatatu – Jumamosi, 08:00 – 18:00</li>
                </ul>
            </div>

            {{-- Column 4: Kwa nini sisi --}}
            <div>
                <h2 class="font-display text-base font-bold text-ink">Kwa nini sisi</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-muted">
                    <li class="flex items-start gap-2"><span class="font-bold text-primary">✓</span><span>Bidhaa halisi na za kudumu</span></li>
                    <li class="flex items-start gap-2"><span class="font-bold text-primary">✓</span><span>Bei rafiki na punguzo la wateja wapya</span></li>
                    <li class="flex items-start gap-2"><span class="font-bold text-primary">✓</span><span>Usafirishaji wa haraka ndani ya mji</span></li>
                    <li class="flex items-start gap-2"><span class="font-bold text-primary">✓</span><span>Malipo rahisi ya simu na taslimu</span></li>
                </ul>
            </div>
        </div>

        {{-- Bottom Bar (primary) --}}
        <div class="bg-primary text-white">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-6 py-4 text-center text-xs sm:flex-row sm:text-[13px]">
                <p>&copy; 2026 JK Stationary. Haki zote zimehifadhiwa.</p>
                <p class="font-medium text-white/95">M-Pesa &bull; Tigo Pesa &bull; Airtel Money &bull; Halopesa</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Mobile navigation drawer
            var toggleBtn = document.getElementById('mobile-menu-toggle');
            var drawer = document.getElementById('mobile-menu-drawer');
            var iconOpen = document.getElementById('mobile-menu-icon-open');
            var iconClose = document.getElementById('mobile-menu-icon-close');

            if (toggleBtn && drawer) {
                toggleBtn.addEventListener('click', function () {
                    var isHidden = drawer.classList.toggle('hidden');
                    toggleBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                    if (iconOpen && iconClose) {
                        iconOpen.classList.toggle('hidden', !isHidden);
                        iconClose.classList.toggle('hidden', isHidden);
                    }
                });

                drawer.querySelectorAll('.mobile-nav-link').forEach(function (link) {
                    link.addEventListener('click', function () {
                        drawer.classList.add('hidden');
                        toggleBtn.setAttribute('aria-expanded', 'false');
                        if (iconOpen && iconClose) {
                            iconOpen.classList.remove('hidden');
                            iconClose.classList.add('hidden');
                        }
                    });
                });
            }

            // Mobile top bar rotating messages
            var topbarText = document.getElementById('mobile-topbar-text');
            if (topbarText) {
                var messages = [
                    'Usafirishaji ndani ya mji',
                    'Punguzo kwa wateja wapya',
                    'Tunapokea M-Pesa, Tigo Pesa na Airtel Money'
                ];
                var msgIndex = 0;
                topbarText.textContent = messages[0];
                setInterval(function () {
                    msgIndex = (msgIndex + 1) % messages.length;
                    topbarText.textContent = messages[msgIndex];
                }, 4000);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
