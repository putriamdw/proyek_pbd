<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class DashboardController extends Controller
{
    public function index()
    {
        // Helper: cek apakah view ada, kalau tidak pakai tabel aslinya
        $resolveTable = function ($view, $table) {
            try {
                DB::select("SELECT 1 FROM {$view} LIMIT 1");
                return $view;
            } catch (QueryException $e) {
                return $table;
            }
        };

        // List view → table fallback
        $tables = [
            'role'     => $resolveTable('v_role', 'role'),
            'user'     => $resolveTable('v_user', 'user'),
            'satuan'   => $resolveTable('v_satuan', 'satuan'),
            'barang'   => $resolveTable('v_barang', 'barang'),
            'vendor'   => $resolveTable('v_vendor', 'vendor'),
            'margin'   => $resolveTable('v_margin_penjualan', 'margin_penjualan'),

            'satuanAktif' => $resolveTable('v_satuan_aktif', 'satuan'),
            'barangAktif' => $resolveTable('v_barang_aktif', 'barang'),
            'vendorAktif' => $resolveTable('v_vendor_aktif', 'vendor'),
            'marginAktif' => $resolveTable('v_margin_penjualan_aktif', 'margin_penjualan'),
        ];

        // Helper hitung data
        $countAll = fn ($table) => DB::selectOne("SELECT COUNT(*) AS total FROM {$table}")->total;
        $countActive = fn ($table) => DB::selectOne("SELECT COUNT(*) AS total FROM {$table} WHERE status = 1")->total;

        // Hitung data
        $roleCount        = $countAll($tables['role']);
        $userCount        = $countAll($tables['user']);
        $satuanSemuaCount = $countAll($tables['satuan']);
        $barangSemuaCount = $countAll($tables['barang']);
        $vendorSemuaCount = $countAll($tables['vendor']);
        $marginSemuaCount = $countAll($tables['margin']);

        // Hitung aktif
        $satuanAktifCount = $countActive($tables['satuanAktif']);
        $barangAktifCount = $countActive($tables['barangAktif']);
        $vendorAktifCount = $countActive($tables['vendorAktif']);
        $marginAktifCount = $countActive($tables['marginAktif']);

        // Transaksi
        $pengadaanCount  = DB::selectOne("SELECT COUNT(*) AS total FROM v_pengadaan")->total;
        $penerimaanCount = DB::selectOne("SELECT COUNT(*) AS total FROM v_penerimaan")->total;
        $penjualanCount  = DB::selectOne("SELECT COUNT(*) AS total FROM v_penjualan")->total;

        // Stok distinct barang
        $stokCount = DB::selectOne("SELECT COUNT(DISTINCT idbarang) AS total FROM kartu_stok")->total;

        // Latest aktivitas
        $latestActivities = DB::select("
            SELECT idkartu_stok, idbarang, masuk, keluar, sisa, jenis_transaksi, created_at,
                   CONCAT('Transaksi ', jenis_transaksi) AS keterangan
            FROM kartu_stok
            ORDER BY idkartu_stok DESC
            LIMIT 5
        ");

        return view('layouts.dashboard', compact(
            'roleCount',
            'userCount',
            'satuanSemuaCount',
            'barangSemuaCount',
            'vendorSemuaCount',
            'marginSemuaCount',

            'satuanAktifCount',
            'barangAktifCount',
            'vendorAktifCount',
            'marginAktifCount',

            'pengadaanCount',
            'penerimaanCount',
            'penjualanCount',
            'stokCount',
            'latestActivities'
        ));
    }
}
