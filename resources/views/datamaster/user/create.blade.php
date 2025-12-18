@extends('layouts.main')
@section('title','Tambah User')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
  <h1 class="mb-4">Tambah User</h1>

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

  <form action="{{ route('datamaster.user.store') }}" method="POST">
    @csrf

    {{-- Username --}}
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input 
        name="username" 
        class="form-control @error('username') is-invalid @enderror" 
        value="{{ old('username') }}" 
        required
      >
      @error('username')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Password --}}
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input 
        name="password" 
        type="password" 
        class="form-control @error('password') is-invalid @enderror" 
        required
      >
      @error('password')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Role --}}
    <div class="mb-3">
      <label class="form-label">Role</label>
      <select name="idrole" class="form-select @error('idrole') is-invalid @enderror" required>
        <option value="">-- Pilih Role --</option>
        @php
            // Ambil data role dari view v_role via query raw Laravel
            $roles = DB::select('SELECT * FROM v_role');
        @endphp
        @foreach($roles as $r)
          <option value="{{ $r->idrole }}" {{ old('idrole') == $r->idrole ? 'selected' : '' }}>
            {{ $r->nama_role }}
          </option>
        @endforeach
      </select>
      @error('idrole')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Tombol aksi --}}
    <div class="form-buttons">
      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="{{ route('datamaster.user.index') }}" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>
@endsection
