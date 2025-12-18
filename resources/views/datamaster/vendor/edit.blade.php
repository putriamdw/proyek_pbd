@extends('layouts.main')
@section('title','Edit Vendor')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
  <h1 class="mb-4">Edit Vendor</h1>

  <form action="{{ route('datamaster.vendor.update', $vendor->idvendor) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- Nama Vendor --}}
    <div class="mb-3">
      <label for="nama_vendor" class="form-label">Nama Vendor</label>
      <input 
        type="text" 
        name="nama_vendor" 
        id="nama_vendor"
        class="form-control @error('nama_vendor') is-invalid @enderror" 
        value="{{ old('nama_vendor', $vendor->nama_vendor) }}" 
        required>
      @error('nama_vendor')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Badan Hukum --}}
    <div class="mb-3">
      <label for="badan_hukum" class="form-label">Badan Hukum</label>
      <select name="badan_hukum" id="badan_hukum" class="form-control">
        <option value="B" {{ old('badan_hukum', $vendor->badan_hukum)=='B' ? 'selected' : '' }}>Badan Usaha</option>
        <option value="P" {{ old('badan_hukum', $vendor->badan_hukum)=='P' ? 'selected' : '' }}>Perorangan</option>
      </select>
    </div>

    {{-- Status --}}
    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select name="status" id="status" class="form-control">
        <option value="1" {{ old('status', $vendor->status)=='1' ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ old('status', $vendor->status)=='0' ? 'selected' : '' }}>Tidak Aktif</option>
      </select>
    </div>

    {{-- Tombol aksi --}}
    <div class="form-buttons">
      <button type="submit" class="btn btn-warning">Update</button>
      <a class="btn btn-secondary" href="{{ route('datamaster.vendor.index') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
