@extends('layouts.main')

@section('title', 'Detail Penerimaan Barang')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Detail Penerimaan #{{ $penerimaan->idpenerimaan }}</h1>

    <p><strong>Vendor:</strong> {{ $penerimaan->vendor ?? '-' }}</p>
    <p><strong>Tanggal:</strong> {{ $penerimaan->created_at }}</p>
    <p><strong>Status:</strong> {{ ucfirst($penerimaan->status) }}</p>

    @if($penerimaan->status != 'Selesai')
    {{-- Form tambah barang --}}
    <form action="{{ route('transaksi.penerimaan.add_barang', $penerimaan->idpenerimaan) }}" method="POST" class="mb-4">
        @csrf
        <div class="row mb-3">
            <div class="col-md-6 mb-2">
                <label for="idbarang" class="form-label">Pilih Barang</label>
                <select name="idbarang[]" id="idbarang" class="form-control" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barang as $b)
                        <option value="{{ $b->idbarang }}">
                            {{ $b->nama }} (Tersedia: {{ $b->sisa }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-2">
                <label for="jumlah" class="form-label">Jumlah Diterima</label>
                <input type="number" name="jumlah[]" class="form-control" min="1" max="{{ $b->sisa ?? 1 }}" required>
            </div>
        </div>
        <div class="form-buttons">
            <button type="submit" class="btn btn-success">Simpan</button>
        </div>
    </form>
    @endif

    {{-- Tabel barang yang sudah diterima --}}
    <h5 class="mt-4 mb-2">Barang yang Diterima</h5>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah Diterima</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($detail_penerimaan as $d)
                <tr>
                    <td>{{ $d->nama_barang }}</td>
                    <td>{{ $d->jumlah_terima }}</td>
                    <td>{{ number_format($d->harga_satuan_terima, 0, ',', '.') }}</td>
                    <td>{{ number_format($d->sub_total_terima, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada barang diterima</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($penerimaan->status != 'Selesai')
    {{-- Tombol selesai --}}
    <form action="{{ route('transaksi.penerimaan.complete', $penerimaan->idpenerimaan) }}" method="POST" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-primary">Selesai</button>
        
    <a href="{{ route('transaksi.penerimaan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
    </form>
    @endif

@endsection
