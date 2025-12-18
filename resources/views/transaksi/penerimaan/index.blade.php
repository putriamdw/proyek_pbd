@extends('layouts.main')

@section('title', 'Data Penerimaan Barang')

@section('style')
<link rel="stylesheet" href="{{ asset('css/index_3.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">📥 Data Penerimaan Barang</h1>

    {{-- Tombol tambah penerimaan --}}
    <div class="tombol-tambah mb-3">
        <a href="{{ route('transaksi.penerimaan.create') }}" class="btn btn-primary">
            + Tambah Penerimaan
        </a>
    </div>

    {{-- Tabel penerimaan --}}
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>ID Pengadaan</th>
                    <th>Vendor</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penerimaan as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->tanggal_penerimaan ? \Carbon\Carbon::parse($p->tanggal_penerimaan)->format('d-m-Y H:i') : '-' }}</td>
                        <td>{{ $p->idpengadaan ?? '-' }}</td>
                        <td>{{ $p->nama_vendor ?? '-' }}</td>
                        <td>
                            @if(strtolower($p->status) == 'selesai')
                                <span class="badge bg-success">{{ ucfirst($p->status) }}</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ ucfirst($p->status) }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('transaksi.penerimaan.show', $p->idpenerimaan) }}" class="btn btn-info btn-sm">Detail</a>

                            <form action="{{ route('transaksi.penerimaan.destroy', $p->idpenerimaan) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Data penerimaan kosong</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
