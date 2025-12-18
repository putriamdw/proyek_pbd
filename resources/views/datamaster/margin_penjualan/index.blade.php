@extends('layouts.main')
@section('title','Data Margin Penjualan')

@section('style')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1>Data Margin Penjualan</h1>

    <div class="filter-action-bar">
        <!-- Filter Status -->
        <form method="GET" action="{{ route('datamaster.margin_penjualan.index') }}" class="filter-form">
            <label>Filter Status:</label>
            <select name="show_all" onchange="this.form.submit()">
                <option value="0" {{ !$show_all ? 'selected' : '' }}>Aktif</option>
                <option value="1" {{ $show_all ? 'selected' : '' }}>Semua</option>
            </select>
        </form>

        <div>
            <a href="{{ route('datamaster.margin_penjualan.create') }}" class="btn-tambah">
                + Tambah Margin
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="my-table mt-2">
        <thead>
            <tr>
                <th>No</th>
                <th>Margin (%)</th>
                <th>Kasir</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($margins as $i => $m)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $m->persen }}%</td>
                <td>{{ $m->kasir ?? '-' }}</td>
                <td>
                    {{ $m->status == 1 ? 'Aktif' : 'Nonaktif' }}
                </td>
                <td>
                    <a class="btn btn-info" href="{{ route('datamaster.margin_penjualan.show', $m->idmargin_penjualan) }}">Detail</a>
                    <form action="{{ route('datamaster.margin_penjualan.destroy', $m->idmargin_penjualan) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td class="text-center" colspan="5">Data tidak ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
