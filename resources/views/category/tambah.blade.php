@extends('layouts.master')

@section('content')
<div class="container paddding">
    <h1 class="text-warning my-2">Add Categories</h1>
    @if (session('success'))
     <div class="alert alert-success">
          {{ session('success') }}
     </div>
     @endif

    <form action="{{ route('categories.store') }}" method="post">
        @csrf
        <div class="form-group">
            <label for="name">Category Name</label>
            <input type="text" class="form-control" id="name" name="name">
        </div>

        @error('name')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary">Tambah</button>
    </form>
</div>
@endsection