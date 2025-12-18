@extends('layouts.main')
@section('title', 'Detail Vendor')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Detail Vendor</h1>

    @if($vendor)
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td>{{ $vendor?->idvendor }}</td>
        </tr>
        <tr>
            <th>Nama</th>
            <td>{{ $vendor?->nama_vendor }}</td>
        </tr>
        <tr>
            <th>Badan Hukum</th>
            <td>
                @php
                    $badanHukum = $vendor?->badan_hukum;
                @endphp
                {{ $badanHukum === 'B' ? 'Badan Usaha' : ($badanHukum === 'P' ? 'Perorangan' : '-') }}
            </td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ $vendor?->status == 1 ? 'Aktif' : 'Tidak Aktif' }}</td>
        </tr>
    </table>

    <div class="form-buttons mt-3">
        <a class="btn btn-secondary" href="{{ route('datamaster.vendor.index') }}">Kembali</a>
        <a class="btn btn-warning" href="{{ route('datamaster.vendor.edit', $vendor?->idvendor) }}">Edit</a>
    </div>
    @else
    <div class="alert alert-danger">
        Vendor tidak ditemukan.
    </div>
    <a class="btn btn-secondary" href="{{ route('datamaster.vendor.index') }}">Kembali</a>
    @endif
</div>
@endsection
