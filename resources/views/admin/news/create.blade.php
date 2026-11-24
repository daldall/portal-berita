@extends('layouts.admin')

@section('title', 'Tulis Naskah Berita Baru')

@section('content')
<div>
    <div class="flex items-center justify-between pb-6 mb-6 border-b-2 border-ink">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Komposisi Editorial
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Tulis Naskah Berita
            </h1>
        </div>

        <a href="{{ route('admin.news.index') }}" class="editorial-btn editorial-btn-secondary text-xs">
            &larr; Kembali ke Arsip
        </a>
    </div>

    <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Main Content Fields -->
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <label for="title" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Judul Berita (Headline) *
                    </label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required autofocus
                           class="editorial-input font-serif text-xl font-bold" placeholder="Tuliskan judul berita yang lugas dan berbobot...">
                </div>

                <div>
                    <label for="slug" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Slug URL (Otomatis jika dikosongkan)
                    </label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug') }}"
                           class="editorial-input font-mono text-xs" placeholder="contoh: judul-berita-utama-terkini">
                </div>

                <div>
                    <label for="meta_description" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Ringkasan / Meta Deskripsi (SEO & Lead Deck)
                    </label>
                    <textarea id="meta_description" name="meta_description" rows="2"
                              class="editorial-textarea text-sm" placeholder="Satu atau dua kalimat pembuka yang merangkum inti pokok berita...">{{ old('meta_description') }}</textarea>
                </div>

                <div>
                    <label for="content" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Naskah Berita Lengkap (HTML Didukung) *
                    </label>
                    <textarea id="content" name="content" rows="16" required
                              class="editorial-textarea font-sans text-base leading-relaxed" placeholder="Tuliskan naskah berita lengkap di sini (paragraf rapi, data akurat)...">{{ old('content') }}</textarea>
                </div>
            </div>

            <!-- Right 1 Col: Metadata & Publishing Controls -->
            <div class="space-y-6 bg-canvas p-5 border border-hairline h-fit">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="category_id" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold">
                            Rubrik Kategori *
                        </label>
                        <a href="{{ route('admin.categories.index') }}" target="_blank" class="font-mono text-[11px] text-vermilion hover:underline">
                            + Kelola Rubrik
                        </a>
                    </div>
                    <select id="category_id" name="category_id" class="editorial-select text-sm">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="mt-2">
                        <label for="new_category" class="block font-mono text-[11px] text-zinc mb-1">
                            Atau Buat Kategori Baru:
                        </label>
                        <input id="new_category" type="text" name="new_category" value="{{ old('new_category') }}"
                               class="editorial-input text-xs" placeholder="Ketik nama kategori baru di sini">
                    </div>
                </div>

                <div>
                    <label for="status" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Status Publikasi *
                    </label>
                    <select id="status" name="status" required class="editorial-select text-sm">
                        <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Diterbitkan Segera</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Simpan sebagai Draf</option>
                        <option value="scheduled" {{ old('status') === 'scheduled' ? 'selected' : '' }}>Jadwalkan Waktu Rilis</option>
                    </select>
                </div>

                <div>
                    <label for="published_at" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Jadwal Waktu Terbit
                    </label>
                    <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at') }}"
                           class="editorial-input text-xs">
                </div>

                <div>
                    <label for="thumbnail" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Foto Sampul (Otomatis WebP) *
                    </label>
                    <input id="thumbnail" type="file" name="thumbnail" accept="image/*" required
                           class="editorial-input text-xs file:mr-3 file:py-1 file:px-2.5 file:border-0 file:bg-ink file:text-white file:font-mono file:text-xs">
                    <span class="font-mono text-[10px] text-zinc mt-1 block">
                        Format JPG/PNG dikonversi otomatis ke WebP untuk performa maksimal.
                    </span>
                </div>

                <div>
                    <label class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-2">
                        Pilih Tagar Terkait
                    </label>
                    <div class="max-h-40 overflow-y-auto space-y-1.5 p-2 bg-surface border border-hairline">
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

                <div class="pt-4 border-t border-hairline">
                    <button type="submit" class="editorial-btn editorial-btn-primary w-full">
                        Terbitkan Naskah
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
