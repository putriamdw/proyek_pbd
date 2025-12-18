@extends('layouts.main')
@section('title', 'Riwayat Kartu Stok')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">📜 Riwayat Kartu Stok: {{ $barang->nama ?? 'Tidak Ditemukan' }}</h1>
    <p><strong>Satuan:</strong> {{ $barang->nama_satuan ?? '-' }}</p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mutasi as $m)
            <tr>
                <td>{{ \Carbon\Carbon::parse($m->tanggal)->format('d-m-Y H:i') }}</td>
                <td>{{ number_format($m->masuk ?? 0) }}</td>
                <td>{{ number_format($m->keluar ?? 0) }}</td>
                <td>{{ number_format($m->stok_akhir ?? 0) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada mutasi barang</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="form-buttons mt-3">
        <a href="{{ route('kartu_stok.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
