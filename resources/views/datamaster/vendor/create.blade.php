@extends('layouts.main')
@section('title','Tambah Vendor')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
  <h1 class="mb-4">Tambah Vendor</h1>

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

  <form action="{{ route('datamaster.vendor.store') }}" method="POST">
    @csrf

    {{-- Nama Vendor --}}
    <div class="mb-3">
      <label for="nama_vendor" class="form-label">Nama Vendor</label>
      <input 
        type="text" 
        name="nama_vendor" 
        id="nama_vendor"
        class="form-control @error('nama_vendor') is-invalid @enderror" 
        value="{{ old('nama_vendor') }}" 
        required 
        maxlength="100"
      >
      @error('nama_vendor')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Badan Hukum --}}
    <div class="mb-3">
      <label for="badan_hukum" class="form-label">Badan Hukum</label>
      <select 
        name="badan_hukum" 
        id="badan_hukum" 
        class="form-control @error('badan_hukum') is-invalid @enderror"
        required
      >
        <option value="">-- Pilih Badan Hukum --</option>
        <option value="B" {{ old('badan_hukum') == 'B' ? 'selected' : '' }}>Badan Usaha</option>
        <option value="P" {{ old('badan_hukum') == 'P' ? 'selected' : '' }}>Perorangan</option>
      </select>
      @error('badan_hukum')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Status --}}
    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select 
        name="status" 
        id="status" 
        class="form-control @error('status') is-invalid @enderror"
        required
      >
        <option value="">-- Pilih Status --</option>
        <option value="A" {{ old('status') == 'A' ? 'selected' : '' }}>Aktif</option>
        <option value="I" {{ old('status') == 'I' ? 'selected' : '' }}>Tidak Aktif</option>
      </select>
      @error('status')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Tombol aksi --}}
    <div class="form-buttons">
      <button type="submit" class="btn btn-success">Simpan</button>
      <a class="btn btn-secondary" href="{{ route('datamaster.vendor.index') }}">Batal</a>
    </div>
  </form>
</div>
@endsection
