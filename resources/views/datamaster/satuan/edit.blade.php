@extends('layouts.main')
@section('title','Edit Satuan')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Edit Satuan</h1>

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

    <form action="{{ route('datamaster.satuan.update', $satuan->idsatuan) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nama Satuan --}}
        <div class="mb-3">
            <label for="nama_satuan" class="form-label">Nama Satuan</label>
            <input 
                type="text" 
                name="nama_satuan" 
                id="nama_satuan" 
                class="form-control @error('nama_satuan') is-invalid @enderror" 
                value="{{ old('nama_satuan', $satuan->nama_satuan) }}" 
                required
            >
            @error('nama_satuan')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="1" {{ (old('status', $satuan->status) == 1) ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ (old('status', $satuan->status) == 0) ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        {{-- Tombol aksi --}}
        <div class="form-buttons">
            <button type="submit" class="btn btn-warning">Update</button>
            <a class="btn btn-secondary" href="{{ route('datamaster.satuan.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
