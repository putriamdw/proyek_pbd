@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-wrapper">
<link rel="stylesheet" href="{{ asset('css/layouts.css') }}"><link rel="stylesheet" href="{{ asset('css/layout.css') }}">

    <!-- HEADER -->
    <header class="dashboard-header text-center mb-5">
        <h1>👋 Hai! Selamat Datang Kembali</h1>
        <p>Senang melihatmu lagi. Berikut ringkasan data dan aktivitas sistem.</p>
    </header>

    <!-- STATISTIC CARDS -->
    <section class="stat-section d-flex flex-wrap justify-content-center gap-3">

        {{-- DATA MASTER --}}
        <a href="{{ route('datamaster.role.index') }}" class="stat-card card-role">
            <div class="icon"><i class="fa-solid fa-user-shield"></i></div>
            <div class="info">
                <h3>Role</h3>
                <p>{{ $roleCount }}</p>
            </div>
        </a>

        <a href="{{ route('datamaster.user.index') }}" class="stat-card card-user">
            <div class="icon"><i class="fa-solid fa-users"></i></div>
            <div class="info">
                <h3>User</h3>
                <p>{{ $userCount }}</p>
            </div>
        </a>

        <a href="{{ route('datamaster.satuan.index') }}" class="stat-card card-satuan">
            <div class="icon"><i class="fa-solid fa-weight-scale"></i></div>
            <div class="info">
                <h3>Satuan</h3>
                <p>{{ $satuanSemuaCount }}</p>
            </div>
        </a>

        <a href="{{ route('datamaster.barang.index') }}" class="stat-card card-barang">
            <div class="icon"><i class="fa-solid fa-boxes-stacked"></i></div>
            <div class="info">
                <h3>Barang</h3>
                <p>{{ $barangSemuaCount }}</p>
            </div>
        </a>

        <a href="{{ route('datamaster.vendor.index') }}" class="stat-card card-vendor">
            <div class="icon"><i class="fa-solid fa-building"></i></div>
            <div class="info">
                <h3>Vendor</h3>
                <p>{{ $vendorSemuaCount }}</p>
            </div>
        </a>

        <a href="{{ route('datamaster.margin_penjualan.index') }}" class="stat-card card-margin_penjualan">
            <div class="icon"><i class="fa-solid fa-percent"></i></div>
            <div class="info">
                <h3>Margin Penjualan</h3>
                <p>{{ $marginSemuaCount }}</p>
            </div>
        </a>

        {{-- TRANSAKSI --}}
        <a href="{{ route('transaksi.pengadaan.index') }}" class="stat-card card-pengadaan">
            <div class="icon"><i class="fa-solid fa-cart-flatbed"></i></div>
            <div class="info">
                <h3>Pengadaan</h3>
                <p>{{ $pengadaanCount }}</p>
            </div>
        </a>

        <a href="{{ route('transaksi.penerimaan.index') }}" class="stat-card card-penerimaan">
            <div class="icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="info">
                <h3>Penerimaan</h3>
                <p>{{ $penerimaanCount }}</p>
            </div>
        </a>

        <a href="{{ route('transaksi.penjualan.index') }}" class="stat-card card-penjualan">
            <div class="icon"><i class="fa-solid fa-cash-register"></i></div>
            <div class="info">
                <h3>Penjualan</h3>
                <p>{{ $penjualanCount }}</p>
            </div>
        </a>

        <a href="{{ route('kartu_stok.index') }}" class="stat-card card-stok">
            <div class="icon"><i class="fa-solid fa-layer-group"></i></div>
            <div class="info">
                <h3>Kartu Stok</h3>
                <p>{{ $stokCount }}</p>
            </div>
        </a>

    </section>

    <!-- AKTIVITAS TERKINI -->
    <section class="activity-section mt-5">
        <h2>📊 Aktivitas Terbaru</h2>

        @if(count($latestActivities) === 0)
    <div class="activity-box text-center p-4 text-muted">
        <p>Belum ada aktivitas terbaru. Mulailah dengan membuat transaksi baru!</p>
    </div>
@else
    <ul class="list-group">
        @foreach($latestActivities as $activity)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>{{ $activity->keterangan }}</span>
                <small class="text-muted">{{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</small>
            </li>
        @endforeach
    </ul>
@endif

    </section>
</div>
@endsection
