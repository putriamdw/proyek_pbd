@extends('layouts.main')

@section('title', 'Tambah Role')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Tambah Role</h1>

    {{-- Menampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('datamaster.role.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_role" class="form-label">Nama Role</label>
            <input 
                type="text" 
                name="nama_role" 
                id="nama_role" 
                class="form-control @error('nama_role') is-invalid @enderror" 
                value="{{ old('nama_role') }}" 
                required
            >
            @error('nama_role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-buttons">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a class="btn btn-secondary" href="{{ route('datamaster.role.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
