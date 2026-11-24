@extends('layouts.admin')

@section('title', 'Manajemen Artikel Berita')

@section('content')
<div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-6 border-b-2 border-ink gap-4">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Arsip Meja Redaksi
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Manajemen Berita
            </h1>
        </div>

        <a href="{{ route('admin.news.create') }}" class="editorial-btn editorial-btn-primary">
            + Tulis Naskah Baru
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <form method="GET" action="{{ route('admin.news.index') }}" class="bg-canvas border border-hairline p-4 mb-6 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
        <div>
            <label for="filter-status" class="block font-mono text-[11px] uppercase tracking-wider text-zinc mb-1">Status Publikasi</label>
            <select id="filter-status" name="status" class="editorial-select text-xs">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                    Menunggu Persetujuan ({{ $pendingCount }})
                </option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Diterbitkan</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
            </select>
        </div>

        <div>
            <label for="filter-category" class="block font-mono text-[11px] uppercase tracking-wider text-zinc mb-1">Kategori</label>
            <select id="filter-category" name="category_id" class="editorial-select text-xs">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="filter-search" class="block font-mono text-[11px] uppercase tracking-wider text-zinc mb-1">Pencarian Judul</label>
            <input id="filter-search" type="search" name="search" value="{{ request('search') }}" placeholder="Ketik judul artikel..." class="editorial-input text-xs">
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="editorial-btn editorial-btn-primary w-full text-xs">
                Filter
            </button>
            <a href="{{ route('admin.news.index') }}" class="editorial-btn editorial-btn-secondary text-xs">
                Reset
            </a>
        </div>
    </form>

    <!-- News Table with Approvals -->
    <div class="overflow-x-auto border border-hairline">
        <table class="w-full text-left font-sans text-sm">
            <thead class="bg-canvas border-b border-hairline font-mono text-xs uppercase tracking-wider text-zinc">
                <tr>
                    <th class="py-3 px-4 w-20">Gambar</th>
                    <th class="py-3 px-4">Judul & Cuplikan</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4">Penulis</th>
                    <th class="py-3 px-4 text-right">Tayangan</th>
                    <th class="py-3 px-4 text-right w-52">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse($news as $item)
                    <tr class="hover:bg-canvas/50 transition-colors {{ $item->status === 'pending' ? 'bg-amber-50/40' : '' }}">
                        <td class="py-3 px-4">
                            <div class="w-16 h-12 bg-slate-100 border border-hairline overflow-hidden">
                                <img src="{{ asset('uploads/' . $item->thumbnail) }}" alt="" class="w-full h-full object-cover">
                            </div>
                        </td>
                        <td class="py-3 px-4 max-w-md">
                            <a href="{{ route('news.show', $item->slug) }}" target="_blank" class="font-serif font-bold text-ink hover:text-vermilion text-base block leading-snug">
                                {{ $item->title }}
                            </a>
                            <span class="font-mono text-[11px] text-zinc block mt-1">
                                Slug: {{ $item->slug }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-vermilion font-semibold">
                            {{ $item->category->name }}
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
                        <td class="py-3 px-4 text-xs font-sans text-slate">
                            {{ $item->author?->name ?? 'Redaksi' }}
                            <span class="font-mono text-[10px] text-zinc block">
                                ({{ $item->author?->role ?? 'member' }})
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-right text-zinc">
                            {{ number_format($item->views) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono text-xs space-x-2 whitespace-nowrap">
                            @if($item->status === 'pending')
                                <form action="{{ route('admin.news.approve', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 bg-emerald-700 text-white font-mono text-xs font-bold hover:bg-emerald-800" title="Setujui dan Terbitkan Sekarang">
                                        Setujui
                                    </button>
                                </form>
                                <form action="{{ route('admin.news.reject', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 bg-zinc-200 text-zinc-700 font-mono text-xs font-semibold hover:bg-zinc-300" title="Kembalikan ke Draf">
                                        Tolak
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.news.edit', $item->id) }}" class="text-ink hover:text-vermilion font-semibold">
                                Sunting
                            </a>
                            <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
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
                        <td colspan="7" class="py-10 text-center font-mono text-xs text-zinc">
                            Tidak ditemukan artikel sesuai filter yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex justify-center">
        {{ $news->links() }}
    </div>
</div>
@endsection
