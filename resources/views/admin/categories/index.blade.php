@extends('layouts.admin')

@section('title', 'Rubrik Kategori')

@section('content')
<div>
    <div class="flex items-center justify-between pb-6 mb-6 border-b-2 border-ink">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Struktur Taksonomi
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Rubrik Kategori
            </h1>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="editorial-btn editorial-btn-primary text-xs">
            + Tambah Kategori Baru
        </a>
    </div>

    <div class="overflow-x-auto border border-hairline">
        <table class="w-full text-left font-sans text-sm">
            <thead class="bg-canvas border-b border-hairline font-mono text-xs uppercase tracking-wider text-zinc">
                <tr>
                    <th class="py-3 px-4">Nama Rubrik</th>
                    <th class="py-3 px-4">Slug URL</th>
                    <th class="py-3 px-4">Deskripsi</th>
                    <th class="py-3 px-4 text-center">Jumlah Artikel</th>
                    <th class="py-3 px-4 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse($categories as $cat)
                    <tr class="hover:bg-canvas/50 transition-colors">
                        <td class="py-3 px-4 font-serif font-bold text-ink text-base">
                            <a href="{{ route('category.archive', $cat->slug) }}" target="_blank" class="hover:text-vermilion">
                                {{ $cat->name }}
                            </a>
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-zinc">
                            {{ $cat->slug }}
                        </td>
                        <td class="py-3 px-4 text-xs font-sans text-slate max-w-xs">
                            {{ $cat->description ?: '-' }}
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-center font-semibold text-ink">
                            {{ $cat->news_count }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono text-xs space-x-2">
                            <a href="{{ route('admin.categories.edit', $cat->id) }}" class="text-ink hover:text-vermilion font-semibold">
                                Sunting
                            </a>
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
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
                        <td colspan="5" class="py-8 text-center font-mono text-xs text-zinc">
                            Belum ada kategori terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
