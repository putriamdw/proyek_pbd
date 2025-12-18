@extends('layouts.main')

@section('title', 'Tambah Penerimaan Barang')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Tambah Penerimaan Barang</h1>

    <form action="{{ route('transaksi.penerimaan.store') }}" method="POST">
        @csrf

        {{-- Pilih Pengadaan --}}
        <div class="mb-3">
            <label for="id_pengadaan" class="form-label">Pilih Pengadaan</label>
            <select name="id_pengadaan" id="id_pengadaan" class="form-control" required>
                <option value="">-- Pilih No Pengadaan --</option>
                @foreach($pengadaan as $pg)
                    <option value="{{ $pg->idpengadaan }}">
                        #{{ $pg->idpengadaan }} - {{ $pg->vendor }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tombol aksi --}}
        <div class="form-buttons">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('transaksi.penerimaan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
