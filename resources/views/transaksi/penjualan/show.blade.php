@extends('layouts.main')

@section('title', 'Detail Penjualan #'.$penjualan->idpenjualan)

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Detail Penjualan #{{ $penjualan->idpenjualan }}</h1>

    <p><strong>Kasir:</strong> {{ $penjualan->nama_user }}</p>
    <p><strong>Total:</strong> Rp {{ number_format($penjualan->total_nilai,2,',','.') }}</p>
    <p><strong>Status:</strong> {{ ucfirst($penjualan->status) }}</p>
    <p><strong>Margin:</strong> {{ $penjualan->margin_persen ?? 0 }}%</p>

    @if($penjualan->status == 'Diproses')
    {{-- Form tambah detail barang --}}
    <h4 class="mt-4 mb-3">Tambah Detail Barang</h4>
    <form action="{{ route('transaksi.penjualan.detail.store') }}" method="POST" class="mb-4">
        @csrf
        <input type="hidden" name="idpenjualan" value="{{ $penjualan->idpenjualan }}">

        <div class="mb-3">
            <label for="idbarang" class="form-label">Barang</label>
            <select name="idbarang" id="barang" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $b)
                    <option 
                        value="{{ $b->idbarang }}"
                        data-harga="{{ $b->harga }}"
                        data-stok="{{ $b->stok ?? 0 }}"
                    >
                        {{ $b->nama }} (Rp {{ number_format($b->harga,2) }}) - Stok: {{ $b->stok ?? 0 }}
                    </option>
                @endforeach
            </select>
        </div>

        <input type="hidden" name="harga_satuan" id="harga_satuan" required>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" required>
        </div>

        <div class="form-buttons">
            <button type="submit" class="btn btn-success">Tambah Detail</button>
        </div>
    </form>
    @endif

    {{-- Tabel detail penjualan --}}
    <h4 class="mt-4 mb-2">Detail Penjualan</h4>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Barang</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    @if($penjualan->status == 'Diproses')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($detail as $d)
                <tr>
                    <td>{{ $d->nama_barang }}</td>
                    <td>Rp {{ number_format($d->harga_satuan,2,',','.') }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td>Rp {{ number_format($d->subtotal,2,',','.') }}</td>
                    @if($penjualan->status == 'Diproses')
                    <td>
                        <form action="{{ route('transaksi.penjualan.detail.destroy', $d->iddetail_penjualan) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus detail barang ini?')">Hapus</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $penjualan->status == 'Diproses' ? 5 : 4 }}" class="text-center">Belum ada barang</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('transaksi.penjualan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection

@section('scripts')
<script>
const selectBarang = document.getElementById('barang');
const hargaInput = document.getElementById('harga_satuan');

selectBarang.addEventListener('change', function () {
    hargaInput.value = this.options[this.selectedIndex].dataset.harga;
});

// Set harga awal saat halaman load
window.addEventListener('load', () => {
    if (selectBarang.value) {
        hargaInput.value = selectBarang.options[selectBarang.selectedIndex].dataset.harga;
    }
});
</script>
@endsection
