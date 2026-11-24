@extends('layouts.admin')

@section('title', 'Sunting Halaman: ' . $page->title)

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between pb-6 mb-6 border-b-2 border-ink">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
                Penyuntingan Dokumen Resmi
            </span>
            <h1 class="font-serif text-3xl font-bold text-ink">
                Sunting: {{ $page->title }}
            </h1>
        </div>

        <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="editorial-btn editorial-btn-secondary text-xs">
            Lihat Halaman Publik &rarr;
        </a>
    </div>

    <form method="POST" action="{{ route('admin.pages.update', $page->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Judul Halaman *
            </label>
            <input id="title" type="text" name="title" value="{{ old('title', $page->title) }}" required
                   class="editorial-input font-serif text-lg font-bold">
        </div>

        <div>
            <label for="slug" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Slug URL
            </label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $page->slug) }}"
                   class="editorial-input font-mono text-xs">
        </div>

        <div>
            <label for="meta_description" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Meta Deskripsi
            </label>
            <input id="meta_description" type="text" name="meta_description" value="{{ old('meta_description', $page->meta_description) }}"
                   class="editorial-input text-xs">
        </div>

        <div>
            <label for="content" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Konten Halaman (HTML Didukung) *
            </label>
            <textarea id="content" name="content" rows="14" required
                      class="editorial-textarea font-sans text-sm leading-relaxed">{{ old('content', $page->content) }}</textarea>
        </div>

        <div class="flex items-center py-2">
            <input id="is_published" type="checkbox" name="is_published" value="1" {{ old('is_published', $page->is_published) ? 'checked' : '' }}
                   class="w-4 h-4 text-ink border-hairline rounded-none mr-2">
            <label for="is_published" class="font-sans text-xs text-ink font-medium">
                Publikasikan halaman ini secara aktif
            </label>
        </div>

        <div class="pt-4 flex items-center space-x-3">
            <button type="submit" class="editorial-btn editorial-btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.pages.index') }}" class="editorial-btn editorial-btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
