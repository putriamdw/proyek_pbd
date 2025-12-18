@extends('layouts.main')

@section('title', 'Detail Pengadaan')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Detail Pengadaan #{{ $pengadaan->idpengadaan }}</h1>

    {{-- Pesan sukses / error --}}
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="mb-3">
        <p><strong>Vendor:</strong> {{ $pengadaan->vendor }}</p>
        <p><strong>Dibuat oleh:</strong> {{ $pengadaan->dibuat_oleh ?? '-' }}</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($pengadaan->timestamp)->format('d-m-Y') }}</p>
        <p><strong>Status:</strong> {{ ucfirst($pengadaan->status_text) }}</p>
        <p><strong>PPN:</strong> 10%</p>
        <p><strong>Total:</strong> Rp<span id="total">{{ number_format($pengadaan->total_nilai,0,',','.') }}</span></p>
    </div>

    {{-- Tombol tambah barang --}}
    <div class="mb-3">
        <a href="{{ route('transaksi.pengadaan.add_barang', $pengadaan->idpengadaan) }}" class="btn btn-primary">
            + Tambah Barang Pengadaan
        </a>
    </div>

    {{-- Tabel detail barang --}}
    <div class="table-responsive">
        <table class="table table-bordered" id="tabel-detail-barang">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($detail as $d)
                <tr data-subtotal="{{ $d->subtotal }}">
                    <td>{{ $d->nama_barang }}</td>
                    <td>Rp{{ number_format($d->harga_satuan,0,',','.') }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td class="td-subtotal">Rp{{ number_format($d->subtotal,0,',','.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada barang</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('transaksi.pengadaan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto fill harga saat pilih barang
    document.querySelectorAll('.select-barang').forEach(sel => {
        sel.addEventListener('change', function() {
            const harga = this.selectedOptions[0]?.dataset.harga || 0;
            this.closest('.barang-row').querySelector('.input-harga').value = harga;
        });
    });

    function updateTotals() {
        const tabel = document.getElementById('tabel-detail-barang').querySelector('tbody');
        let subtotal = 0;
        tabel.querySelectorAll('tr').forEach(row => {
            const s = parseInt(row.dataset.subtotal || row.querySelector('.td-subtotal')?.innerText.replace(/\D/g,'') || 0);
            subtotal += s;
        });
        const ppn = Math.round(subtotal * 0.1);
        const total = subtotal + ppn;
        // Bisa tambahkan elemen subtotal/ppn jika ingin ditampilkan
        document.getElementById('total').innerText = total.toLocaleString('id-ID');
    }

    updateTotals();
});
</script>
@endsection
