@extends('layouts.master')

@section('title', 'Kirim Naskah Artikel Baru')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between pb-6 mb-6 border-b-2 border-ink">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Kanal Kontributor
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Kirim Naskah Berita
            </h1>
        </div>

        <a href="{{ route('contributor.news.index') }}" class="editorial-btn editorial-btn-secondary text-xs">
            &larr; Artikel Saya
        </a>
    </div>

    <!-- Curation info banner -->
    <div class="mb-6 p-4 bg-canvas border border-hairline text-xs font-mono text-zinc leading-relaxed">
        Pemberitahuan: Setelah dikirim, naskah Anda akan masuk antrean verifikasi tim redaksi. Artikel tidak akan langsung tampil di halaman depan sebelum disetujui oleh admin.
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm font-sans">
            <span class="font-bold block mb-1">Mohon perbaiki data berikut:</span>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('contributor.news.store') }}" enctype="multipart/form-data" class="bg-surface border border-hairline p-6 sm:p-8 space-y-6">
        @csrf

        <div>
            <label for="title" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Judul Artikel Berita *
            </label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required autofocus
                   class="editorial-input font-serif text-xl font-bold" placeholder="Tuliskan judul berita secara jelas dan faktual...">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="category_id" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                    Rubrik Kategori *
                </label>
                <select id="category_id" name="category_id" class="editorial-select text-sm">
                    <option value="">Pilih Rubrik Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <div class="mt-2">
                    <label for="new_category" class="block font-mono text-[11px] text-zinc mb-1">
                        Atau Buat Kategori Baru Sendiri:
                    </label>
                    <input id="new_category" type="text" name="new_category" value="{{ old('new_category') }}"
                           class="editorial-input text-xs" placeholder="Ketik nama kategori jika belum ada di pilihan atas">
                </div>
            </div>

            <div>
                <label for="thumbnail" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                    Foto Sampul (Otomatis WebP) *
                </label>
                <input id="thumbnail" type="file" name="thumbnail" accept="image/*" required
                       class="editorial-input text-xs file:mr-3 file:py-1 file:px-2.5 file:border-0 file:bg-ink file:text-white file:font-mono file:text-xs">
            </div>
        </div>

        <div>
            <label for="meta_description" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Ringkasan Singkat (Lead / Cuplikan Berita)
            </label>
            <textarea id="meta_description" name="meta_description" rows="2"
                      class="editorial-textarea text-sm" placeholder="Satu atau dua kalimat pembuka yang menerangkan inti berita...">{{ old('meta_description') }}</textarea>
        </div>

        <div>
            <label for="content" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Naskah Berita Lengkap *
            </label>
            <textarea id="content" name="content" rows="12" required
                      class="editorial-textarea font-sans text-base leading-relaxed" placeholder="Tuliskan isi berita secara mendalam, sertakan konteks fakta dan data yang valid...">{{ old('content') }}</textarea>
        </div>

        <div>
            <label class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-2">
                Pilih Tagar Terkait
            </label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 p-3 bg-canvas border border-hairline max-h-36 overflow-y-auto">
                @foreach($tags as $t)
                    <label class="flex items-center text-xs font-sans text-slate hover:text-ink cursor-pointer">
                        <input type="checkbox" name="tags[]" value="{{ $t->name }}"
                               {{ in_array($t->name, old('tags', [])) ? 'checked' : '' }}
                               class="w-3.5 h-3.5 text-ink border-hairline rounded-none mr-2">
                        <span>#{{ $t->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="mt-3">
            <label for="custom_tags" class="block font-mono text-[11px] uppercase tracking-wider text-zinc mb-1">
                Tambah Tagar Baru
            </label>
            <input id="custom_tags" type="text" name="custom_tags" value="{{ old('custom_tags') }}"
                   placeholder="Pisahkan dengan koma"
                   class="editorial-input text-xs">
        </div>

        <div class="pt-4 border-t border-hairline flex items-center justify-between">
            <span class="font-mono text-xs text-zinc">Status naskah: <strong>Menunggu Persetujuan Admin</strong></span>
            <button type="submit" class="editorial-btn editorial-btn-primary">
                Kirim Naskah untuk Ditinjau
            </button>
        </div>
    </form>
</div>
@endsection
