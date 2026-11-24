@extends('layouts.admin')

@section('title', 'Buat Halaman Statis Baru')

@section('content')
<div class="max-w-3xl">
    <div class="pb-6 mb-6 border-b-2 border-ink">
        <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
            Kepatuhan & Kebijakan
        </span>
        <h1 class="font-serif text-3xl font-bold text-ink">
            Buat Halaman Statis
        </h1>
    </div>

    <form method="POST" action="{{ route('admin.pages.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="title" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Judul Halaman *
            </label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required autofocus
                   class="editorial-input font-serif text-lg font-bold" placeholder="contoh: Kebijakan Redaksi">
        </div>

        <div>
            <label for="slug" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Slug URL (Otomatis jika kosong)
            </label>
            <input id="slug" type="text" name="slug" value="{{ old('slug') }}"
                   class="editorial-input font-mono text-xs" placeholder="contoh: kebijakan-redaksi">
        </div>

        <div>
            <label for="meta_description" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Meta Deskripsi
            </label>
            <input id="meta_description" type="text" name="meta_description" value="{{ old('meta_description') }}"
                   class="editorial-input text-xs" placeholder="Ringkasan isi halaman untuk mesin pencari...">
        </div>

        <div>
            <label for="content" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Konten Halaman (HTML Didukung) *
            </label>
            <textarea id="content" name="content" rows="12" required
                      class="editorial-textarea font-sans text-sm leading-relaxed">{{ old('content') }}</textarea>
        </div>

        <div class="flex items-center py-2">
            <input id="is_published" type="checkbox" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }}
                   class="w-4 h-4 text-ink border-hairline rounded-none mr-2">
            <label for="is_published" class="font-sans text-xs text-ink font-medium">
                Publikasikan halaman ini secara aktif
            </label>
        </div>

        <div class="pt-4 flex items-center space-x-3">
            <button type="submit" class="editorial-btn editorial-btn-primary">
                Simpan Halaman
            </button>
            <a href="{{ route('admin.pages.index') }}" class="editorial-btn editorial-btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
