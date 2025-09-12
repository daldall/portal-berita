@extends('layouts.master')

@section('content')
<div class="container paddding">
    <h1 class="text-dark my-3">Categories</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('message'))
        <div class="alert alert-warning">
            {{ session('message') }}
        </div>
    @endif

    @if(session('hapus'))
        <div class="alert alert-danger">
            {{ session('hapus') }}
        </div>
    @endif

    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">
    <i class="fa fa-plus"></i>
</a>


    <table class="table table-bordered">
        <thead class="thead-dark bg bg-dark">
            <tr>
                <th scope="col">No</th>
                <th scope="col">Name</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $key => $item)
                <tr>
                    <th scope="row">{{ $key + 1 }}</th>
                    <td>{{ $item->name }}</td>
                    <td>
                        <form action="/categories/{{ $item->id }}" method="POST" style="display:inline;">
                            <a href="/categories/{{ $item->id }}/edit" class="btn btn-info btn-am bg-warning">
                                <i class="fa fa-pencil"></i>
                            </a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-am">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Tidak ada Data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
