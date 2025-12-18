@extends('layouts.main')

@section('title', 'Tambah Pengadaan')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Tambah Pengadaan</h1>

    <form action="{{ route('transaksi.pengadaan.store') }}" method="POST">
        @csrf

        {{-- Tanggal --}}
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>

        {{-- Vendor --}}
        <div class="mb-3">
            <label class="form-label">Vendor</label>
            <select name="idvendor" class="form-control" required>
                <option value="">-- Pilih Vendor --</option>
                @foreach($vendor as $v)
                    <option value="{{ $v->idvendor }}">{{ $v->nama_vendor }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tombol aksi --}}
        <div class="form-buttons">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('transaksi.pengadaan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
