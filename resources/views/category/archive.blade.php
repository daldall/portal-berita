@extends('layouts.master')

@section('title', 'Kategori: ' . $category->name)
@section('meta_description', 'Arsip liputan berita teknologi dan analisa mendalam seputar ' . $category->name . ' di Tech Broadsheet.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Archive Header -->
    <header class="border-b-2 border-ink pb-6 mb-10">
        <div class="flex items-center space-x-2 font-mono text-xs uppercase tracking-wider text-zinc mb-2">
            <a href="{{ route('home') }}" class="hover:text-ink">Beranda</a>
            <span>/</span>
            <span>Kategori</span>
        </div>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="editorial-kicker text-sm block mb-1">Rubrik Khusus</span>
                <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-ink tracking-tight [overflow-wrap:anywhere]">
                    {{ $category->name }}
                </h1>
                @if(!empty($category->description))
                    <p class="font-sans text-base text-slate max-w-2xl mt-2 leading-relaxed">
                        {{ $category->description }}
                    </p>
                @endif
            </div>

            <span class="font-mono text-xs uppercase tracking-wider text-zinc">
                Total {{ $articles->total() }} Artikel Terbit
            </span>
        </div>
    </header>

    @if($articles->isEmpty())
        <div class="py-16 text-center border border-hairline bg-surface p-8 max-w-xl mx-auto my-8">
            <h2 class="font-serif text-xl font-bold text-ink mb-2">Belum Ada Artikel di Rubrik Ini</h2>
            <p class="font-sans text-sm text-slate mb-4">
                Redaksi sedang menyusun materi peliputan untuk kategori {{ $category->name }}.
            </p>
            <a href="{{ route('home') }}" class="editorial-btn editorial-btn-secondary">
                Kembali ke Beranda
            </a>
        </div>
    @else
        <!-- 3-Column Editorial Grid with 1px Hairline Dividers -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $item)
                <article class="flex flex-col justify-between border border-hairline bg-surface p-4">
                    <div>
                        <div class="editorial-img-container aspect-video w-full mb-3 border border-hairline">
                            <a href="{{ route('news.show', $item->slug) }}" tabindex="-1" aria-hidden="true">
                                <img src="{{ asset('uploads/' . $item->thumbnail) }}"
                                     alt="{{ $item->title }}"
                                     loading="lazy"
                                     width="600"
                                     height="338"
                                     class="w-full h-full object-cover">
                            </a>
                        </div>

                        <div class="flex items-center space-x-2 mb-2">
                            <time datetime="{{ $item->published_at?->toIso8601String() }}" class="editorial-timestamp text-[11px]">
                                {{ $item->published_at?->locale('id')->isoFormat('D MMMM Y') }}
                            </time>
                            <span class="text-zinc text-[10px]">&bull;</span>
                            <span class="editorial-timestamp text-[11px]">{{ $item->estimated_reading_time }} mnt baca</span>
                        </div>

                        <h2 class="font-serif text-xl font-bold text-ink leading-snug mb-2 [overflow-wrap:anywhere]">
                            <a href="{{ route('news.show', $item->slug) }}" class="hover:text-vermilion transition-colors">
                                {{ $item->title }}
                            </a>
                        </h2>

                        <p class="font-sans text-sm text-slate line-clamp-2 leading-relaxed">
                            {{ $item->meta_description }}
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-hairline flex items-center justify-between text-xs font-mono text-zinc">
                        <span>{{ $item->author?->name ?? 'Redaksi' }}</span>
                        <a href="{{ route('news.show', $item->slug) }}" class="text-vermilion font-semibold hover:underline">
                            Baca &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12 pt-6 border-t border-hairline flex justify-center">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
