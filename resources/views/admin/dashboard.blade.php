@extends('layouts.admin')

@section('title', 'Ringkasan Dashboard')

@section('content')
<div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-8 border-b-2 border-ink gap-4">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Ikhtisar Redaksi
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Pusat Kendali Redaksi
            </h1>
        </div>

        <div>
            <a href="{{ route('admin.news.create') }}" class="editorial-btn editorial-btn-primary">
                + Tulis Artikel Baru
            </a>
        </div>
    </div>

    <!-- Contributor Pending Review Alert Banner -->
    @if(isset($stats['pending_news']) && $stats['pending_news'] > 0)
        <div class="mb-8 p-5 bg-amber-50 border-2 border-amber-300 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <div class="w-3 h-3 bg-amber-500 rounded-full animate-ping flex-shrink-0"></div>
                <div>
                    <h2 class="font-serif font-bold text-lg text-amber-900 leading-snug">
                        {{ $stats['pending_news'] }} Naskah Kontributor Menunggu Persetujuan
                    </h2>
                    <p class="font-sans text-xs text-amber-800 mt-0.5">
                        Terdapat artikel baru kiriman pembaca/kontributor yang perlu ditinjau sebelum resmi diterbitkan ke publik.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.news.index', ['status' => 'pending']) }}" class="editorial-btn editorial-btn-primary text-xs whitespace-nowrap bg-amber-900 border-amber-900 hover:bg-black">
                Tinjau Antrean Naskah &rarr;
            </a>
        </div>
    @endif

    <!-- Verified Metric Counters (Craftsmanship C-5 & R-17) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
        <div class="p-4 bg-canvas border border-hairline">
            <span class="font-mono text-[11px] uppercase tracking-wider text-zinc block mb-1">Total Artikel</span>
            <span class="font-serif text-3xl font-bold text-ink block">{{ number_format($stats['total_news']) }}</span>
            <span class="font-mono text-[11px] text-emerald-700 mt-1 block">
                {{ $stats['published_news'] }} terbit &bull; {{ $stats['draft_news'] }} draf
            </span>
        </div>

        <div class="p-4 bg-canvas border border-hairline">
            <span class="font-mono text-[11px] uppercase tracking-wider text-zinc block mb-1">Menunggu Persetujuan</span>
            <span class="font-serif text-3xl font-bold {{ ($stats['pending_news'] ?? 0) > 0 ? 'text-amber-700' : 'text-ink' }} block">
                {{ number_format($stats['pending_news'] ?? 0) }}
            </span>
            <a href="{{ route('admin.news.index', ['status' => 'pending']) }}" class="font-mono text-[11px] text-vermilion hover:underline mt-1 block">
                Periksa Antrean &rarr;
            </a>
        </div>

        <div class="p-4 bg-canvas border border-hairline">
            <span class="font-mono text-[11px] uppercase tracking-wider text-zinc block mb-1">Akumulasi Pembaca</span>
            <span class="font-serif text-3xl font-bold text-ink block">{{ number_format($stats['total_views']) }}</span>
            <span class="font-mono text-[11px] text-zinc mt-1 block">Tayangan halaman</span>
        </div>

        <div class="p-4 bg-canvas border border-hairline">
            <span class="font-mono text-[11px] uppercase tracking-wider text-zinc block mb-1">Rubrik & Tagar</span>
            <span class="font-serif text-3xl font-bold text-ink block">{{ number_format($stats['total_categories']) }}</span>
            <span class="font-mono text-[11px] text-zinc mt-1 block">
                {{ $stats['total_tags'] }} tagar aktif
            </span>
        </div>
    </div>

    <!-- Recent Articles Table with Approval Button -->
    <section>
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-hairline">
            <h2 class="font-serif text-xl font-bold text-ink">
                Artikel Terbaru & Kiriman Penulis
            </h2>
            <a href="{{ route('admin.news.index') }}" class="font-mono text-xs text-vermilion hover:underline font-semibold">
                Lihat Seluruh Arsip ({{ $stats['total_news'] }}) &rarr;
            </a>
        </div>

        <div class="overflow-x-auto border border-hairline">
            <table class="w-full text-left font-sans text-sm">
                <thead class="bg-canvas border-b border-hairline font-mono text-xs uppercase tracking-wider text-zinc">
                    <tr>
                        <th class="py-3 px-4">Artikel</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Penulis</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Tayangan</th>
                        <th class="py-3 px-4 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @forelse($recentNews as $item)
                        <tr class="hover:bg-canvas/50 transition-colors">
                            <td class="py-3 px-4 font-serif font-bold text-ink max-w-xs">
                                <a href="{{ route('news.show', $item->slug) }}" target="_blank" class="hover:text-vermilion">
                                    {{ $item->title }}
                                </a>
                                <span class="font-mono text-[11px] text-zinc block mt-0.5 font-normal">
                                    {{ $item->created_at->format('d M Y, H:i') }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-mono text-xs">
                                <span class="text-vermilion font-semibold">{{ $item->category->name }}</span>
                            </td>
                            <td class="py-3 px-4 text-xs font-sans text-slate">
                                {{ $item->author?->name ?? 'Redaksi' }}
                                <span class="font-mono text-[10px] text-zinc block font-normal">
                                    ({{ $item->author?->role ?? 'member' }})
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @if($item->status === 'published')
                                    <span class="inline-block px-2 py-0.5 font-mono text-[10px] uppercase font-semibold bg-emerald-100 text-emerald-800">
                                        Terbit
                                    </span>
                                @elseif($item->status === 'pending')
                                    <span class="inline-block px-2 py-0.5 font-mono text-[10px] uppercase font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        Menunggu Persetujuan
                                    </span>
                                @elseif($item->status === 'draft')
                                    <span class="inline-block px-2 py-0.5 font-mono text-[10px] uppercase font-semibold bg-zinc-100 text-zinc-700">
                                        Draf
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-0.5 font-mono text-[10px] uppercase font-semibold bg-blue-100 text-blue-800">
                                        Jadwal
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-xs text-right text-zinc">
                                {{ number_format($item->views) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono text-xs space-x-2 whitespace-nowrap">
                                @if($item->status === 'pending')
                                    <form action="{{ route('admin.news.approve', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 bg-emerald-700 text-white font-mono text-[11px] font-bold hover:bg-emerald-800">
                                            Setujui
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.news.edit', $item->id) }}" class="text-ink hover:text-vermilion font-semibold">
                                    Sunting
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-zinc font-mono text-xs">
                                Belum ada artikel tersimpan. Mulai tulis artikel pertama Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
