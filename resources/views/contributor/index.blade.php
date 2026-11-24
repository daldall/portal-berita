@extends('layouts.master')

@section('title', 'Naskah Artikel Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-6 border-b-2 border-ink gap-4">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Kanal Penulis Kontributor
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Naskah Artikel Saya
            </h1>
        </div>

        <a href="{{ route('contributor.news.create') }}" class="editorial-btn editorial-btn-primary text-xs">
            + Kirim Naskah Baru
        </a>
    </div>

    <!-- Editorial Curation Notice -->
    <div class="mb-6 p-4 bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm font-sans flex items-start space-x-3">
        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div class="leading-relaxed">
            <span class="font-bold block">Alur Persetujuan Redaksi:</span>
            Setiap naskah yang Anda kirimkan berstatus <strong>Menunggu Persetujuan</strong> dan akan diverifikasi oleh editor kami sebelum resmi terbit di portal publik. Anda dapat menyunting atau menghapus naskah selama proses kurasi berlangsung.
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-sans flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Articles Table -->
    <div class="overflow-x-auto border border-hairline bg-surface">
        <table class="w-full text-left font-sans text-sm">
            <thead class="bg-canvas border-b border-hairline font-mono text-xs uppercase tracking-wider text-zinc">
                <tr>
                    <th class="py-3 px-4 w-20">Foto</th>
                    <th class="py-3 px-4">Judul Naskah</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Status Kurasi</th>
                    <th class="py-3 px-4">Tanggal Kirim</th>
                    <th class="py-3 px-4 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse($articles as $item)
                    <tr class="hover:bg-canvas/50 transition-colors">
                        <td class="py-3 px-4">
                            <div class="w-16 h-12 bg-slate-100 border border-hairline overflow-hidden">
                                <img src="{{ asset('uploads/' . $item->thumbnail) }}" alt="" class="w-full h-full object-cover">
                            </div>
                        </td>
                        <td class="py-3 px-4 max-w-sm">
                            <span class="font-serif font-bold text-ink block text-base leading-snug">
                                {{ $item->title }}
                            </span>
                            @if($item->status === 'published')
                                <a href="{{ route('news.show', $item->slug) }}" target="_blank" class="font-mono text-[11px] text-vermilion hover:underline mt-0.5 inline-block">
                                    Lihat di Situs &rarr;
                                </a>
                            @endif
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-ink font-semibold">
                            {{ $item->category->name }}
                        </td>
                        <td class="py-3 px-4">
                            @if($item->status === 'published')
                                <span class="inline-block px-2.5 py-1 font-mono text-[10px] uppercase font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Disetujui & Terbit
                                </span>
                            @elseif($item->status === 'pending')
                                <span class="inline-block px-2.5 py-1 font-mono text-[10px] uppercase font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    Menunggu Persetujuan
                                </span>
                            @else
                                <span class="inline-block px-2.5 py-1 font-mono text-[10px] uppercase font-bold bg-zinc-100 text-zinc-700 border border-zinc-200">
                                    Draf Penulis
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-zinc">
                            {{ $item->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono text-xs space-x-2">
                            <a href="{{ route('contributor.news.edit', $item->id) }}" class="text-ink hover:text-vermilion font-semibold">
                                Sunting
                            </a>
                            <form action="{{ route('contributor.news.destroy', $item->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus naskah ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <span class="font-mono text-xs text-zinc block mb-2 uppercase tracking-wider">Belum Ada Naskah</span>
                            <p class="font-sans text-sm text-slate mb-4">
                                Anda belum pernah mengirimkan naskah artikel berita.
                            </p>
                            <a href="{{ route('contributor.news.create') }}" class="editorial-btn editorial-btn-primary text-xs">
                                Tulis Artikel Pertama Anda
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex justify-center">
        {{ $articles->links() }}
    </div>
</div>
@endsection
