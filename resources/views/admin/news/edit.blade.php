@extends('layouts.admin')

@section('title', 'Sunting Naskah: ' . $news->title)

@section('content')
<div>
    <div class="flex items-center justify-between pb-6 mb-6 border-b-2 border-ink">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Penyuntingan Naskah
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Sunting Berita
            </h1>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('news.show', $news->slug) }}" target="_blank" class="editorial-btn editorial-btn-secondary text-xs">
                Lihat Artikel Publik &rarr;
            </a>
            <a href="{{ route('admin.news.index') }}" class="editorial-btn editorial-btn-secondary text-xs">
                &larr; Kembali
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.news.update', $news->id) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Main Content Fields -->
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <label for="title" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Judul Berita (Headline) *
                    </label>
                    <input id="title" type="text" name="title" value="{{ old('title', $news->title) }}" required
                           class="editorial-input font-serif text-xl font-bold">
                </div>

                <div>
                    <label for="slug" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Slug URL
                    </label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $news->slug) }}"
                           class="editorial-input font-mono text-xs">
                </div>

                <div>
                    <label for="meta_description" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Ringkasan / Meta Deskripsi (SEO & Lead Deck)
                    </label>
                    <textarea id="meta_description" name="meta_description" rows="2"
                              class="editorial-textarea text-sm">{{ old('meta_description', $news->meta_description) }}</textarea>
                </div>

                <div>
                    <label for="content" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Naskah Berita Lengkap *
                    </label>
                    <textarea id="content" name="content" rows="16" required
                              class="editorial-textarea font-sans text-base leading-relaxed">{{ old('content', $news->content) }}</textarea>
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
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $news->category_id) == $cat->id ? 'selected' : '' }}>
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
                        <option value="published" {{ old('status', $news->status) === 'published' ? 'selected' : '' }}>Diterbitkan Segera</option>
                        <option value="draft" {{ old('status', $news->status) === 'draft' ? 'selected' : '' }}>Simpan sebagai Draf</option>
                        <option value="scheduled" {{ old('status', $news->status) === 'scheduled' ? 'selected' : '' }}>Jadwalkan Waktu Rilis</option>
                    </select>
                </div>

                <div>
                    <label for="published_at" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Jadwal Waktu Terbit
                    </label>
                    <input id="published_at" type="datetime-local" name="published_at"
                           value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}"
                           class="editorial-input text-xs">
                </div>

                <div>
                    <span class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                        Foto Sampul Saat Ini
                    </span>
                    <div class="w-full aspect-video border border-hairline bg-slate-100 overflow-hidden mb-2">
                        <img src="{{ asset('uploads/' . $news->thumbnail) }}" alt="" class="w-full h-full object-cover">
                    </div>
                    <label for="thumbnail" class="block font-mono text-xs uppercase tracking-wider text-zinc mb-1">
                        Ganti Foto Sampul (WebP otomatis)
                    </label>
                    <input id="thumbnail" type="file" name="thumbnail" accept="image/*"
                           class="editorial-input text-xs file:mr-3 file:py-1 file:px-2.5 file:border-0 file:bg-ink file:text-white file:font-mono file:text-xs">
                </div>

                <div>
                    <label class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-2">
                        Tagar Terkait
                    </label>
                    @php
                        $selectedTags = old('tags', $news->tags->pluck('name')->toArray());
                    @endphp
                    <div class="max-h-40 overflow-y-auto space-y-1.5 p-2 bg-surface border border-hairline">
                        @foreach($tags as $t)
                            <label class="flex items-center text-xs font-sans text-slate hover:text-ink cursor-pointer">
                                <input type="checkbox" name="tags[]" value="{{ $t->name }}"
                                       {{ in_array($t->name, $selectedTags) ? 'checked' : '' }}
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
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
