@extends('layouts.main') 

@section('title', 'Data Pengadaan')

@section('style')
<link rel="stylesheet" href="{{ asset('css/index_3.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">📦 Data Pengadaan</h1>

    {{-- Tombol tambah pengadaan --}}
    <div class="tombol-tambah mb-3">
        <a href="{{ route('transaksi.pengadaan.create') }}" class="btn btn-primary">
            + Tambah Pengadaan
        </a>
    </div>

    {{-- Tabel pengadaan --}}
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Vendor</th>
                    <th>Subtotal</th>
                    <th>PPN (10%)</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengadaan as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        {{-- Tanggal --}}
                        <td>{{ $p->timestamp ? \Carbon\Carbon::parse($p->timestamp)->format('d-m-Y') : '-' }}</td>

                        {{-- Vendor --}}
                        <td>{{ $p->vendor ?? '-' }}</td>

                        {{-- Subtotal --}}
                        <td>Rp{{ number_format($p->subtotal_nilai ?? 0, 0, ',', '.') }}</td>

                        {{-- PPN --}}
                        <td>10%</td>

                        {{-- Total --}}
                        <td>Rp{{ number_format($p->total_nilai ?? 0, 0, ',', '.') }}</td>

                        {{-- Status --}}
                        <td>
                            <span class="badge {{ $p->status_text == 'Diproses' ? 'bg-warning' : 'bg-success' }}">
                                {{ $p->status_text }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td>
                            <a href="{{ route('transaksi.pengadaan.show', $p->idpengadaan) }}"
                               class="btn btn-info btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
