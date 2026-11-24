@extends('layouts.master')

@section('title', 'Pencarian: ' . ($keyword ?: 'Semua Artikel'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <header class="border-b-2 border-ink pb-6 mb-10">
        <span class="font-mono text-xs uppercase tracking-wider text-zinc block mb-1">Pusat Arsip & Penelusuran</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-ink tracking-tight mb-4 [overflow-wrap:anywhere]">
            Hasil Pencarian: "{{ $keyword }}"
        </h1>

        <form action="{{ route('news.search') }}" method="GET" class="max-w-xl flex gap-2">
            <label for="search-input" class="sr-only">Kata kunci penelusuran</label>
            <input id="search-input" type="search" name="q" value="{{ $keyword }}" placeholder="Ketik topik, judul, atau kata kunci..."
                   class="editorial-input flex-grow">
            <button type="submit" class="editorial-btn editorial-btn-primary">
                Cari
            </button>
        </form>
    </header>

    @if(empty($keyword))
        <div class="py-12 text-center text-zinc font-mono text-sm">
            Ketik kata kunci pada formulir di atas untuk mencari artikel dalam arsip kami.
        </div>
    @elseif($articles->isEmpty())
        <div class="py-16 text-center border border-hairline bg-surface p-8 max-w-xl mx-auto my-8">
            <h2 class="font-serif text-xl font-bold text-ink mb-2">Tidak Ada Artikel yang Cocok</h2>
            <p class="font-sans text-sm text-slate mb-4">
                Tidak ditemukan naskah dengan kata kunci "{{ $keyword }}". Coba gunakan istilah umum lainnya.
            </p>
            <a href="{{ route('home') }}" class="editorial-btn editorial-btn-secondary">
                Kembali ke Beranda
            </a>
        </div>
    @else
        <div class="mb-6 font-mono text-xs text-zinc uppercase tracking-wider">
            Ditemukan {{ $articles->total() }} naskah berita
        </div>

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
                            <a href="{{ route('category.archive', $item->category->slug) }}" class="editorial-kicker text-[11px]">
                                {{ $item->category->name }}
                            </a>
                            <span class="text-zinc text-[10px]">&bull;</span>
                            <time datetime="{{ $item->published_at?->toIso8601String() }}" class="editorial-timestamp text-[11px]">
                                {{ $item->published_at?->format('d M Y') }}
                            </time>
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

        <div class="mt-12 pt-6 border-t border-hairline flex justify-center">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
