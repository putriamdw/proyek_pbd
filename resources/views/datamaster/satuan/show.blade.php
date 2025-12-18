@extends('layouts.main')
@section('title','Detail Satuan')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
  <h1 class="mb-4">Detail Satuan</h1>

  <div class="card mt-3">
    <div class="card-body">
      <table class="table table-bordered">
        <tbody>
          <tr>
            <th>ID</th>
            <td>{{ $satuan->idsatuan ?? '-' }}</td>
          </tr>
          <tr>
            <th>Nama Satuan</th>
            <td>{{ $satuan->nama_satuan ?? '-' }}</td>
          </tr>
          <tr>
            <th>Status</th>
            <td>{{ isset($satuan->status) ? ($satuan->status == 1 ? 'Aktif' : 'Tidak Aktif') : '-' }}</td>
          </tr>
        </tbody>
      </table>

      <div class="form-buttons mt-3">
        <a class="btn btn-secondary" href="{{ route('datamaster.satuan.index') }}">Kembali</a>
        <a class="btn btn-warning" href="{{ route('datamaster.satuan.edit', $satuan->idsatuan ?? 0) }}">Edit</a>
      </div>
    </div>
  </div>
</div>
@endsection
