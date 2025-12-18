@extends('layouts.main')
@section('title','Tambah Barang')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container">
  <h1 class="mb-4">Tambah Barang</h1>

  <form action="{{ route('datamaster.barang.store') }}" method="POST">
    @csrf

    <div class="mb-3">
      <label for="nama" class="form-label">Nama</label>
      <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" required maxlength="45">
      @error('nama')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label for="idsatuan" class="form-label">Satuan</label>
      <select name="idsatuan" id="idsatuan" class="form-control" required>
        @foreach($satuan as $s)
          <option value="{{ $s->idsatuan }}" {{ old('idsatuan') == $s->idsatuan ? 'selected' : '' }}>
            {{ $s->nama_satuan }}
          </option>
        @endforeach
      </select>
      @error('idsatuan')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label for="harga" class="form-label">Harga</label>
      <input type="number" name="harga" id="harga" class="form-control" value="{{ old('harga') }}" required min="0">
      @error('harga')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select name="status" id="status" class="form-control">
        <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Tidak Aktif</option>
      </select>
      @error('status')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <input type="hidden" name="iduser" value="{{ auth()->id() }}">

    <div class="form-buttons">
      <button type="submit" class="btn btn-success">Simpan</button>
      <a class="btn btn-secondary" href="{{ route('datamaster.barang.index') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
