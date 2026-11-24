@extends('layouts.master')

@section('title', $news->title)
@section('meta_description', $news->meta_description)

@section('og_tags')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $news->title }}">
    <meta property="og:description" content="{{ $news->meta_description }}">
    <meta property="og:url" content="{{ route('news.show', $news->slug) }}">
    <meta property="og:image" content="{{ asset('uploads/' . $news->thumbnail) }}">
    <meta property="article:published_time" content="{{ $news->published_at?->toIso8601String() }}">
    <meta property="article:section" content="{{ $news->category->name }}">
    @if($news->author)
        <meta property="article:author" content="{{ $news->author->name }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $news->title }}">
    <meta name="twitter:description" content="{{ $news->meta_description }}">
    <meta name="twitter:image" content="{{ asset('uploads/' . $news->thumbnail) }}">
@endsection

@section('structured_data')
    <!-- Schema.org NewsArticle (Google E-E-A-T & SEO) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "NewsArticle",
        "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "{{ route('news.show', $news->slug) }}"
        },
        "headline": {{ json_encode($news->title) }},
        "description": {{ json_encode($news->meta_description) }},
        "image": [
            "{{ asset('uploads/' . $news->thumbnail) }}"
        ],
        "datePublished": "{{ $news->published_at?->toIso8601String() }}",
        "dateModified": "{{ $news->updated_at->toIso8601String() }}",
        "author": {
            "@type": "Person",
            "name": "{{ $news->author?->name ?? 'Redaksi' }}",
            "jobTitle": "Jurnalis Teknologi"
        },
        "publisher": {
            "@type": "Organization",
            "name": "Tech Broadsheet",
            "logo": {
                "@type": "ImageObject",
                "url": "{{ asset('uploads/default.png') }}"
            }
        }
    }
    </script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-sans flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Breadcrumb Navigation -->
    <nav aria-label="Breadcrumb" class="mb-6 font-mono text-xs uppercase tracking-wider text-zinc">
        <ol class="flex items-center flex-wrap gap-x-2 gap-y-1">
            <li><a href="{{ route('home') }}" class="hover:text-ink">Beranda</a></li>
            <li><span>/</span></li>
            <li>
                <a href="{{ route('category.archive', $news->category->slug) }}" class="hover:text-ink">
                    {{ $news->category->name }}
                </a>
            </li>
            <li><span>/</span></li>
            <li class="text-ink font-semibold [overflow-wrap:anywhere]" aria-current="page">
                {{ $news->title }}
            </li>
        </ol>
    </nav>

    <!-- Main Article Header Container -->
    <div class="max-w-3xl mx-auto mb-8 text-center sm:text-left">
        <div class="flex items-center justify-center sm:justify-start space-x-3 mb-3">
            <a href="{{ route('category.archive', $news->category->slug) }}" class="editorial-kicker text-sm">
                {{ $news->category->name }}
            </a>
            <span class="text-hairline">|</span>
            <time datetime="{{ $news->published_at?->toIso8601String() }}" class="editorial-timestamp">
                {{ $news->published_at?->locale('id')->isoFormat('D MMMM Y, HH:mm') ?? 'Draft' }} WIB
            </time>
        </div>

        <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-ink leading-[1.12] tracking-tight mb-4 [overflow-wrap:anywhere]">
            {{ $news->title }}
        </h1>

        @if(!empty($news->meta_description))
            <p class="font-sans text-lg sm:text-xl text-slate leading-relaxed mb-6 font-normal">
                {{ $news->meta_description }}
            </p>
        @endif

        <!-- Top Byline & Author Credentials (E-E-A-T) -->
        <div class="pt-4 border-t border-hairline flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('uploads/profile/' . ($news->author?->profile?->photo_profile ?? 'default.png')) }}"
                     alt="{{ $news->author?->name ?? 'Redaksi' }}"
                     width="44"
                     height="44"
                     class="w-11 h-11 rounded-none border border-hairline object-cover bg-zinc-200">
                <div>
                    <span class="font-sans text-sm font-bold text-ink block">
                        {{ $news->author?->name ?? 'Staf Redaksi' }}
                    </span>
                    <span class="font-mono text-xs text-zinc block">
                        {{ $news->author?->profile?->profession ?? 'Jurnalis Teknologi & Investigasi Komputasi' }}
                    </span>
                </div>
            </div>

            <div class="flex items-center space-x-4 font-mono text-xs text-zinc">
                <span>{{ $news->estimated_reading_time }} menit baca</span>
                <span>&bull;</span>
                <span>{{ number_format($news->views) }} kali dibaca</span>
            </div>
        </div>
    </div>

    <!-- Article Featured Image Frame (Zero CLS) -->
    <div class="max-w-4xl mx-auto mb-10">
        <div class="editorial-img-container aspect-video w-full border border-hairline bg-slate-100">
            <img src="{{ asset('uploads/' . $news->thumbnail) }}"
                 alt="{{ $news->title }}"
                 fetchpriority="high"
                 width="1200"
                 height="675"
                 class="w-full h-full object-cover">
        </div>
        <p class="font-mono text-[11px] text-zinc mt-2 text-right">
            Dokumentasi Redaksi Tech Broadsheet
        </p>
    </div>

    <!-- Main Content & Sidebar Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Center Reading Column (Capped at 68ch for optimum readability) -->
        <article class="lg:col-span-8">
            <div class="article-prose">
                @php
                    $paragraphs = preg_split('/(<\/p>)/i', $news->content, -1, PREG_SPLIT_DELIM_CAPTURE);
                    $pIndex = 0;
                @endphp

                @for($i = 0; $i < count($paragraphs); $i += 2)
                    @php
                        $pIndex++;
                        $paragraphHtml = ($paragraphs[$i] ?? '') . ($paragraphs[$i + 1] ?? '');
                    @endphp

                    {!! $paragraphHtml !!}

                    <!-- In-Article Slot 1 after Paragraph 3 -->
                    @if($pIndex === 3 && isset($inArticleAd1) && $inArticleAd1 && $inArticleAd1->is_active)
                        <aside class="my-8 ad-slot-frame min-h-[120px] w-full" aria-label="Iklan Artikel">
                            <div class="ad-slot-label">Iklan Bersponsor</div>
                            <div class="p-3 w-full text-center">
                                @if(!empty($inArticleAd1->code))
                                    {!! $inArticleAd1->code !!}
                                @else
                                    <div class="h-[80px] flex items-center justify-center font-mono text-xs text-zinc">
                                        Slot Iklan Dalam Naskah Paragraf 3
                                    </div>
                                @endif
                            </div>
                        </aside>
                    @endif

                    <!-- In-Article Slot 2 after Paragraph 7 -->
                    @if($pIndex === 7 && isset($inArticleAd2) && $inArticleAd2 && $inArticleAd2->is_active)
                        <aside class="my-8 ad-slot-frame min-h-[120px] w-full" aria-label="Iklan Artikel">
                            <div class="ad-slot-label">Iklan Bersponsor</div>
                            <div class="p-3 w-full text-center">
                                @if(!empty($inArticleAd2->code))
                                    {!! $inArticleAd2->code !!}
                                @else
                                    <div class="h-[80px] flex items-center justify-center font-mono text-xs text-zinc">
                                        Slot Iklan Dalam Naskah Paragraf 7
                                    </div>
                                @endif
                            </div>
                        </aside>
                    @endif
                @endfor
            </div>

            <!-- Tags Section -->
            @if($news->tags->isNotEmpty())
                <div class="mt-8 pt-6 border-t border-hairline max-w-prose mx-auto">
                    <span class="font-mono text-xs uppercase tracking-wider text-zinc block mb-2">Topik Terkait:</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach($news->tags as $t)
                            <a href="{{ route('tag.archive', $t->slug) }}"
                               class="font-mono text-xs px-2.5 py-1 bg-surface border border-hairline text-ink hover:border-vermilion hover:text-vermilion transition-colors">
                                #{{ $t->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Author Bio Box (E-E-A-T Credibility Requirement, DESIGN.md Section 4) -->
            @if($news->author)
                <div class="mt-10 p-6 bg-surface border border-hairline max-w-prose mx-auto">
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('uploads/profile/' . ($news->author->profile?->photo_profile ?? 'default.png')) }}"
                             alt="{{ $news->author->name }}"
                             width="64"
                             height="64"
                             class="w-16 h-16 rounded-none border border-hairline object-cover bg-slate-200 flex-shrink-0">
                        <div>
                            <span class="font-mono text-[11px] uppercase tracking-widest text-vermilion font-semibold block mb-1">
                                Tentang Penulis
                            </span>
                            <h3 class="font-serif text-lg font-bold text-ink">
                                {{ $news->author->name }}
                            </h3>
                            <p class="font-sans text-sm text-slate mt-2 leading-relaxed">
                                {{ $news->author->profile?->bio ?? 'Jurnalis dan pengamat teknologi dengan fokus analisis pada kecerdasan buatan, rekayasa perangkat lunak, dan infrastruktur komputasi.' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Discussion & Comments Section -->
            <section class="mt-12 pt-8 border-t-2 border-ink max-w-prose mx-auto" aria-label="Kolom Komentar Pembaca">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-serif text-2xl font-bold text-ink">
                        Tanggapan Pembaca ({{ $news->comments->count() }})
                    </h3>
                    <span class="font-mono text-xs text-zinc uppercase">Moderasi Aktif</span>
                </div>

                <!-- Comment Form -->
                @auth
                    <form action="{{ route('comment.store', $news->id) }}" method="POST" class="mb-10 p-5 bg-surface border border-hairline">
                        @csrf
                        <label for="comment-content" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-2">
                            Tulis Komentar sebagai {{ auth()->user()->name }}
                        </label>
                        <textarea id="comment-content" name="content" rows="4" required placeholder="Tuliskan pandangan teknis Anda secara santun dan konstruktif..."
                                  class="editorial-textarea mb-3"></textarea>
                        @error('content')
                            <p class="font-sans text-xs text-red-600 mb-3">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="editorial-btn editorial-btn-primary">
                            Kirim Tanggapan
                        </button>
                    </form>
                @else
                    <div class="p-5 bg-surface border border-hairline text-center mb-8">
                        <p class="font-sans text-sm text-slate mb-3">
                            Silakan masuk ke akun Anda untuk ikut serta dalam diskusi teknis ini.
                        </p>
                        <a href="{{ route('login') }}" class="editorial-btn editorial-btn-secondary">
                            Masuk untuk Berkomentar
                        </a>
                    </div>
                @endauth

                <!-- Comment List -->
                <div class="space-y-6">
                    @forelse($news->comments as $comment)
                        <div class="p-4 bg-surface border border-hairline">
                            <div class="flex items-center justify-between mb-2 pb-2 border-b border-hairline">
                                <div class="flex items-center space-x-2">
                                    <span class="font-sans text-sm font-bold text-ink">
                                        {{ $comment->user?->name ?? 'Pengguna' }}
                                    </span>
                                </div>
                                <time datetime="{{ $comment->created_at->toIso8601String() }}" class="font-mono text-xs text-zinc">
                                    {{ $comment->created_at->diffForHumans() }}
                                </time>
                            </div>
                            <p class="font-sans text-sm text-slate leading-relaxed">
                                {{ $comment->content }}
                            </p>
                        </div>
                    @empty
                        <p class="font-sans text-sm text-zinc text-center py-4">
                            Belum ada komentar pada artikel ini. Jadilah yang pertama memberikan pandangan.
                        </p>
                    @endforelse
                </div>
            </section>
        </article>

        <!-- Right Rail / Sticky Sidebar -->
        <aside class="lg:col-span-4 space-y-8" aria-label="Bilah Samping Berita">
            <!-- Sticky Sidebar Ad Slot (DESIGN.md Section 5) -->
            @if(isset($sidebarAd) && $sidebarAd && $sidebarAd->is_active)
                <div class="ad-slot-frame min-h-[250px] w-full" aria-label="Iklan Sidebar">
                    <div class="ad-slot-label">Iklan Bersponsor</div>
                    <div class="p-3 w-full text-center">
                        @if(!empty($sidebarAd->code))
                            {!! $sidebarAd->code !!}
                        @else
                            <div class="h-[220px] flex items-center justify-center font-mono text-xs text-zinc">
                                Slot Iklan Sidebar (300x250 / 300x600)
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Related Articles -->
            @if($relatedArticles->isNotEmpty())
                <div class="border border-hairline bg-surface p-5">
                    <h3 class="font-mono text-xs uppercase tracking-wider font-bold text-ink pb-3 mb-4 border-b-2 border-ink">
                        Artikel Terkait di {{ $news->category->name }}
                    </h3>

                    <div class="space-y-4">
                        @foreach($relatedArticles as $rel)
                            <article class="pb-3 border-b border-hairline last:border-b-0 last:pb-0">
                                <time datetime="{{ $rel->published_at?->toIso8601String() }}" class="editorial-timestamp text-[11px] block mb-1">
                                    {{ $rel->published_at?->diffForHumans() }}
                                </time>
                                <h4 class="font-serif text-base font-bold text-ink leading-snug">
                                    <a href="{{ route('news.show', $rel->slug) }}" class="hover:text-vermilion transition-colors">
                                        {{ $rel->title }}
                                    </a>
                                </h4>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Editorial Quality Statement -->
            <div class="p-5 border border-hairline bg-canvas">
                <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                    Standar Jurnalisme
                </span>
                <p class="font-sans text-xs text-slate leading-relaxed">
                    Artikel ini disusun melalui riset dokumentasi teknis dan verifikasi fakta. Kami tunduk pada pedoman hak jawab dan koreksi transparan.
                </p>
                <a href="{{ route('editorial.policy') }}" class="font-mono text-xs text-ink hover:underline mt-2 inline-block font-medium">
                    Baca Pedoman Editorial &rarr;
                </a>
            </div>
        </aside>
    </div>
</div>
@endsection
