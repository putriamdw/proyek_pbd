@extends('layouts.main')

@section('title', 'Tambah Penjualan Baru')

@section('style')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Tambah Penjualan Baru</h1>

    {{-- Error session --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form id="penjualanForm" action="{{ route('transaksi.penjualan.store') }}" method="POST">
        @csrf

        {{-- Pilih Kasir --}}
        <div class="mb-3">
            <label for="iduser" class="form-label">Kasir:</label>
            <select name="iduser" id="iduser" class="form-control" required>
                <option value="">-- Pilih Kasir --</option>
                @foreach($users as $u)
                    <option value="{{ $u->iduser }}">{{ $u->username }}</option>
                @endforeach
            </select>
        </div>

        {{-- Pilih Margin --}}
        <div class="mb-3">
            <label for="idmargin_penjualan" class="form-label">Margin:</label>
            <select name="idmargin_penjualan" id="idmargin_penjualan" class="form-control">
                <option value="">-- Pilih Margin --</option>
                @foreach($margin as $m)
                    <option value="{{ $m->idmargin_penjualan }}">{{ $m->persen * 1 }}%</option>
                @endforeach
            </select>
        </div>

        {{-- Tambah Barang --}}
        <div class="mb-3 mt-3">
            <label for="barang" class="form-label">Tambah Barang:</label>
            <select id="barang" class="form-control">
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $b)
                    <option 
                        value="{{ $b->idbarang }}" 
                        data-nama="{{ $b->nama }}"
                        data-harga="{{ $b->harga }}"
                        data-stok="{{ $b->stok ?? 0 }}"
                    >
                        {{ $b->nama }} (Rp {{ number_format($b->harga,2) }}) - Stok: {{ $b->stok ?? 0 }}
                    </option>
                @endforeach
            </select>

        {{-- Keranjang --}}
        <h4 class="mt-4">Keranjang</h4>
        <div class="table-responsive">
            <table class="table table-bordered" id="keranjangTable">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

            <input type="number" id="jumlah" class="form-control mt-1" placeholder="Jumlah" min="1">
        </div>

        <input type="hidden" name="item_data" id="item_data">
        <div class="form-buttons mt-3">
            <button type="button" id="addItem" class="btn btn-primary mt-2">Tambah ke Keranjang</button>
            <button type="submit" class="btn btn-success">Simpan Penjualan</button>
        </div>
    </form>
</div>

{{-- Script keranjang --}}
<script>
let keranjang = [];

function renderKeranjang() {
    const tbody = document.querySelector('#keranjangTable tbody');
    tbody.innerHTML = '';
    keranjang.forEach((item, idx) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${item.nama}</td>
            <td>${item.harga}</td>
            <td>${item.jumlah}</td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="hapusItem(${idx})">Hapus</button></td>
        `;
        tbody.appendChild(tr);
    });
    document.getElementById('item_data').value = JSON.stringify(keranjang);
}

function hapusItem(idx) {
    keranjang.splice(idx, 1);
    renderKeranjang();
}

document.getElementById('addItem').addEventListener('click', () => {
    const select = document.getElementById('barang');
    const jumlah = parseInt(document.getElementById('jumlah').value);
    const option = select.options[select.selectedIndex];

    if (!option.value) return alert('Pilih barang terlebih dahulu');
    if (!jumlah || jumlah < 1) return alert('Jumlah harus minimal 1');

    const stok = parseInt(option.dataset.stok);
    if (jumlah > stok) return alert(`Jumlah melebihi stok tersedia (${stok})`);

    const existIdx = keranjang.findIndex(k => k.idbarang == option.value);
    if (existIdx >= 0) {
        const totalJumlah = keranjang[existIdx].jumlah + jumlah;
        if (totalJumlah > stok) return alert(`Total jumlah di keranjang melebihi stok (${stok})`);
        keranjang[existIdx].jumlah += jumlah;
    } else {
        keranjang.push({
            idbarang: parseInt(option.value),
            nama: option.dataset.nama,
            harga: parseFloat(option.dataset.harga),
            jumlah: jumlah
        });
    }

    renderKeranjang();
    document.getElementById('jumlah').value = '';
    select.selectedIndex = 0;
});

// Validasi sebelum submit
document.getElementById('penjualanForm').addEventListener('submit', function(e){
    if(keranjang.length === 0){
        e.preventDefault();
        alert('Keranjang kosong!');
        return false;
    }
});
</script>
@endsection
