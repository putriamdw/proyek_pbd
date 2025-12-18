<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // ===================== DASHBOARD =====================
    public function index()
    {
        return view('transaksi.index');
    }

    // ===================== PENGADAAN =====================
    public function pengadaan()
    {
        $data = DB::select("
            SELECT 
                idpengadaan,
                timestamp AS tanggal,
                vendor AS vendor,
                dibuat_oleh AS dibuat_oleh,
                subtotal AS subtotal,
                ppn,
                total AS total,
                CASE WHEN status = 'Diproses' THEN 'Diproses' ELSE 'Selesai' END AS status
            FROM v_pengadaan
            ORDER BY timestamp DESC
        ");

        return view('transaksi.pengadaan.index', compact('data'));
    }

    public function pengadaanCreate()
    {
        // Ambil vendor aktif
        $vendors = DB::select("SELECT idvendor, nama_vendor FROM v_vendor_aktif ORDER BY nama_vendor ASC");
        return view('transaksi.pengadaan.create', compact('vendors'));
    }

    public function pengadaanStore(Request $request)
    {
        $vendorId = $request->input('vendor_id');
        $userId = auth()->id(); // kasir atau user yg login

        DB::statement("CALL sp_create_pengadaan(?, ?)", [$vendorId, $userId]);

        return redirect()->route('transaksi.pengadaan')->with('success', 'Pengadaan berhasil dibuat.');
    }

    public function pengadaanDetail($idpengadaan)
    {
        $pengadaan = DB::selectOne("SELECT * FROM v_pengadaan WHERE idpengadaan = ?", [$idpengadaan]);
        $details = DB::select("
            SELECT dp.iddetail_pengadaan, b.nama AS nama_barang, dp.harga_satuan, dp.jumlah, dp.subtotal
            FROM detail_pengadaan dp
            LEFT JOIN barang b ON dp.idbarang = b.idbarang
            WHERE dp.idpengadaan = ?
        ", [$idpengadaan]);

        // Ambil barang aktif
        $barang = DB::select("SELECT idbarang, nama, harga FROM v_barang_aktif ORDER BY nama ASC");

        return view('transaksi.pengadaan.detail', compact('pengadaan', 'details', 'barang'));
    }

    public function pengadaanAddBarang(Request $request)
    {
        $idpengadaan = $request->input('idpengadaan');
        $idbarang = $request->input('idbarang');
        $jumlah = $request->input('jumlah');
        $harga = $request->input('harga_satuan');

        DB::statement("CALL sp_add_detail_pengadaan(?, ?, ?, ?)", [$idpengadaan, $idbarang, $harga, $jumlah]);

        return redirect()->route('transaksi.pengadaan.detail', $idpengadaan)
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    // ===================== PENERIMAAN =====================
    public function penerimaan()
    {
        $data = DB::select("
            SELECT
                idpenerimaan,
                idpengadaan,
                tanggal_pengadaan,
                nama_vendor AS vendor,
                diterima_oleh AS diterima_oleh,
                tanggal_penerimaan,
                CASE WHEN status = 'Diproses' THEN 'Diproses' ELSE 'Selesai' END AS status
            FROM v_penerimaan
            ORDER BY tanggal_penerimaan DESC
        ");

        return view('transaksi.penerimaan.index', compact('data'));
    }

    public function penerimaanCreate()
    {
        // Vendor yang sudah ada di pengadaan
        $vendors = DB::select("
            SELECT DISTINCT v.idvendor, v.nama_vendor
            FROM pengadaan p
            JOIN vendor v ON p.vendor_idvendor = v.idvendor
            WHERE p.status = 'Diproses'
        ");

        return view('transaksi.penerimaan.create', compact('vendors'));
    }

    public function penerimaanStore(Request $request)
    {
        $idpengadaan = $request->input('pengadaan_id');
        $iduser = auth()->id();

        DB::statement("CALL sp_create_penerimaan(?, ?)", [$idpengadaan, $iduser]);

        return redirect()->route('transaksi.penerimaan')->with('success', 'Penerimaan berhasil dibuat.');
    }

    public function penerimaanDetail($idpenerimaan)
    {
        $penerimaan = DB::selectOne("SELECT * FROM v_penerimaan WHERE idpenerimaan = ?", [$idpenerimaan]);
        $details = DB::select("
            SELECT dp.iddetail_penerimaan, b.nama AS nama_barang, dp.jumlah_terima
            FROM detail_penerimaan dp
            LEFT JOIN barang b ON dp.idbarang = b.idbarang
            WHERE dp.idpenerimaan = ?
        ", [$idpenerimaan]);

        // Ambil barang dari pengadaan yang terkait
        $barang = DB::select("
            SELECT dp.idbarang, b.nama, dp.jumlah - COALESCE(dpr.jumlah_terima, 0) AS sisa
            FROM detail_pengadaan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            LEFT JOIN (
                SELECT idpengadaan, idbarang, SUM(jumlah_terima) AS jumlah_terima
                FROM detail_penerimaan d
                JOIN penerimaan p ON d.idpenerimaan = p.idpenerimaan
                WHERE p.idpengadaan = ?
                GROUP BY idbarang
            ) dpr ON dp.idbarang = dpr.idbarang
            WHERE dp.idpengadaan = ?
        ", [$penerimaan->idpengadaan, $penerimaan->idpengadaan]);

        return view('transaksi.penerimaan.detail', compact('penerimaan', 'details', 'barang'));
    }

    public function penerimaanAddDetail(Request $request)
    {
        $idpenerimaan = $request->input('idpenerimaan');
        $idbarang = $request->input('idbarang');
        $jumlah_terima = $request->input('jumlah');

        DB::statement("CALL sp_add_detail_penerimaan(?, ?, ?)", [$idpenerimaan, $idbarang, $jumlah_terima]);

        return redirect()->route('transaksi.penerimaan.detail', $idpenerimaan)
            ->with('success', 'Barang berhasil diterima.');
    }

    public function penerimaanFinalize($idpenerimaan)
    {
        DB::statement("CALL sp_finalize_penerimaan(?)", [$idpenerimaan]);
        return redirect()->route('transaksi.penerimaan')->with('success', 'Penerimaan selesai.');
    }

    // ===================== PENJUALAN =====================
    public function penjualan()
    {
        $data = DB::select("
            SELECT
                idpenjualan,
                created_at AS tanggal,
                kasir,
                total,
                CASE WHEN status = 'Diproses' THEN 'Diproses' ELSE 'Selesai' END AS status
            FROM v_penjualan
            ORDER BY created_at DESC
        ");

        return view('transaksi.penjualan.index', compact('data'));
    }

    public function penjualanCreate()
    {
        $margin = DB::selectOne("
            SELECT persen, idmargin_penjualan
            FROM v_margin_penjualan_aktif
            ORDER BY created_at DESC
            LIMIT 1
        ");

        return view('transaksi.penjualan.create', compact('margin'));
    }

    public function penjualanStore(Request $request)
    {
        $iduser = auth()->id();
        $idmargin = $request->input('idmargin');

        DB::statement("CALL sp_create_penjualan(?, ?)", [$iduser, $idmargin]);

        return redirect()->route('transaksi.penjualan')->with('success', 'Penjualan berhasil dibuat.');
    }

    public function penjualanDetail($idpenjualan)
    {
        $penjualan = DB::selectOne("SELECT * FROM v_penjualan WHERE idpenjualan = ?", [$idpenjualan]);

        $details = DB::select("
            SELECT dp.iddetail_penjualan, b.nama AS nama_barang, dp.harga_satuan, dp.jumlah, dp.subtotal
            FROM detail_penjualan dp
            LEFT JOIN barang b ON dp.idbarang = b.idbarang
            WHERE dp.idpenjualan = ?
        ", [$idpenjualan]);

        $barang = DB::select("SELECT idbarang, nama, harga FROM v_barang_aktif ORDER BY nama ASC");

        return view('transaksi.penjualan.detail', compact('penjualan', 'details', 'barang'));
    }

    public function penjualanAddDetail(Request $request)
    {
        $idpenjualan = $request->input('idpenjualan');
        $idbarang = $request->input('idbarang');
        $jumlah = $request->input('jumlah');
        $harga_satuan = $request->input('harga_satuan');

        DB::statement("CALL sp_add_detail_penjualan(?, ?, ?, ?)", [$idpenjualan, $idbarang, $harga_satuan, $jumlah]);

        return redirect()->route('transaksi.penjualan.detail', $idpenjualan)
            ->with('success', 'Barang berhasil ditambahkan ke penjualan.');
    }

    public function penjualanFinalize($idpenjualan)
    {
        DB::statement("CALL sp_finalize_penjualan(?)", [$idpenjualan]);
        return redirect()->route('transaksi.penjualan')->with('success', 'Penjualan selesai.');
    }

    // ===================== MARGIN PENJUALAN =====================
    public function marginPenjualan()
    {
        $data = DB::select("
            SELECT m.idmargin_penjualan, m.created_at, m.updated_at, m.persen, 
                   m.status, u.username AS dibuat_oleh, 
                   ROUND((b.harga * (1 + m.persen)),2) AS simulasi_harga_jual
            FROM margin_penjualan m
            LEFT JOIN `user` u ON m.iduser = u.iduser
            LEFT JOIN barang b ON 1=1
            ORDER BY m.status DESC, m.created_at DESC
        ");

        return view('transaksi.margin.index', compact('data'));
    }

    public function marginEdit($idmargin)
    {
        $margin = DB::selectOne("SELECT * FROM margin_penjualan WHERE idmargin_penjualan = ?", [$idmargin]);
        $users = DB::select("SELECT iduser, username FROM `user` ORDER BY username ASC");

        return view('transaksi.margin.edit', compact('margin', 'users'));
    }

    public function marginUpdate(Request $request, $idmargin)
    {
        $persen = $request->input('persen');
        $status = $request->input('status');
        $userId = $request->input('iduser');

        DB::beginTransaction();
        try {
            // Set data lama jadi tidak aktif jika status baru aktif
            if ($status == 1) {
                DB::update("UPDATE margin_penjualan SET status = 0 WHERE status = 1");
            }

            DB::update("UPDATE margin_penjualan SET persen = ?, status = ?, iduser = ?, updated_at = NOW() WHERE idmargin_penjualan = ?", 
                [$persen, $status, $userId, $idmargin]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }

        return redirect()->route('transaksi.margin')->with('success', 'Margin berhasil diperbarui.');
    }
}
