@extends('layouts.main')

@section('title', 'Daftar Penjualan')

@section('style')
<link rel="stylesheet" href="{{ asset('css/index_3.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Daftar Penjualan</h1>

    
    <div class="tombol-tambah mb-3">
        <a href="{{ route('transaksi.penjualan.create') }}" class="btn btn-primary">
            + Tambah Penjualan
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Tabel penjualan --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Margin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $p)
                <tr>
                    <td>{{ $p->idpenjualan }}</td>
                    <td>{{ $p->nama_user }}</td>
                    <td>Rp {{ number_format($p->total_nilai,2,',','.') }}</td>
                    <td>
                        @if(strtolower($p->status) == 'diproses')
                            <span class="badge bg-warning text-dark">{{ ucfirst($p->status) }}</span>
                        @else
                            <span class="badge bg-success">{{ ucfirst($p->status) }}</span>
                        @endif
                    </td>
                    <td>{{ $p->margin_persen ?? 0 }}%</td>
                    <td>
                        <a href="{{ route('transaksi.penjualan.show', $p->idpenjualan) }}" class="btn btn-info btn-sm">Detail</a>

                        @if($p->status == 'Diproses')
                            <form action="{{ route('transaksi.penjualan.finalize', $p->idpenjualan) }}" method="POST" style="display:inline-block">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Selesaikan</button>
                            </form>
                            <form action="{{ route('transaksi.penjualan.destroy', $p->idpenjualan) }}" method="POST" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data penjualan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
