<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Meja Redaksi') | Tech Broadsheet Admin</title>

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

    <!-- Editorial CSS -->
    <link rel="stylesheet" href="{{ asset('css/editorial.css') }}">
</head>
<body class="bg-canvas text-ink antialiased min-h-screen flex flex-col">
    <!-- Top Admin Header Bar -->
    <header class="bg-surface border-b border-ink sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Title -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.dashboard') }}" class="font-serif font-black text-xl tracking-tight text-ink">
                        TECH BROADSHEET
                    </a>
                    <span class="text-hairline">|</span>
                    <span class="font-mono text-xs uppercase tracking-wider text-vermilion font-semibold">
                        Meja Redaksi
                    </span>
                </div>

                <!-- Navigation links & User Profile -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" target="_blank"
                       class="font-mono text-xs text-slate hover:text-ink flex items-center space-x-1.5 py-1 px-2.5 border border-hairline rounded hover:bg-canvas">
                        <span>Lihat Situs Publik</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </a>

                    <div class="flex items-center space-x-3 pl-3 border-l border-hairline">
                        <span class="font-mono text-xs text-ink font-semibold">
                            {{ auth()->user()->name }}
                            <span class="text-zinc font-normal uppercase text-[10px] block">({{ auth()->user()->role }})</span>
                        </span>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="font-mono text-xs text-vermilion hover:underline font-semibold">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Admin Body Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full flex-grow">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Admin Navigation Rail -->
            <nav class="lg:col-span-3 bg-surface border border-hairline p-4 space-y-6" aria-label="Menu Meja Redaksi">
                <div>
                    <span class="font-mono text-[11px] uppercase tracking-widest text-zinc block mb-2 font-semibold">
                        Manajemen Utama
                    </span>
                    <ul class="space-y-1 font-sans text-sm">
                        <li>
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center px-3 py-2 rounded text-ink font-medium hover:bg-canvas {{ request()->routeIs('admin.dashboard') ? 'bg-canvas text-vermilion border-l-2 border-vermilion font-bold' : '' }}">
                                Ringkasan Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.news.index') }}"
                               class="flex items-center justify-between px-3 py-2 rounded text-ink font-medium hover:bg-canvas {{ request()->routeIs('admin.news.*') ? 'bg-canvas text-vermilion border-l-2 border-vermilion font-bold' : '' }}">
                                <span>Manajemen Artikel</span>
                                <span class="font-mono text-xs text-zinc">{{ \App\Models\News::count() }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.categories.index') }}"
                               class="flex items-center justify-between px-3 py-2 rounded text-ink font-medium hover:bg-canvas {{ request()->routeIs('admin.categories.*') ? 'bg-canvas text-vermilion border-l-2 border-vermilion font-bold' : '' }}">
                                <span>Rubrik Kategori</span>
                                <span class="font-mono text-xs text-zinc">{{ \App\Models\Categories::count() }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.tags.index') }}"
                               class="flex items-center justify-between px-3 py-2 rounded text-ink font-medium hover:bg-canvas {{ request()->routeIs('admin.tags.*') ? 'bg-canvas text-vermilion border-l-2 border-vermilion font-bold' : '' }}">
                                <span>Tagar Topik</span>
                                <span class="font-mono text-xs text-zinc">{{ \App\Models\Tag::count() }}</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <span class="font-mono text-[11px] uppercase tracking-widest text-zinc block mb-2 font-semibold">
                        Monetisasi & Publikasi
                    </span>
                    <ul class="space-y-1 font-sans text-sm">
                        <li>
                            <a href="{{ route('admin.pages.index') }}"
                               class="flex items-center px-3 py-2 rounded text-ink font-medium hover:bg-canvas {{ request()->routeIs('admin.pages.*') ? 'bg-canvas text-vermilion border-l-2 border-vermilion font-bold' : '' }}">
                                Halaman Statis (AdSense)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.ad-slots.index') }}"
                               class="flex items-center px-3 py-2 rounded text-ink font-medium hover:bg-canvas {{ request()->routeIs('admin.ad-slots.*') ? 'bg-canvas text-vermilion border-l-2 border-vermilion font-bold' : '' }}">
                                Slot Iklan Banner
                            </a>
                        </li>
                    </ul>
                </div>

                @if(auth()->user()->isAdmin())
                    <div>
                        <span class="font-mono text-[11px] uppercase tracking-widest text-zinc block mb-2 font-semibold">
                            Pengaturan Sistem
                        </span>
                        <ul class="space-y-1 font-sans text-sm">
                            <li>
                                <a href="{{ route('admin.users.index') }}"
                                   class="flex items-center justify-between px-3 py-2 rounded text-ink font-medium hover:bg-canvas {{ request()->routeIs('admin.users.*') ? 'bg-canvas text-vermilion border-l-2 border-vermilion font-bold' : '' }}">
                                    <span>Hak Akses Pengguna</span>
                                    <span class="font-mono text-xs text-zinc">{{ \App\Models\User::count() }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif

                <div class="pt-4 border-t border-hairline">
                    <a href="{{ route('profile.edit') }}"
                       class="font-mono text-xs text-slate hover:text-ink block px-3 py-1.5">
                        &rarr; Edit Profil & Biodata
                    </a>
                </div>
            </nav>

            <!-- Main Admin Workspace View -->
            <main class="lg:col-span-9 bg-surface border border-hairline p-6 sm:p-8">
                <!-- Notifications -->
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-sans flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm font-sans flex items-center justify-between">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm font-sans">
                        <span class="font-bold block mb-1">Terdapat kesalahan pengisian data:</span>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
