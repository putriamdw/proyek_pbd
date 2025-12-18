@extends('layouts.main')

@section('title','Data Vendor')

@section('style')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Data Vendor</h1>

    <div class="filter-action-bar">
        <form method="GET" 
              action="{{ route('datamaster.vendor.index') }}" 
              class="filter-form">

            <label>Filter Status:</label>

            <select name="status" onchange="this.form.submit()" class="form-control">
                <option value="aktif"  {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="semua"  {{ request('status') == 'semua' ? 'selected' : '' }}>Semua</option>
            </select>

        </form>

        <div>
        <a href="{{ route('datamaster.vendor.create') }}" class="btn-tambah">+ Tambah Vendor</a>
    </div>
    </div>

    <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped my-table">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Vendor</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($vendor as $i => $v)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $v->nama_vendor }}</td>
                    <td>{{ ucfirst($v->status) }}</td>

                    <td>
                        <a class="btn btn-info btn-sm" 
                           href="{{ route('datamaster.vendor.show', $v->idvendor) }}">Detail</a>

                        <a class="btn btn-warning btn-sm" 
                           href="{{ route('datamaster.vendor.edit', $v->idvendor) }}">Edit</a>

                        <form action="{{ route('datamaster.vendor.destroy', $v->idvendor) }}" 
                              method="POST" 
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Yakin hapus?')" 
                                    class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="4" class="text-center">Data vendor tidak tersedia</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
