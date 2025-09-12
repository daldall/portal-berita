@extends('layouts.master')

@section('content')
<div class="container paddding">
    <h1 class="my-3">{{ isset($role) ? 'Edit Role ' . $role->name : 'Edit Role' }}</h1>

    <form action="{{ isset($role) ? route('roles.update', $role->id) : route('roles.store') }}" method="POST">
        @csrf
        @if(isset($role))
            @method('PUT')
        @endif

        @if(!isset($role))
        <div class="form-group">
            <label>Pilih User</label>
            <select name="user_id" class="form-control" required>
                @foreach(\App\Models\User::all() as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
        </div>
        @endif

        <div class="form-group">
            <label>Pilih Role</label>
            <select name="role" class="form-control" required>
                @foreach(['member','editor','admin'] as $r)
                    <option value="{{ $r }}" {{ (isset($role) && $role->role == $r) ? 'selected' : '' }}>
                        {{ ucfirst($r) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">{{ isset($role) ? 'Update' : 'Simpan' }}</button>
        <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
