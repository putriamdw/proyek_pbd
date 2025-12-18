<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $data = DB::select("
            SELECT p.*, u.username AS nama_user, m.persen AS margin_persen
            FROM penjualan p
            LEFT JOIN user u ON p.iduser = u.iduser
            LEFT JOIN margin_penjualan m ON p.idmargin_penjualan = m.idmargin_penjualan
            ORDER BY p.idpenjualan DESC
        ");

        return view('transaksi.penjualan.index', compact('data'));
    }

    public function create()
    {
        // Ambil barang aktif beserta stok terakhir dari kartu_stok
    $barang = DB::select("
        SELECT b.idbarang, b.nama, b.harga,
               COALESCE(ks.sisa,0) AS stok
        FROM barang b
        LEFT JOIN (
            SELECT idbarang, sisa
            FROM kartu_stok
            WHERE idkartu_stok IN (
                SELECT MAX(idkartu_stok)
                FROM kartu_stok
                GROUP BY idbarang
            )
        ) ks ON b.idbarang = ks.idbarang
        WHERE b.status = 1
    ");

    $users  = DB::select("SELECT iduser, username FROM user");
 $margin = DB::table('margin_penjualan')
            ->where('status', 1)
            ->get();

    return view('transaksi.penjualan.create', compact('barang', 'users', 'margin'));
}

    public function store(Request $request)
{

    // Penjualan baru dari keranjang
    if ($request->has('item_data')) {
        $request->validate([
            'item_data' => 'required',
            'iduser' => 'required|integer',
            'idmargin_penjualan' => 'nullable|integer',
        ]);

        $items = json_decode($request->item_data, true) ?: [];

        if (empty($items)) {
            return back()->with('error', 'Tidak ada item di keranjang!');
        }

        DB::beginTransaction();
        try {

    // Cek stok
    foreach ($items as $item) {
        $stok = DB::table('kartu_stok')->where('idbarang', $item['idbarang'])
                ->orderByDesc('idkartu_stok')->value('sisa') ?? 0;

        if ($item['jumlah'] > $stok) {
            return back()->with('error', "Stok {$item['nama']} tidak mencukupi (tersisa $stok)");
        }
    }

    DB::statement("CALL sp_create_penjualan(?, ?)", [$request->iduser, $request->idmargin_penjualan]);

    return redirect()->route('transaksi.penjualan.index')
                     ->with('success', 'Penjualan berhasil disimpan!');
} catch (\Exception $e) {
    return back()->with('error', 'Error: ' . $e->getMessage());
}

    }

    // 2. Tambah detail di halaman 
    $request->validate([
        'idpenjualan' => 'required|integer',
        'idbarang' => 'required|integer',
        'harga_satuan' => 'required|numeric|min:1',
        'jumlah' => 'required|integer|min:1',
    ]);

    DB::beginTransaction();
    try {
        // Cek stok
        $stok = DB::table('kartu_stok')
            ->where('idbarang', $request->idbarang)
            ->orderByDesc('idkartu_stok')
            ->value('sisa') ?? 0;

        if ($request->jumlah > $stok) {
            return back()->with('error', "Stok barang tidak mencukupi (tersisa $stok)");
        }

        // Insert detail (procedure)
        DB::statement("CALL sp_add_detail_penjualan(?, ?, ?, ?)", [
            $request->idpenjualan,
            $request->idbarang,
            $request->harga_satuan,
            $request->jumlah
        ]);

        DB::commit();
        return redirect()->back()->with('success', 'Detail penjualan berhasil ditambahkan!');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Error: ' . $e->getMessage());
    }
}

    public function show($id)
{
    $penjualan = DB::selectOne("
        SELECT p.*, u.username AS nama_user, m.persen AS margin_persen
        FROM penjualan p
        LEFT JOIN user u ON p.iduser = u.iduser
        LEFT JOIN margin_penjualan m ON p.idmargin_penjualan = m.idmargin_penjualan
        WHERE p.idpenjualan = ?
    ", [$id]);

    if (!$penjualan) {
        return redirect()->route('transaksi.penjualan.index')->with('error', 'Data tidak ditemukan');
    }

    // Detail penjualan + stok terakhir
    $detail = DB::select("
        SELECT d.*, b.nama AS nama_barang, COALESCE(ks.sisa,0) AS stok
        FROM detail_penjualan d
        LEFT JOIN barang b ON d.idbarang = b.idbarang
        LEFT JOIN (
            SELECT idbarang, sisa
            FROM kartu_stok
            WHERE idkartu_stok IN (
                SELECT MAX(idkartu_stok)
                FROM kartu_stok
                GROUP BY idbarang
            )
        ) ks ON d.idbarang = ks.idbarang
        WHERE d.penjualan_idpenjualan = ?
    ", [$id]);

    $barang = DB::select("
        SELECT b.idbarang, b.nama, b.harga, COALESCE(ks.sisa,0) AS stok
        FROM barang b
        LEFT JOIN (
            SELECT idbarang, sisa
            FROM kartu_stok
            WHERE idkartu_stok IN (
                SELECT MAX(idkartu_stok)
                FROM kartu_stok
                GROUP BY idbarang
            )
        ) ks ON b.idbarang = ks.idbarang
        WHERE b.status = 1
    ");

    return view('transaksi.penjualan.show', compact('penjualan', 'detail', 'barang'));
}

    public function storeDetail(Request $request)
{

    if (!$request->harga_satuan || $request->harga_satuan == 0) {
    $request->merge([
        'harga_satuan' => DB::table('barang')->where('idbarang', $request->idbarang)->value('harga')
    ]);
}
    
    $request->validate([
        'idpenjualan' => 'required|integer',
        'idbarang' => 'required|integer',
        'harga_satuan' => 'required|numeric|min:1',
        'jumlah' => 'required|integer|min:1',
    ]);

    DB::beginTransaction();
    try {
        $stok = DB::table('kartu_stok')
            ->where('idbarang', $request->idbarang)
            ->orderByDesc('idkartu_stok')
            ->value('sisa') ?? 0;

        if ($request->jumlah > $stok) {
            return back()->with('error', "Stok barang tidak mencukupi (tersisa $stok)");
        }

        if (!$request->harga_satuan) {
    $request->harga_satuan = DB::table('barang')
        ->where('idbarang', $request->idbarang)
        ->value('harga');
}

        DB::statement("CALL sp_add_detail_penjualan(?, ?, ?, ?)", [
            $request->idpenjualan,
            $request->idbarang,
            $request->harga_satuan,
            $request->jumlah
        ]);

        DB::commit();
        return back()->with('success', 'Detail berhasil ditambahkan!');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Error: ' . $e->getMessage());
    }
}

    public function finalize($idpenjualan)
{
    $exists = DB::table('penjualan')->where('idpenjualan', $idpenjualan)->exists();
    if (!$exists) {
        return back()->with('error', 'Penjualan tidak ditemukan');
    }

    try {
        DB::statement("CALL sp_finalize_penjualan(?)", [$idpenjualan]);
        return redirect()->route('transaksi.penjualan.index')
                         ->with('success', 'Penjualan berhasil diselesaikan!');
    } catch (\Exception $e) {
        return back()->with('error', 'Terjadi kesalahan saat finalisasi: ' . $e->getMessage());
    }
}

    public function destroy($idpenjualan)
    {
        DB::beginTransaction();
        try {
            DB::table('detail_penjualan')->where('penjualan_idpenjualan', $idpenjualan)->delete();
            DB::table('penjualan')->where('idpenjualan', $idpenjualan)->delete();
            DB::commit();
            return redirect()->route('transaksi.penjualan.index')->with('success', 'Penjualan berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function destroyDetail($iddetail)
    {
        DB::table('detail_penjualan')->where('iddetail_penjualan', $iddetail)->delete();
        return redirect()->back()->with('success', 'Detail penjualan berhasil dihapus!');
    }
}
