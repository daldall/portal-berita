@extends('layouts.admin')

@section('title', 'Sunting Kategori: ' . $category->name)

@section('content')
<div class="max-w-xl">
    <div class="pb-6 mb-6 border-b-2 border-ink">
        <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
            Penyuntingan Taksonomi
        </span>
        <h1 class="font-serif text-3xl font-bold text-ink">
            Sunting Rubrik: {{ $category->name }}
        </h1>
    </div>

    <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Nama Kategori *
            </label>
            <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required
                   class="editorial-input font-serif text-lg font-bold">
        </div>

        <div>
            <label for="slug" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Slug URL
            </label>
            <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug) }}"
                   class="editorial-input font-mono text-xs">
        </div>

        <div>
            <label for="description" class="block font-mono text-xs uppercase tracking-wider text-ink font-semibold mb-1">
                Deskripsi Rubrik
            </label>
            <textarea id="description" name="description" rows="3"
                      class="editorial-textarea text-sm">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="pt-4 flex items-center space-x-3">
            <button type="submit" class="editorial-btn editorial-btn-primary">
                Perbarui Kategori
            </button>
            <a href="{{ route('admin.categories.index') }}" class="editorial-btn editorial-btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
