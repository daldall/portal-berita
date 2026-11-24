@extends('layouts.master')

@section('title', 'Berita Teknologi Terkini, Analisis AI & Rekayasa Perangkat Lunak')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-sans flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(!$leadArticle && $wireArticles->isEmpty())
        <!-- Empty State (R-27) -->
        <div class="py-16 text-center border border-hairline bg-surface p-8 max-w-xl mx-auto my-8">
            <span class="font-mono text-xs uppercase tracking-widest text-zinc block mb-2">Arsip Kosong</span>
            <h1 class="font-serif text-2xl font-bold text-ink mb-3">Belum Ada Naskah Berita Diterbitkan</h1>
            <p class="font-sans text-sm text-slate mb-6">
                Redaksi sedang menyusun laporan mendalam terbaru. Silakan periksa kembali beberapa saat lagi.
            </p>
            @auth
                @if(auth()->user()->isEditor())
                    <a href="{{ route('admin.news.create') }}" class="editorial-btn editorial-btn-primary">
                        Tulis Artikel Pertama
                    </a>
                @endif
            @endauth
        </div>
    @else
        <!-- ===================================================================
             Above the Fold: 12-Column Asymmetric Editorial Broadsheet Grid
             Left 7 cols: Lead Story | Right 5 cols: Latest Wire Feed
             =================================================================== -->
        <section class="border-b border-hairline pb-10 mb-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left (7 Cols): Lead Feature Story -->
                @if($leadArticle)
                    <article class="lg:col-span-7 flex flex-col justify-between">
                        <div class="editorial-img-container aspect-video w-full mb-4 border border-hairline">
                            <a href="{{ route('news.show', $leadArticle->slug) }}" class="block w-full h-full">
                                <img src="{{ asset('uploads/' . $leadArticle->thumbnail) }}"
                                     alt="{{ $leadArticle->title }}"
                                     fetchpriority="high"
                                     width="800"
                                     height="450"
                                     class="w-full h-full object-cover">
                            </a>
                        </div>

                        <div>
                            <div class="flex items-center space-x-3 mb-2">
                                <a href="{{ route('category.archive', $leadArticle->category->slug) }}" class="editorial-kicker">
                                    {{ $leadArticle->category->name }}
                                </a>
                                <span class="text-hairline">|</span>
                                <time datetime="{{ $leadArticle->published_at?->toIso8601String() }}" class="editorial-timestamp">
                                    {{ $leadArticle->published_at?->diffForHumans() ?? 'Baru saja' }}
                                </time>
                            </div>

                            <h1 class="font-serif text-3xl sm:text-4xl md:text-[2.65rem] font-bold text-ink leading-[1.15] tracking-tight mb-3 [overflow-wrap:anywhere]">
                                <a href="{{ route('news.show', $leadArticle->slug) }}" class="hover:text-vermilion transition-colors">
                                    {{ $leadArticle->title }}
                                </a>
                            </h1>

                            <p class="font-sans text-slate text-base sm:text-lg leading-relaxed mb-4">
                                {{ $leadArticle->meta_description }}
                            </p>

                            <div class="flex items-center space-x-3 text-xs font-mono text-zinc">
                                @if($leadArticle->author)
                                    <span class="text-ink font-semibold">Oleh {{ $leadArticle->author->name }}</span>
                                    <span>&bull;</span>
                                @endif
                                <span>{{ $leadArticle->estimated_reading_time }} menit baca</span>
                            </div>
                        </div>
                    </article>
                @endif

                <!-- Right (5 Cols): Latest Wire Vertical Feed -->
                <aside class="lg:col-span-5 lg:pl-6 lg:border-l lg:border-hairline" aria-label="Umpan Berita Terbaru">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b-2 border-ink">
                        <h2 class="font-mono text-xs uppercase tracking-widest font-bold text-ink">
                            Kawat Berita Terbaru
                        </h2>
                        <span class="editorial-kicker">Terverifikasi</span>
                    </div>

                    <div class="space-y-6">
                        @forelse($wireArticles as $item)
                            <article class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 sm:gap-4 pb-5 border-b border-hairline last:border-b-0 last:pb-0">
                                <div class="flex-grow">
                                    <div class="flex items-center space-x-2 mb-1.5">
                                        <a href="{{ route('category.archive', $item->category->slug) }}" class="editorial-kicker text-[11px]">
                                            {{ $item->category->name }}
                                        </a>
                                        <span class="text-zinc text-[10px]">&bull;</span>
                                        <time datetime="{{ $item->published_at?->toIso8601String() }}" class="editorial-timestamp text-[11px]">
                                            {{ $item->published_at?->diffForHumans() }}
                                        </time>
                                    </div>

                                    <h3 class="font-serif text-lg font-bold text-ink leading-snug [overflow-wrap:anywhere]">
                                        <a href="{{ route('news.show', $item->slug) }}" class="hover:text-vermilion transition-colors">
                                            {{ $item->title }}
                                        </a>
                                    </h3>
                                </div>

                                <div class="editorial-img-container w-full h-40 sm:w-24 sm:h-20 flex-shrink-0 border border-hairline">
                                    <a href="{{ route('news.show', $item->slug) }}" tabindex="-1" aria-hidden="true">
                                        <img src="{{ asset('uploads/' . $item->thumbnail) }}"
                                             alt=""
                                             loading="lazy"
                                             width="120"
                                             height="90"
                                             class="w-full h-full object-cover">
                                    </a>
                                </div>
                            </article>
                        @empty
                            <p class="font-sans text-sm text-zinc">Belum ada tambahan kawat berita.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        </section>

        <!-- ===================================================================
             Multi-Column Category Sections Separated by 1px Hairline Rules
             =================================================================== -->
        @if(!empty($categorySections))
            <section class="mb-14">
                <div class="border-b-2 border-ink pb-2 mb-8 flex items-center justify-between">
                    <h2 class="font-serif text-2xl font-bold text-ink tracking-tight">
                        Liputan Tematik Khusus
                    </h2>
                    <span class="font-mono text-xs uppercase tracking-wider text-zinc">Arsip Pilihan</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($categorySections as $section)
                        <div class="border border-hairline bg-surface p-5 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between pb-3 mb-4 border-b border-hairline">
                                    <h3 class="font-mono text-xs uppercase tracking-wider font-bold text-vermilion">
                                        {{ $section['category']->name }}
                                    </h3>
                                    <a href="{{ route('category.archive', $section['category']->slug) }}" class="font-mono text-[11px] text-zinc hover:text-ink uppercase tracking-wider">
                                        Lihat Semua &rarr;
                                    </a>
                                </div>

                                <div class="space-y-5">
                                    @foreach($section['articles'] as $art)
                                        <article class="pb-4 border-b border-hairline last:border-b-0 last:pb-0">
                                            <div class="mb-1">
                                                <time datetime="{{ $art->published_at?->toIso8601String() }}" class="editorial-timestamp text-[11px]">
                                                    {{ $art->published_at?->format('d M Y') }}
                                                </time>
                                            </div>
                                            <h4 class="font-serif text-base font-semibold text-ink leading-snug [overflow-wrap:anywhere]">
                                                <a href="{{ route('news.show', $art->slug) }}" class="hover:text-vermilion transition-colors">
                                                    {{ $art->title }}
                                                </a>
                                            </h4>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- ===================================================================
             Popular Stories Rail with Strict Numbered Typographic Rank
             =================================================================== -->
        @if($popularArticles->isNotEmpty())
            <section class="border-t border-hairline pt-10 mb-10">
                <div class="flex items-center justify-between pb-3 mb-6 border-b border-ink">
                    <h2 class="font-serif text-2xl font-bold text-ink">Artikel Paling Banyak Dibaca</h2>
                    <span class="font-mono text-xs uppercase tracking-wider text-zinc">Berdasarkan Pembaca Unik</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                    @foreach($popularArticles as $index => $pop)
                        <article class="flex flex-col justify-between">
                            <div>
                                <span class="font-mono text-3xl font-black text-hairline block mb-2 leading-none">
                                    0{{ $index + 1 }}
                                </span>
                                <a href="{{ route('category.archive', $pop->category->slug) }}" class="editorial-kicker text-[11px] mb-1">
                                    {{ $pop->category->name }}
                                </a>
                                <h3 class="font-serif text-base font-bold text-ink leading-snug mt-1 [overflow-wrap:anywhere]">
                                    <a href="{{ route('news.show', $pop->slug) }}" class="hover:text-vermilion transition-colors">
                                        {{ $pop->title }}
                                    </a>
                                </h3>
                            </div>
                            <div class="mt-3 pt-2 border-t border-hairline flex items-center justify-between text-[11px] font-mono text-zinc">
                                <span>{{ number_format($pop->views) }} kali dibaca</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    @endif
</div>
@endsection
