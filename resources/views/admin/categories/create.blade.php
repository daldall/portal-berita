@extends('layouts.admin')

@section('title', 'Tambah Rubrik Kategori')

@section('content')
<div class="max-w-xl">
    <div class="pb-6 mb-6 border-b-2 border-ink">
        <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
            Taksonomi Berita
        </span>
        <h1 class="font-serif text-3xl font-bold text-ink">
            Tambah Kategori Baru
        </h1>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Nama Kategori *
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="editorial-input font-serif text-lg font-bold" placeholder="contoh: Kecerdasan Buatan">
        </div>

        <div>
            <label for="slug" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Slug URL (Otomatis jika kosong)
            </label>
            <input id="slug" type="text" name="slug" value="{{ old('slug') }}"
                   class="editorial-input font-mono text-xs" placeholder="contoh: kecerdasan-buatan">
        </div>

        <div>
            <label for="description" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Deskripsi Rubrik
            </label>
            <textarea id="description" name="description" rows="3"
                      class="editorial-textarea text-sm" placeholder="Penjelasan singkat ruang lingkup topik kategori ini...">{{ old('description') }}</textarea>
        </div>

        <div class="pt-4 flex items-center space-x-3">
            <button type="submit" class="editorial-btn editorial-btn-primary">
                Simpan Kategori
            </button>
            <a href="{{ route('admin.categories.index') }}" class="editorial-btn editorial-btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        let isSlugManual = false;

        slugInput.addEventListener('input', function () {
            isSlugManual = slugInput.value.trim().length > 0;
        });

        nameInput.addEventListener('input', function () {
            if (!isSlugManual) {
                slugInput.value = nameInput.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/[\s_-]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }
        });
    });
</script>
@endsection
