@extends('layouts.main')
@section('title','Edit User')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
  <h1 class="mb-4">Edit User</h1>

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

  <form action="{{ route('datamaster.user.update', $user->iduser) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- Username --}}
    <div class="mb-3">
      <label for="username" class="form-label">Username</label>
      <input 
        type="text" 
        class="form-control @error('username') is-invalid @enderror" 
        id="username" 
        name="username" 
        value="{{ old('username', $user->username) }}" 
        required
      >
      @error('username')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Password --}}
    <div class="mb-3">
      <label for="password" class="form-label">Password <small>(Kosongkan jika tidak diubah)</small></label>
      <input 
        type="password" 
        class="form-control @error('password') is-invalid @enderror" 
        id="password" 
        name="password"
      >
      @error('password')
        <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Role --}}
    <div class="mb-3">
      <label for="role" class="form-label">Role</label>
      <select 
        class="form-select @error('idrole') is-invalid @enderror" 
        id="role" 
        name="idrole" 
        required
      >
        <option value="">-- Pilih Role --</option>
        @foreach($role as $r)
          <option value="{{ $r->idrole }}" {{ $user->idrole == $r->idrole ? 'selected' : '' }}>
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
      <a href="{{ route('datamaster.user.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>
@endsection
