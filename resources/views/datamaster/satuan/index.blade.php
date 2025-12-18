@extends('layouts.main')
@section('title','Data Satuan')

@section('style')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1>Data Satuan</h1>

    <div class="filter-action-bar">
        <form method="GET" action="{{ route('datamaster.satuan.index') }}" class="filter-form">
            <label>Filter Status:</label>
            <select name="status" onchange="this.form.submit()">
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua</option>
            </select>
        </form>

        <div>
            <a href="{{ route('datamaster.satuan.create') }}" class="btn-tambah">+ Tambah Satuan</a>
        </div>
    </div>

    <table class="my-table mt-2">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Satuan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($satuan as $i => $s)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $s->nama_satuan }}</td>
                <td>
                    @if($s->status == 1)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Tidak Aktif</span>
                    @endif
                </td>
                <td>
                    <a class="btn btn-info btn-sm" href="{{ route('datamaster.satuan.show', $s->idsatuan) }}">Detail</a>
                    <a class="btn btn-warning btn-sm" href="{{ route('datamaster.satuan.edit', $s->idsatuan) }}">Edit</a>
                    <form action="{{ route('datamaster.satuan.destroy', $s->idsatuan) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Data tidak ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
