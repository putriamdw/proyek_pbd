@extends('layouts.main')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">

    {{-- Judul halaman --}}
    <h3 class="mb-4">Detail Margin Penjualan</h3>

    {{-- Tabel detail --}}
    <table class="table table-bordered">
        <tr>
            <th>ID Margin</th>
            <td>{{ $margin->idmargin_penjualan }}</td>
        </tr>
        <tr>
            <th>Margin (%)</th>
            <td>{{ $margin->persen }}%</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ $margin->status == 1 ? 'Aktif' : 'Nonaktif' }}</td>
        </tr>
        <tr>
            <th>Kasir</th>
            <td>{{ $margin->kasir ?? '-' }}</td>
        </tr>
        <tr>
            <th>Dibuat Pada</th>
            <td>{{ $margin->created_at ?? '-' }}</td>
        </tr>
        <tr>
            <th>Diperbarui Pada</th>
            <td>{{ $margin->updated_at ?? '-' }}</td>
        </tr>
    </table>
    <br>
    
    {{-- Tombol kembali --}}
    <a href="{{ route('datamaster.margin_penjualan.index') }}" class="btn btn-secondary btn-sm mb-3">← Kembali</a>

    {{-- Tombol edit --}}
    <a href="{{ route('datamaster.margin_penjualan.edit', $margin->idmargin_penjualan) }}" class="btn btn-warning">Edit</a>

</div>
@endsection
