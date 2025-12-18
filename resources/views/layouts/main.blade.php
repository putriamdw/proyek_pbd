<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PBD Project')</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/layouts.css') }}">

    @yield('style')
</head>

<body>
    <aside class="sidebar">
        <h2>PBD Project</h2>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line"></i> Dashboard
        </a>

<div class="sidebar-datamaster">
    @php
        // URL saat ini
        $currentUrl = request()->url();
    @endphp

    <input type="checkbox" id="toggle-datamaster" hidden {{ request()->is('datamaster*') ? 'checked' : '' }}>

    <label for="toggle-datamaster" class="sidebar-link">
            <i class="fa-solid fa-database"></i> Data Master
        </a>
        <i class="fa-solid fa-chevron-down toggle-icon"></i>
    </label>

    <div class="sidebar-submenu">
        <a href="{{ route('datamaster.role.index') }}" class="{{ request()->is('datamaster/role*') ? 'active' : '' }}">Role</a>
        <a href="{{ route('datamaster.user.index') }}" class="{{ request()->is('datamaster/user*') ? 'active' : '' }}">User</a>
        <a href="{{ route('datamaster.satuan.index') }}" class="{{ request()->is('datamaster/satuan*') ? 'active' : '' }}">Satuan</a>
        <a href="{{ route('datamaster.barang.index') }}" class="{{ request()->is('datamaster/barang*') ? 'active' : '' }}">Barang</a>
        <a href="{{ route('datamaster.vendor.index') }}" class="{{ request()->is('datamaster/vendor*') ? 'active' : '' }}">Vendor</a>
        <a href="{{ route('datamaster.margin_penjualan.index') }}" class="{{ request()->is('datamaster/margin_penjualan*') ? 'active' : '' }}">Margin Penjualan</a>
    </div>
</div>

<div class="sidebar-transaksi">
    <input type="checkbox" id="toggle-transaksi" hidden {{ request()->is('transaksi*') ? 'checked' : '' }}>

    <label for="toggle-transaksi" class="sidebar-link">
            <i class="fa-solid fa-receipt"></i> Transaksi
        </a>
        <i class="fa-solid fa-chevron-down toggle-icon"></i>
    </label>

    <div class="sidebar-submenu">
        <a href="{{ route('transaksi.pengadaan.index') }}">Pengadaan</a>
        <a href="{{ route('transaksi.penerimaan.index') }}">Penerimaan</a>
        <a href="{{ route('transaksi.penjualan.index') }}">Penjualan</a>
    </div>
</div>

        <a href="{{ route('kartu_stok.index') }}"
           class="sidebar-link {{ request()->is('kartu-stok*') ? 'active' : '' }}">
            <i class="fa-solid fa-layer-group"></i> Kartu Stok
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </aside>

    <main class="main">
        @yield('content')
    </main>
</body>
</html>
