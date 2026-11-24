@extends('layouts.master')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="mb-6 font-mono text-xs uppercase tracking-wider text-zinc">
        <ol class="flex items-center space-x-2">
            <li><a href="{{ route('home') }}" class="hover:text-ink">Beranda</a></li>
            <li><span>/</span></li>
            <li class="text-ink font-semibold" aria-current="page">{{ $page->title }}</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <header class="border-b-2 border-ink pb-6 mb-8">
        <span class="font-mono text-xs uppercase tracking-widest text-vermilion font-semibold block mb-1">
            Informasi Resmi
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-ink tracking-tight">
            {{ $page->title }}
        </h1>
        <p class="font-mono text-xs text-zinc mt-3">
            Pembaruan terakhir: {{ $page->updated_at->locale('id')->isoFormat('D MMMM Y') }}
        </p>
    </header>

    <!-- Page Content (Editorial Prose) -->
    <article class="article-prose bg-surface p-6 sm:p-10 border border-hairline">
        {!! $page->content !!}
    </article>
</div>
@endsection
