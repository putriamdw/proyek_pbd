<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index()
    {
        // Ambil ringkasan stok (SP)
        $kartu_stok = DB::select("CALL sp_kartu_stok_ringkasan()");

        return view('kartu_stok.index', compact('kartu_stok'));
    }

    public function show($idbarang)
    {
        // Ambil data barang
        $barang = DB::selectOne("
            SELECT b.*, s.nama_satuan
            FROM barang b
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE b.idbarang = ?
        ", [$idbarang]);

        // Ambil riwayat (SP)
        $mutasi = DB::select("CALL sp_kartu_stok_riwayat(?)", [$idbarang]);

        return view('kartu_stok.show', compact('barang', 'mutasi'));
    }
}
