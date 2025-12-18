@extends('layouts.main')

@section('title', 'Tambah Barang Pengadaan')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Tambah Barang Pengadaan</h1>

    {{-- Form tambah barang --}}
    <form action="{{ route('transaksi.pengadaan.store_detail', $pengadaan->idpengadaan) }}" method="POST">
        @csrf
        <div id="form-tambah-barang">
            <div class="row mb-3 barang-row align-items-end">
                <div class="col-md-4 mb-2">
                    <label class="form-label">Barang</label>
                    <select name="idbarang" class="form-control select-barang" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $b)
                            <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">{{ $b->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control input-jumlah" placeholder="Jumlah" min="1" value="1">
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label">Harga Satuan</label>
                    <input type="number" name="harga" class="form-control input-harga" placeholder="Harga Satuan" readonly>
                </div>
                <div class="col-md-2 mb-2">
                    <div class="form-buttons">
                        <button type="submit" class="btn btn-success w-100">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <a href="{{ route('transaksi.pengadaan.show', $pengadaan->idpengadaan) }}" class="btn btn-secondary mt-3">Kembali</a>
</div>

{{-- Script untuk update harga otomatis --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('.select-barang').addEventListener('change', function() {
        const harga = this.selectedOptions[0]?.dataset.harga || 0;
        this.closest('.barang-row').querySelector('.input-harga').value = harga;
    });
});
</script>
@endsection
