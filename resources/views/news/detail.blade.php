@extends('layouts.master')

@section('content')
<div class="container paddding">
    <div class="row">
        <div class="col-4">
            <img src="{{ asset('/uploads/'.$news->thumbnail) }}"
                 width="100%"
                 alt="thumbnail">
        </div>
        <div class="col-8">
            <h3 class="text-primary">{{ $news->title }}</h3>
            <p>{{ $news->content }}</p>
        </div>
    </div>

    <a href="/news" class="btn btn-secondary btn-block mt-3">
        Kembali
    </a>
</div>
@endsection