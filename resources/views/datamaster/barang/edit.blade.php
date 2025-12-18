@extends('layouts.main')
@section('title','Edit Barang')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
  <h1>Edit Barang</h1>

  <form action="{{ route('datamaster.barang.update', $barang->idbarang) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input name="nama" type="text" class="form-control" value="{{ old('nama', $barang->nama) }}" required>
      @error('nama')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Satuan</label>
      <select name="idsatuan" class="form-control" required>
        @foreach($satuan as $s)
          <option value="{{ $s->idsatuan }}" {{ old('idsatuan', $barang->idsatuan) == $s->idsatuan ? 'selected' : '' }}>
            {{ $s->nama_satuan }}
          </option>
        @endforeach
      </select>
      @error('idsatuan')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Harga</label>
      <input name="harga" type="number" class="form-control" value="{{ old('harga', $barang->harga) }}" required>
      @error('harga')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-control" required>
        <option value="1" {{ old('status', $barang->status) == 1 ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ old('status', $barang->status) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
      </select>
      @error('status')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <input type="hidden" name="iduser" value="{{ auth()->id() }}">

    <div class="form-buttons">
      <button type="submit" class="btn btn-success">Update</button>
      <a class="btn btn-secondary" href="{{ route('datamaster.barang.index') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
