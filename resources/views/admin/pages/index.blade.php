@extends('layouts.admin')

@section('title', 'Halaman Statis Wajib AdSense')

@section('content')
<div>
    <div class="flex items-center justify-between pb-6 mb-6 border-b-2 border-ink">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Kepatuhan AdSense & Regulasi
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Halaman Statis
            </h1>
        </div>

        <a href="{{ route('admin.pages.create') }}" class="editorial-btn editorial-btn-primary text-xs">
            + Buat Halaman Baru
        </a>
    </div>

    <div class="overflow-x-auto border border-hairline">
        <table class="w-full text-left font-sans text-sm">
            <thead class="bg-canvas border-b border-hairline font-mono text-xs uppercase tracking-wider text-zinc">
                <tr>
                    <th class="py-3 px-4">Judul Halaman</th>
                    <th class="py-3 px-4">Slug Tautan</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4">Terakhir Diperbarui</th>
                    <th class="py-3 px-4 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse($pages as $p)
                    <tr class="hover:bg-canvas/50">
                        <td class="py-3 px-4 font-serif font-bold text-ink text-base">
                            <a href="{{ route('page.show', $p->slug) }}" target="_blank" class="hover:text-vermilion">
                                {{ $p->title }}
                            </a>
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-zinc">
                            /page/{{ $p->slug }}
                        </td>
                        <td class="py-3 px-4">
                            @if($p->is_published)
                                <span class="inline-block px-2 py-0.5 font-mono text-[10px] uppercase font-semibold bg-emerald-100 text-emerald-800">
                                    Publik
                                </span>
                            @else
                                <span class="inline-block px-2 py-0.5 font-mono text-[10px] uppercase font-semibold bg-zinc-100 text-zinc-700">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 font-mono text-xs text-zinc">
                            {{ $p->updated_at->format('d M Y, H:i') }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono text-xs space-x-2">
                            <a href="{{ route('admin.pages.edit', $p->id) }}" class="text-ink hover:text-vermilion font-semibold">
                                Sunting
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center font-mono text-xs text-zinc">
                            Belum ada halaman statis terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
