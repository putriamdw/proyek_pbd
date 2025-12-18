@extends('layouts.main')
@section('title', 'Tambah Satuan')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Tambah Satuan</h1>

    {{-- Menampilkan error jika ada --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('datamaster.satuan.store') }}" method="POST">
        @csrf

        {{-- Nama Satuan --}}
        <div class="mb-3">
            <label for="nama_satuan" class="form-label">Nama Satuan</label>
            <input 
                type="text" 
                name="nama_satuan" 
                id="nama_satuan" 
                class="form-control @error('nama_satuan') is-invalid @enderror" 
                value="{{ old('nama_satuan') }}" 
                required
            >
            @error('nama_satuan')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label for="status_satuan" class="form-label">Status</label>
            <select name="status_satuan" id="status_satuan" class="form-control @error('status_satuan') is-invalid @enderror">
                <option value="1" {{ old('status_satuan', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('status_satuan') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
            @error('status_satuan')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol aksi --}}
        <div class="form-buttons">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('datamaster.satuan.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
