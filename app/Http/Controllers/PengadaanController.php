<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaan = DB::select("
    SELECT 
        p.idpengadaan,
        p.timestamp,
        v.nama_vendor AS vendor,
        u.name AS dibuat_oleh,
        p.status,
        COALESCE((SELECT SUM(dp.subtotal) FROM detail_pengadaan dp WHERE dp.idpengadaan = p.idpengadaan),0) AS subtotal_nilai,
        ROUND(COALESCE((SELECT SUM(dp.subtotal) FROM detail_pengadaan dp WHERE dp.idpengadaan = p.idpengadaan),0)*0.10,2) AS ppn,
        ROUND(COALESCE((SELECT SUM(dp.subtotal) FROM detail_pengadaan dp WHERE dp.idpengadaan = p.idpengadaan),0)*1.10,2) AS total_nilai,
        p.status AS status_text
    FROM pengadaan p
    LEFT JOIN vendor v ON p.vendor_idvendor = v.idvendor
    LEFT JOIN users u ON p.user_iduser = u.id
    ORDER BY p.timestamp DESC
");

        return view('transaksi.pengadaan.index', compact('pengadaan'));
    }

    public function create()
    {
        $vendor = DB::select("SELECT * FROM vendor WHERE status = 1 ORDER BY nama_vendor");
        return view('transaksi.pengadaan.create', compact('vendor'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idvendor' => 'required|integer',
            'tanggal' => 'nullable|date',
        ]);

        $tanggal = $request->tanggal ?? date('Y-m-d H:i:s');
        $userId = Auth::check() ? Auth::id() : 1;

        DB::insert("
            INSERT INTO pengadaan 
            (timestamp, vendor_idvendor, user_iduser, subtotal_nilai, ppn, total_nilai, status)
            VALUES (?, ?, ?, 0, 0, 0, 'Diproses')
        ", [$tanggal, $request->idvendor, $userId]);

        $idpengadaan = DB::getPdo()->lastInsertId();
        return redirect()->route('transaksi.pengadaan.show', $idpengadaan)
            ->with('success', 'Pengadaan berhasil dibuat. Silakan tambah barang.');
    }

    public function show($id)
    {
        $pengadaan = DB::selectOne("
            SELECT 
                p.idpengadaan,
                p.timestamp,
                v.nama_vendor AS vendor,
                u.name AS dibuat_oleh,
                p.status,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai,
                CASE WHEN p.status='Diproses' THEN 'Diproses' ELSE 'Selesai' END AS status_text
            FROM pengadaan p
            LEFT JOIN vendor v ON p.vendor_idvendor = v.idvendor
            LEFT JOIN users u ON p.user_iduser = u.id
            WHERE p.idpengadaan = ?
        ", [$id]);

        if (!$pengadaan) {
            return redirect()->route('transaksi.pengadaan.index')->withErrors('Pengadaan tidak ditemukan');
        }

        $detail = DB::select("
            SELECT dp.iddetail_pengadaan, dp.idbarang, b.nama AS nama_barang, dp.jumlah, dp.harga_satuan, dp.subtotal
            FROM detail_pengadaan dp
            LEFT JOIN barang b ON dp.idbarang = b.idbarang
            WHERE dp.idpengadaan = ?
        ", [$id]);

        return view('transaksi.pengadaan.show', compact('pengadaan', 'detail'));
    }

    public function showAddBarangForm($id)
    {
        $pengadaan = DB::selectOne("SELECT * FROM pengadaan WHERE idpengadaan = ?", [$id]);
        $barang = DB::select("SELECT * FROM barang WHERE status = 1 ORDER BY nama");

        if (!$pengadaan) {
            return redirect()->route('transaksi.pengadaan.index')->withErrors('Pengadaan tidak ditemukan');
        }

        return view('transaksi.pengadaan.add_barang', compact('pengadaan', 'barang'));
    }

    public function addDetail(Request $request, $idpengadaan)
    {
        $request->validate([
            'idbarang' => 'required|integer',
            'jumlah'   => 'required|integer|min:1',
            'harga'    => 'required|numeric|min:1'
        ]);

        DB::transaction(function() use ($idpengadaan, $request) {
            $subtotal = $request->jumlah * $request->harga;

            DB::insert("
                INSERT INTO detail_pengadaan 
                (idpengadaan, idbarang, jumlah, harga_satuan, subtotal)
                VALUES (?, ?, ?, ?, ?)
            ", [$idpengadaan, $request->idbarang, $request->jumlah, $request->harga, $subtotal]);

            $newSubtotal = DB::selectOne("SELECT SUM(subtotal) AS total_sub FROM detail_pengadaan WHERE idpengadaan = ?", [$idpengadaan])->total_sub ?? 0;
            $ppn = $newSubtotal * 0.10;
            $total = $newSubtotal + $ppn;

            DB::update("UPDATE pengadaan SET subtotal_nilai=?, ppn=?, total_nilai=? WHERE idpengadaan=?",
                [$newSubtotal, $ppn, $total, $idpengadaan]);
        });

        return redirect()->route('transaksi.pengadaan.show', $idpengadaan)
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        DB::transaction(function() use ($id) {
            DB::delete("DELETE FROM detail_pengadaan WHERE idpengadaan = ?", [$id]);
            DB::delete("DELETE FROM pengadaan WHERE idpengadaan = ?", [$id]);
        });

        return redirect()->route('transaksi.pengadaan.index')
            ->with('success', 'Pengadaan berhasil dihapus.');
    }
}
