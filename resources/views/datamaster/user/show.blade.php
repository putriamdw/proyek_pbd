@extends('layouts.main')
@section('title','Detail User')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
  <h1 class="mb-4">Detail User</h1>

  <table class="table table-striped">
    <tr>
      <th>ID</th>
      <td>{{ $user->iduser }}</td>
    </tr>
    <tr>
      <th>Username</th>
      <td>{{ $user->username }}</td>
    </tr>
    <tr>
      <th>Role</th>
      <td>{{ $user->nama_role ?? '-' }}</td>
    </tr>
  </table>

  <div class="form-buttons mt-3">
    <a href="{{ route('datamaster.user.index') }}" class="btn btn-secondary">Kembali</a>
    <a href="{{ route('datamaster.user.edit', $user->iduser) }}" class="btn btn-warning">Edit</a>
  </div>
</div>
@endsection
