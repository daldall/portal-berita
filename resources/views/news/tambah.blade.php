@extends('layouts.master')

@section('content')
<div class="container paddding">
    <h1 class="text-primary my-2">Add News</h1>

    <form action="{{ route('news.store') }}" method="post" enctype="multipart/form-data">
        @csrf

        {{-- Title --}}
        <div class="form-group">
            <label for="title">Title</label>
            <input 
                type="text" 
                class="form-control" 
                id="title"
                name="title"
                value="{{ old('title') }}">
        </div>
        @error('title')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        {{-- Content --}}
        <div class="form-group">
            <label for="content">Content</label>
            <textarea 
                name="content" 
                id="content" 
                class="form-control" 
                cols="30" 
                rows="10">{{ old('content') }}</textarea>
        </div>
        @error('content')
            <d1iv class="alert alert-danger">{{ $message }}</d1iv>
        @enderror

        {{-- Category --}}
        <div class="form-group">
            <label for="category_id">Category</label>
            <select 
                name="category_id" 
                id="category_id" 
                class="form-control">
                <option value="">Select a Category</option>
                @forelse ($categories as $item)
                    <option value="{{ $item->id }}" {{ old('category_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @empty
                    <option value="">No Categories</option>
                @endforelse
            </select>
        </div>
        @error('category_id')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        {{-- Thumbnail --}}
        <div class="form-group">
            <label for="thumbnail">Thumbnail</label>
            <input 
                type="file" 
                class="form-control" 
                id="thumbnail" 
                name="thumbnail">
        </div>
        @error('thumbnail')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        {{-- Submit Button --}}
        <button type="submit" class="btn btn-primary">Tambah</button>
    </form>
</div>
@endsection
