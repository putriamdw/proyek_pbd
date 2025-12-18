<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    // Tampilkan semua penerimaan (terakhir per pengadaan)
    public function index()
    {
        $penerimaan = DB::select("
            SELECT pe.idpenerimaan, pe.idpengadaan, pe.status, pe.created_at AS tanggal_penerimaan,
                   v.nama_vendor
            FROM penerimaan pe
            LEFT JOIN pengadaan p ON pe.idpengadaan = p.idpengadaan
            LEFT JOIN vendor v ON p.vendor_idvendor = v.idvendor
            WHERE pe.idpenerimaan = (
                SELECT MAX(idpenerimaan)
                FROM penerimaan pe2
                WHERE pe2.idpengadaan = pe.idpengadaan
            )
            ORDER BY pe.created_at DESC
        ");

        return view('transaksi.penerimaan.index', compact('penerimaan'));
    }

    // Form tambah penerimaan
    public function create()
    {
        $pengadaan = DB::select("
            SELECT p.idpengadaan, v.nama_vendor AS vendor
            FROM pengadaan p
            JOIN vendor v ON p.vendor_idvendor = v.idvendor
            WHERE p.status = 'Diproses'
            AND EXISTS (
                SELECT 1
                FROM detail_pengadaan dp
                LEFT JOIN detail_penerimaan dtp
                    ON dtp.idbarang = dp.idbarang
                    AND dtp.idpenerimaan IN (
                        SELECT idpenerimaan FROM penerimaan WHERE idpengadaan = p.idpengadaan
                    )
                WHERE dp.idpengadaan = p.idpengadaan
                GROUP BY dp.idbarang, dp.jumlah
                HAVING dp.jumlah - IFNULL(SUM(dtp.jumlah_terima),0) > 0
            )
            ORDER BY p.idpengadaan DESC
        ");

        return view('transaksi.penerimaan.create', compact('pengadaan'));
    }

    // Simpan penerimaan baru
    public function store(Request $request)
    {
        $request->validate([
            'id_pengadaan' => 'required|integer',
        ]);

        DB::statement("
            INSERT INTO penerimaan (idpengadaan, iduser, created_at, status)
            VALUES (?, 1, NOW(), 'Diproses')
        ", [$request->id_pengadaan]);

        $idPenerimaan = DB::selectOne("SELECT LAST_INSERT_ID() AS id")->id;

        return redirect()->route('transaksi.penerimaan.show', $idPenerimaan)
                         ->with('success', 'Penerimaan berhasil dibuat. Silakan tambah barang.');
    }

    // Detail penerimaan
    public function show($id)
    {
        $penerimaan = DB::selectOne("
            SELECT pe.idpenerimaan, pe.idpengadaan, pe.status, pe.created_at,
                   v.nama_vendor AS vendor
            FROM penerimaan pe
            LEFT JOIN pengadaan p ON pe.idpengadaan = p.idpengadaan
            LEFT JOIN vendor v ON p.vendor_idvendor = v.idvendor
            WHERE pe.idpenerimaan = ?
        ", [$id]);

        if (!$penerimaan) {
            return redirect()->route('transaksi.penerimaan.index')
                             ->with('error', 'Penerimaan tidak ditemukan.');
        }

        $detail_penerimaan = DB::select("
            SELECT dp.iddetail_penerimaan, b.nama AS nama_barang, dp.jumlah_terima,
                   dp.harga_satuan_terima, dp.sub_total_terima
            FROM detail_penerimaan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            WHERE dp.idpenerimaan = ?
        ", [$id]);

        $barang = DB::select("
            SELECT b.idbarang, b.nama, (dp.jumlah - IFNULL(SUM(dtp.jumlah_terima),0)) AS sisa
            FROM detail_pengadaan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            LEFT JOIN detail_penerimaan dtp 
                ON dtp.idbarang = dp.idbarang
                AND dtp.idpenerimaan IN (
                    SELECT idpenerimaan FROM penerimaan WHERE idpengadaan = ?
                )
            WHERE dp.idpengadaan = ?
            GROUP BY b.idbarang, b.nama, dp.jumlah
            HAVING sisa > 0
        ", [$penerimaan->idpengadaan, $penerimaan->idpengadaan]);

        return view('transaksi.penerimaan.show', compact('penerimaan', 'detail_penerimaan', 'barang'));
    }

    // Tambah detail barang penerimaan
    public function addDetail(Request $request, $id)
    {
        try {
            $request->validate([
                'idbarang.*' => 'required|integer',
                'jumlah.*' => 'required|integer|min:1',
            ]);

            DB::transaction(function () use ($request, $id) {
                
                $idpengadaan = DB::selectOne("
                    SELECT idpengadaan FROM penerimaan WHERE idpenerimaan = ?
                ", [$id])->idpengadaan;

                foreach ($request->idbarang as $index => $idBarang) {
                    $jumlah = $request->jumlah[$index];

                    $jumlah_pengadaan = DB::selectOne("
                        SELECT jumlah FROM detail_pengadaan
                        WHERE idpengadaan = ? AND idbarang = ?
                    ", [$idpengadaan, $idBarang])->jumlah;

                    $jumlah_terima_sudah = DB::selectOne("
                        SELECT IFNULL(SUM(jumlah_terima),0) AS sudah_diterima
                        FROM detail_penerimaan
                        WHERE idpenerimaan IN (
                            SELECT idpenerimaan FROM penerimaan WHERE idpengadaan = ?
                        )
                        AND idbarang = ?
                    ", [$idpengadaan, $idBarang])->sudah_diterima;

                    $sisa = $jumlah_pengadaan - $jumlah_terima_sudah;
                    if ($jumlah > $sisa) {
                        throw new \Exception("Jumlah barang melebihi jumlah pengadaan.");
                    }

                    $harga = DB::selectOne("SELECT harga FROM barang WHERE idbarang = ?", [$idBarang])->harga;
                    $subTotal = $jumlah * $harga;

                    DB::statement("
                        INSERT INTO detail_penerimaan
                        (idpenerimaan, idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
                        VALUES (?, ?, ?, ?, ?)
                    ", [$id, $idBarang, $jumlah, $harga, $subTotal]);

                    $lastSisa = DB::selectOne("
                        SELECT sisa FROM kartu_stok
                        WHERE idbarang = ?
                        ORDER BY idkartu_stok DESC LIMIT 1
                    ", [$idBarang]);
                    $lastSisa = $lastSisa->sisa ?? 0;

                    DB::statement("
                        INSERT INTO kartu_stok
                        (idbarang, masuk, keluar, sisa, jenis_transaksi, created_at)
                        VALUES (?, ?, 0, ?, 'masuk', NOW())
                    ", [$idBarang, $jumlah, $lastSisa + $jumlah]);
                }

                $sisa_barang = DB::selectOne("
                    SELECT SUM(dp.jumlah - IFNULL((SELECT SUM(jumlah_terima)
                                                   FROM detail_penerimaan
                                                   WHERE idpenerimaan IN (
                                                       SELECT idpenerimaan FROM penerimaan WHERE idpengadaan = dp.idpengadaan
                                                   )
                                                   AND idbarang = dp.idbarang),0)) AS sisa
                    FROM detail_pengadaan dp
                    WHERE dp.idpengadaan = ?
                ", [$idpengadaan])->sisa;

                if ($sisa_barang == 0) {
                    DB::statement("UPDATE pengadaan SET status = 'Selesai' WHERE idpengadaan = ?", [$idpengadaan]);
                }
            });

            return redirect()->route('transaksi.penerimaan.show', $id)
                             ->with('success', 'Barang berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // Tandai penerimaan selesai + otomatis pengadaan selesai
    public function complete($id)
    {
        DB::transaction(function() use ($id) {
            DB::statement("UPDATE penerimaan SET status = 'Selesai' WHERE idpenerimaan = ?", [$id]);

            $idpengadaan = DB::selectOne("
                SELECT idpengadaan FROM penerimaan WHERE idpenerimaan = ?
            ", [$id])->idpengadaan;

            $sisa_barang = DB::selectOne("
                SELECT SUM(dp.jumlah - IFNULL((SELECT SUM(jumlah_terima)
                                               FROM detail_penerimaan
                                               WHERE idpenerimaan IN (
                                                   SELECT idpenerimaan FROM penerimaan WHERE idpengadaan = dp.idpengadaan
                                               )
                                               AND idbarang = dp.idbarang),0)) AS sisa
                FROM detail_pengadaan dp
                WHERE dp.idpengadaan = ?
            ", [$idpengadaan])->sisa;

            if ($sisa_barang == 0) {
                DB::statement("UPDATE pengadaan SET status = 'Selesai' WHERE idpengadaan = ?", [$idpengadaan]);
            }
        });

        return redirect()->route('transaksi.penerimaan.show', $id)
                         ->with('success', 'Penerimaan selesai dan pengadaan otomatis selesai.');
    }

    // Hapus penerimaan
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            DB::statement("DELETE FROM detail_penerimaan WHERE idpenerimaan = ?", [$id]);
            DB::statement("DELETE FROM penerimaan WHERE idpenerimaan = ?", [$id]);
        });

        return redirect()->route('transaksi.penerimaan.index')
                         ->with('success', 'Penerimaan berhasil dihapus.');
    }
}
