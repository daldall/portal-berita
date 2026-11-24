@extends('layouts.master')

@section('title', 'Tagar: #' . $tag->name)
@section('meta_description', 'Kumpulan artikel dan pembahasan topik #' . $tag->name . ' di Tech Broadsheet.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <header class="border-b-2 border-ink pb-6 mb-10">
        <div class="flex items-center space-x-2 font-mono text-xs uppercase tracking-wider text-zinc mb-2">
            <a href="{{ route('home') }}" class="hover:text-ink">Beranda</a>
            <span>/</span>
            <span>Tagar Topik</span>
        </div>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="editorial-kicker text-sm block mb-1">Topik Spesifik</span>
                <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-ink tracking-tight [overflow-wrap:anywhere]">
                    #{{ $tag->name }}
                </h1>
            </div>
            <span class="font-mono text-xs uppercase tracking-wider text-zinc">
                {{ $articles->total() }} Artikel Ditemukan
            </span>
        </div>
    </header>

    @if($articles->isEmpty())
        <div class="py-16 text-center border border-hairline bg-surface p-8 max-w-xl mx-auto my-8">
            <h2 class="font-serif text-xl font-bold text-ink mb-2">Belum Ada Artikel dengan Tagar Ini</h2>
            <a href="{{ route('home') }}" class="editorial-btn editorial-btn-secondary mt-3">
                Kembali ke Beranda
            </a>
        </div>
    @else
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
