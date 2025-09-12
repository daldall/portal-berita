@extends('layouts.master')

@section('content')
<div class="container paddding">
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <img src="{{ asset('/uploads/' . $news->thumbnail) }}" width="100%" height="500px" alt="{{ $news->title }}">

    <div class="my-3">
        <h1 class="text-primary">{{ $news->title }}</h1>
        <span class="badge badge-primary">
            <a href="/categories/{{ $news->category->id }}" style="text-decoration: none; color: white;">
                {{ $news->category->name }}
            </a>
        </span>

        <hr>
        <p>{{ $news->content }}</p>
        <hr>

        <h3>List Komentar</h3>
        {{-- List Komentar --}}

        @forelse ($news->comments ?? [] as $item)
<div class="media mb-3">
    {{-- Gambar profil --}}
    <img src="{{ asset('/uploads/profile/' . ($item->user?->profile?->photo_profile ?? 'default.png')) }}" 
         class="mr-3 rounded-circle" width="75px" height="75px" 
         alt="{{ $item->user?->name ?? 'User Deleted' }}">

    <div class="media-body">
        {{-- Nama user --}}
        <h5 class="mt-0 text-info">{{ $item->user?->name ?? 'User Deleted' }}</h5>
        <p>{{ $item->content }}</p>

        {{-- Reply form untuk user yang login --}}
        @auth
        <hr>
        <form action="" method="POST">
            @csrf
            <div class="form-group">
                <textarea name="content" placeholder="Isi Komentar" class="form-control" cols="10" rows="5"></textarea>
            </div>
            @error('content')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <input type="submit" class="btn btn-info btn-sm" value="Reply">
        </form>
        @endauth
    </div>
</div>
@empty
<p>Tidak ada komentar</p>
@endforelse



        @auth
        <hr>
        <form action="/comment/{{ $news->id }}" method="POST">
            @csrf
            <div class="form-group">
                <textarea name="content" id="content" placeholder="Isi Komentar" class="form-control" cols="30" rows="10"></textarea>
            </div>
            @error('content')
            <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <input type="submit" class="btn btn-primary btn-lg" value="Kirim">
        </form>
        @endauth

        <hr>
        <a href="/" class="btn btn-lg btn-secondary">Home</a>
    </div>
</div>
@endsection