@extends('layouts.main')
@section('title','Data Barang')

@section('style')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="container">
  <h1>Data Barang</h1>

  <div class="filter-action-bar">
    <form method="GET" action="{{ route('datamaster.barang.index') }}" class="filter-form">
        <label>Filter Status:</label>
        <select name="status" onchange="this.form.submit()">
            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua</option>
        </select>
    </form>

    <div>
        <a href="{{ route('datamaster.barang.create') }}" class="btn-tambah">+ Tambah Barang</a>
    </div>
  </div>

  <table class="my-table">
    <thead>
      <tr>
        <th>No</th>
        <th>ID</th>
        <th>Nama</th>
        <th>Satuan</th>
        <th>Harga</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($barang as $i => $b)
      <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $b->idbarang }}</td>
        <td>{{ $b->nama }}</td>
        <td>{{ $b->nama_satuan ?? '-' }}</td>
        <td>{{ number_format($b->harga,0,',','.') }}</td>
        <td>
            {{ $b->status == 1 ? 'Aktif' : 'Tidak Aktif' }}
        </td>
        <td>
          <a class="btn btn-info" href="{{ route('datamaster.barang.store', $b->idbarang) }}">Detail</a>
          <a class="btn btn-warning" href="{{ route('datamaster.barang.edit', $b->idbarang) }}">Edit</a>
          <form action="{{ route('datamaster.barang.destroy', $b->idbarang) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td class="text-center" colspan="7">Data tidak ditemukan</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
