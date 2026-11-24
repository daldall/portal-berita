<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') | @endif{{ config('app.name', 'Portal Berita Teknologi') }}</title>
    <meta name="description" content="@yield('meta_description', 'Portal jurnalisme teknologi independen, mengulas perkembangan kecerdasan buatan, rekayasa perangkat lunak, dan arsitektur komputasi modern.')">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph & Social Cards -->
    <meta property="og:site_name" content="Portal Berita Teknologi">
    <meta property="og:locale" content="id_ID">
    @yield('og_tags')

    <!-- Preconnect Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Tailwind CSS CDN with Custom Editorial Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        canvas: '#FAF9F6',
                        surface: '#FFFFFF',
                        ink: '#121212',
                        slate: '#4B5563',
                        zinc: '#71717A',
                        hairline: '#E4E4E7',
                        vermilion: '#C83E2B',
                        'ad-surface': '#F4F4F5',
                    },
                    fontFamily: {
                        serif: ['Newsreader', 'Georgia', 'serif'],
                        sans: ['Plus Jakarta Sans', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['JetBrains Mono', 'ui-monospace', 'monospace'],
                    }
                }
            }
        }
    </script>

    <!-- Custom Editorial Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/editorial.css') }}">

    @yield('structured_data')
</head>
<body class="bg-canvas text-ink antialiased flex flex-col min-h-screen">
    <!-- Skip to main content (R-32 Accessibility) -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:bg-ink focus:text-white focus:outline-none">
        Langsung ke konten utama
    </a>

    <!-- Top Utility Bar -->
    <header class="border-b border-hairline bg-canvas">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-9 text-[10px] sm:text-xs font-mono text-zinc gap-3">
                <div class="flex items-center space-x-2 sm:space-x-3 min-w-0">
                    <span class="uppercase tracking-wider truncate">
                        {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                    </span>
                    <span class="hidden sm:inline text-hairline">|</span>
                    <span class="hidden sm:inline uppercase tracking-wider text-vermilion font-medium">Edisi Digital</span>
                </div>

                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ route('about') }}" class="hover:text-ink transition-colors">Tentang</a>
                    <a href="{{ route('contact') }}" class="hover:text-ink transition-colors">Kontak</a>
                    <a href="{{ route('editorial.policy') }}" class="hover:text-ink transition-colors hidden md:inline">Pedoman Redaksi</a>

                    @auth
                        <span class="text-hairline">|</span>
                        <a href="{{ route('contributor.news.create') }}" class="text-vermilion font-bold hover:underline">
                            + Tulis Artikel
                        </a>
                        <a href="{{ route('contributor.news.index') }}" class="hover:text-ink transition-colors">
                            Artikel Saya
                        </a>
                        @if(auth()->user()->isEditor())
                            <a href="{{ route('admin.dashboard') }}" class="text-ink font-semibold hover:underline">
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('profile.edit') }}" class="text-ink font-medium hover:underline">
                                Profil ({{ auth()->user()->name }})
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-zinc hover:text-ink font-mono text-xs">
                                Keluar
                            </button>
                        </form>
                    @else
                        <span class="text-hairline">|</span>
                        <a href="{{ route('login') }}" class="text-ink font-medium hover:text-vermilion transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-vermilion font-medium hover:underline">
                            Daftar Kontributor
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Leaderboard Ad Slot (Zero CLS) -->
    @if(isset($headerAd) && $headerAd && $headerAd->is_active)
        <aside class="w-full bg-canvas py-3 border-b border-hairline" aria-label="Iklan Header">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="ad-slot-frame min-h-[90px] max-w-[728px] mx-auto">
                    <div class="ad-slot-label">Iklan Bersponsor</div>
                    <div class="p-2 w-full text-center">
                        @if(!empty($headerAd->code))
                            {!! $headerAd->code !!}
                        @else
                            <div class="h-[75px] flex items-center justify-center font-mono text-xs text-zinc">
                                Slot Iklan Leaderboard (728x90)
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </aside>
    @endif

    <!-- Main Masthead -->
    <div class="bg-surface border-b border-ink">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <!-- Brand Title -->
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <a href="{{ route('home') }}" class="block text-[1.75rem] sm:text-4xl md:text-5xl font-serif font-black tracking-tight text-ink hover:text-ink leading-none">
                            TECH BROADSHEET
                        </a>
                        <p class="font-mono text-[10px] sm:text-xs uppercase tracking-[0.14em] sm:tracking-widest text-zinc mt-1">
                            Jurnalisme Teknologi, Komputasi & Kecerdasan Buatan
                        </p>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" type="button" aria-expanded="false" aria-controls="mobile-nav" aria-label="Buka navigasi situs"
                            class="md:hidden p-2 text-ink border border-hairline rounded hover:bg-canvas">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

                <!-- Minimalist Search Form & Quick Write Action -->
                <div class="flex items-center space-x-3 w-full md:w-auto">
                    <form action="{{ route('news.search') }}" method="GET" class="w-full md:w-72 relative">
                        <label for="site-search" class="sr-only">Cari artikel atau arsip berita</label>
                        <input id="site-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari arsip berita..."
                               class="w-full pl-3 pr-9 py-2 bg-canvas border border-hairline text-sm font-sans text-ink placeholder-zinc rounded-none focus:outline-none focus:border-ink">
                        <button type="submit" aria-label="Kirim pencarian"
                                class="absolute right-0 top-0 bottom-0 px-2.5 text-zinc hover:text-ink">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>

                    @auth
                        <a href="{{ route('contributor.news.create') }}" class="editorial-btn editorial-btn-primary text-xs whitespace-nowrap hidden sm:inline-flex">
                            + Tulis Artikel
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="editorial-btn editorial-btn-secondary text-xs whitespace-nowrap hidden sm:inline-flex">
                            Kirim Tulisan
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Horizontal Editorial Category Navigation -->
        <nav id="desktop-category-nav" class="desktop-category-nav border-t border-hairline block" aria-label="Navigasi Kategori Utama">
            <div class="nav-shell max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
                <ul class="flex items-center space-x-4 sm:space-x-6 overflow-x-auto py-2 sm:py-2.5 font-mono text-[11px] sm:text-xs tracking-wider uppercase font-semibold text-ink whitespace-nowrap scrollbar-none px-2 sm:px-0">
                    <li class="flex-shrink-0">
                        <a href="{{ route('home') }}" class="hover:text-vermilion py-1 transition-colors {{ request()->routeIs('home') ? 'text-vermilion border-b-2 border-vermilion' : '' }}">
                            Semua Berita
                        </a>
                    </li>
                    @php
                        $navCategories = \App\Models\Categories::all();
                    @endphp
                    @foreach($navCategories as $cat)
                        <li class="flex-shrink-0">
                            <a href="{{ route('category.archive', $cat->slug) }}" class="hover:text-vermilion py-1 transition-colors {{ request()->is('category/' . $cat->slug) || request()->is('categories/' . $cat->slug) ? 'text-vermilion border-b-2 border-vermilion' : '' }}">
                                {{ $cat->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-nav-backdrop" class="fixed inset-0 bg-ink/50 z-40 hidden md:hidden" aria-hidden="true"></div>
    <div id="mobile-nav" class="fixed top-0 right-0 bottom-0 w-full max-w-[22rem] bg-surface z-50 p-5 sm:p-6 transform translate-x-full transition-transform duration-200 ease-in-out md:hidden flex flex-col justify-between overflow-y-auto"
         role="dialog" aria-modal="true" aria-label="Menu navigasi mobile">
        <div>
            <div class="flex items-center justify-between pb-4 border-b border-hairline">
                <span class="font-serif font-bold text-xl text-ink">Menu Navigasi</span>
                <button id="close-mobile-nav" type="button" aria-label="Tutup menu navigasi" class="p-2 text-zinc hover:text-ink">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="mt-4 pb-4 border-b border-hairline">
                @auth
                    <a href="{{ route('contributor.news.create') }}" class="editorial-btn editorial-btn-primary w-full text-xs text-center block mb-2">
                        + Tulis Artikel Baru
                    </a>
                    <a href="{{ route('contributor.news.index') }}" class="editorial-btn editorial-btn-secondary w-full text-xs text-center block">
                        Daftar Artikel Saya
                    </a>
                @endauth
            </div>

            <div class="mt-4">
                <span class="font-mono text-xs uppercase text-zinc tracking-widest block mb-2">Kategori Berita</span>
                <ul class="space-y-2.5 font-serif text-base text-ink max-h-72 overflow-y-auto pr-1">
                    <li><a href="{{ route('home') }}" class="block hover:text-vermilion">Beranda</a></li>
                    @foreach($navCategories as $cat)
                        <li><a href="{{ route('category.archive', $cat->slug) }}" class="block hover:text-vermilion">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-6 pt-4 border-t border-hairline">
                <span class="font-mono text-xs uppercase text-zinc tracking-widest block mb-2">Informasi Publik</span>
                <ul class="space-y-2 font-sans text-sm text-slate">
                    <li><a href="{{ route('about') }}" class="hover:text-ink">Tentang Kami</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-ink">Kontak Redaksi</a></li>
                    <li><a href="{{ route('editorial.policy') }}" class="hover:text-ink">Pedoman Editorial</a></li>
                    <li><a href="{{ route('privacy.policy') }}" class="hover:text-ink">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-6 border-t border-hairline">
            @auth
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono text-zinc">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-mono text-vermilion hover:underline">Keluar</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="block text-center w-full py-2 bg-ink text-white font-mono text-xs uppercase tracking-wider mb-2">
                    Masuk ke Akun
                </a>
                <a href="{{ route('register') }}" class="block text-center w-full py-2 bg-canvas border border-hairline text-ink font-mono text-xs uppercase tracking-wider">
                    Daftar Akun Baru
                </a>
            @endauth
        </div>
    </div>

    <!-- Main Content Area -->
    <main id="main-content" class="flex-grow">
        @yield('content')
    </main>

    <!-- Dark Contrast Band Footer (DESIGN.md section 2) -->
    <footer class="bg-ink text-canvas mt-16 border-t border-hairline">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-zinc/30">
                <!-- Column 1: Publication Bio -->
                <div class="md:col-span-2">
                    <span class="font-serif font-black text-2xl tracking-tight text-white block mb-2">TECH BROADSHEET</span>
                    <p class="font-sans text-sm text-zinc leading-relaxed max-w-md">
                        Publikasi jurnalisme teknologi berstandar tinggi. Meliput kecerdasan buatan, rekayasa sistem, perangkat keras, dan open source dengan integritas editorial mandiri.
                    </p>
                    <p class="font-mono text-xs text-zinc mt-4">
                        Diterbitkan di Jakarta, Indonesia. Hak cipta dilindungi undang-undang.
                    </p>
                </div>

                <!-- Column 2: Kategori Utama -->
                <div>
                    <h3 class="font-mono text-xs uppercase tracking-wider text-white mb-4">Liputan</h3>
                    <ul class="space-y-2 text-sm text-zinc font-sans">
                        @foreach($navCategories->take(5) as $cat)
                            <li>
                                <a href="{{ route('category.archive', $cat->slug) }}" class="hover:text-white transition-colors">
                                    {{ $cat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Column 3: Halaman Statis Wajib AdSense -->
                <div>
                    <h3 class="font-mono text-xs uppercase tracking-wider text-white mb-4">Redaksi & Legal</h3>
                    <ul class="space-y-2 text-sm text-zinc font-sans">
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Kontak Redaksi</a></li>
                        <li><a href="{{ route('editorial.policy') }}" class="hover:text-white transition-colors">Pedoman Editorial</a></li>
                        <li><a href="{{ route('privacy.policy') }}" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('sitemap') }}" class="hover:text-white transition-colors">Peta Situs (Sitemap)</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs font-mono text-zinc gap-3">
                <div>
                    &copy; {{ date('Y') }} Tech Broadsheet. Semua hak cipta dilindungi.
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('privacy.policy') }}" class="hover:text-white">Privasi</a>
                    <span>&bull;</span>
                    <a href="{{ route('editorial.policy') }}" class="hover:text-white">Integritas Berita</a>
                    <span>&bull;</span>
                    <a href="{{ route('sitemap') }}" class="hover:text-white">XML</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Drawer Script -->
    <script>
        (function() {
            const btn = document.getElementById('mobile-menu-btn');
            const drawer = document.getElementById('mobile-nav');
            const backdrop = document.getElementById('mobile-nav-backdrop');
            const closeBtn = document.getElementById('close-mobile-nav');

            function openNav() {
                drawer.classList.remove('translate-x-full');
                backdrop.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
                document.body.classList.add('overflow-hidden');
            }

            function closeNav() {
                drawer.classList.add('translate-x-full');
                backdrop.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('overflow-hidden');
            }

            if (btn && drawer && backdrop && closeBtn) {
                btn.addEventListener('click', openNav);
                closeBtn.addEventListener('click', closeNav);
                backdrop.addEventListener('click', closeNav);

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && !drawer.classList.contains('translate-x-full')) {
                        closeNav();
                    }
                });
            }

            const desktopNav = document.getElementById('desktop-category-nav');
            if (desktopNav) {
                const stickyStart = 180;
                const navPlaceholder = document.createElement('div');
                navPlaceholder.setAttribute('aria-hidden', 'true');
                navPlaceholder.style.height = '0px';
                desktopNav.insertAdjacentElement('afterend', navPlaceholder);

                let pinned = false;

                function syncStickyState() {
                    const shouldPin = window.scrollY > stickyStart;
                    if (shouldPin !== pinned) {
                        pinned = shouldPin;
                        desktopNav.classList.toggle('is-pinned', shouldPin);
                    }

                    if (pinned) {
                        navPlaceholder.style.height = desktopNav.offsetHeight + 'px';
                    } else {
                        navPlaceholder.style.height = '0px';
                    }
                }

                window.addEventListener('scroll', syncStickyState, { passive: true });
                window.addEventListener('resize', syncStickyState);
                syncStickyState();
            }
        })();
    </script>
</body>
</html>
