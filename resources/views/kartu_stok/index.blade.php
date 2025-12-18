@extends('layouts.main')
@section('title', 'Kartu Stok Barang')

@section('style')
<link rel="stylesheet" href="{{ asset('css/index_2.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">📦 Kartu Stok Barang</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Stok Masuk</th>
                <th>Stok Keluar</th>
                <th>Stok Akhir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kartu_stok as $index => $b)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $b->nama_barang }}</td>
                <td>{{ $b->nama_satuan ?? '-' }}</td>
                <td>{{ number_format($b->stok_masuk ?? 0) }}</td>
                <td>{{ number_format($b->stok_keluar ?? 0) }}</td>
                <td><strong>{{ number_format($b->stok_akhir ?? 0) }}</strong></td>
                <td>
                    <a href="{{ route('kartu_stok.show', $b->idbarang) }}" class="btn btn-info btn-sm">Lihat Riwayat</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Data Kartu Stok Kosong</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
