@extends('layouts.main')
@section('title','Detail Barang')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container">
  <h1>Detail Barang</h1>

  <table class="table table-bordered">
    <tr><th>ID</th><td>{{ $barang->idbarang }}</td></tr>
    <tr><th>Nama</th><td>{{ $barang->nama }}</td></tr>
    <tr><th>Satuan</th><td>{{ $barang->nama_satuan ?? '-' }}</td></tr>
    <tr><th>Harga</th><td>{{ number_format($barang->harga,0,',','.') }}</td></tr>
    <tr><th>Status</th><td>{{ $barang->status == 1 ? 'Aktif' : 'Tidak Aktif' }}</td></tr>
    <tr><th>Dibuat Oleh</th><td>{{ $barang->username ?? '-' }}</td></tr>
  </table>

  <div class="form-buttons mt-3">
    <a class="btn btn-secondary" href="{{ route('datamaster.barang.index') }}">Kembali</a>
    <a class="btn btn-warning" href="{{ route('datamaster.barang.edit', $barang->idbarang) }}">Edit</a>
  </div>
</div>
@endsection
