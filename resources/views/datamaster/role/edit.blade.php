@extends('layouts.main')

@section('title','Edit Role')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Edit Role</h1>

    <form action="{{ route('datamaster.role.update', $role->idrole) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nama Role --}}
        <div class="mb-3">
            <label for="nama_role" class="form-label">Nama Role</label>
            <input 
                type="text" 
                name="nama_role" 
                id="nama_role" 
                class="form-control @error('nama_role') is-invalid @enderror" 
                value="{{ old('nama_role', $role->nama_role) }}" 
                required
            >
            @error('nama_role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol aksi --}}
        <div class="form-buttons">
            <button type="submit" class="btn btn-warning">Update</button>
            <a class="btn btn-secondary" href="{{ route('datamaster.role.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
