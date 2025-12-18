<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataMasterController extends Controller
{
    public function index(Request $request)
    {
        // ==== Data Master ====
        $role = collect(DB::select("SELECT * FROM v_role"));
        $user = collect(DB::select("SELECT * FROM v_user"));
        $satuan = collect(DB::select("SELECT * FROM v_satuan"));
        $satuan_aktif    = $satuan->where('status', 1)->values();
        $satuan_nonaktif = $satuan->where('status', '!=', 1)->values();
        $vendor = collect(DB::select("SELECT * FROM v_vendor"));
        $vendor_aktif    = $vendor->where('status', 1)->values();
        $vendor_nonaktif = $vendor->where('status', '!=', 1)->values();
        $barang = collect(DB::select("SELECT * FROM v_barang"));
        $barang_aktif    = $barang->where('status', 1)->values();
        $barang_nonaktif = $barang->where('status', '!=', 1)->values();
        $margin_penjualan = collect(DB::select("SELECT * FROM v_margin_penjualan"));
        $margin_penjualan_aktif    = $margin_penjualan->where('status', 1)->values();
        $margin_penjualan_nonaktif = $margin_penjualan->where('status', '!=', 1)->values();

        // ==== Transaksi ====
        $pengadaan        = collect(DB::select("SELECT * FROM v_pengadaan ORDER BY timestamp DESC"));
        $detail_pengadaan = collect(DB::select("SELECT * FROM v_pengadaan_detail ORDER BY iddetail_pengadaan"));
        $penerimaan       = collect(DB::select("SELECT * FROM penerimaan ORDER BY created_at DESC"));
        $penjualan        = collect(DB::select("SELECT * FROM v_penjualan ORDER BY created_at DESC"));
        $detail_penjualan = collect(DB::select("SELECT * FROM detail_penjualan"));
        $kartu_stok       = collect(DB::select("SELECT * FROM kartu_stok ORDER BY idkartu_stok DESC"));

        // ==== Edit User ====
        $editUser = null;
        if ($request->filled('editUser')) {
            $editUser = collect(DB::select(
                "SELECT * FROM v_user WHERE iduser = ?",
                [$request->editUser]
            ))->first();
        }

        return view('datamaster.index', compact(
            'role', 'user',
            'satuan', 'satuan_aktif', 'satuan_nonaktif',
            'vendor', 'vendor_aktif', 'vendor_nonaktif',
            'barang', 'barang_aktif', 'barang_nonaktif',
            'margin_penjualan', 'margin_penjualan_aktif', 'margin_penjualan_nonaktif',
            'editUser'
        ));
    }

    // ==== Simpan user baru ====
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:user,username',
            'password' => 'required',
            'idrole'   => 'required|exists:role,idrole',
        ]);

        DB::insert(
            "INSERT INTO user (username, password, idrole) VALUES (?, ?, ?)",
            [
                $request->username,
                $request->password,
                $request->idrole
            ]
        );

        return redirect()
            ->route('datamaster.index', ['#user-section'])
            ->with('success', 'User berhasil ditambahkan.');
    }

    // ==== Update User ====
    public function update(Request $request, $iduser)
    {
        $request->validate([
            'username' => "required|unique:user,username,$iduser,iduser",
            'password' => 'nullable',
            'idrole'   => 'required|exists:role,idrole',
        ]);

        if ($request->filled('password')) {
            DB::update(
                "UPDATE user SET username = ?, password = ?, idrole = ? WHERE iduser = ?",
                [
                    $request->username,
                    $request->password,
                    $request->idrole,
                    $iduser
                ]
            );
        } else {
            DB::update(
                "UPDATE user SET username = ?, idrole = ? WHERE iduser = ?",
                [
                    $request->username,
                    $request->idrole,
                    $iduser
                ]
            );
        }

        return redirect()
            ->route('datamaster.index', ['#user-section'])
            ->with('success', 'User berhasil diperbarui.');
    }

    // ==== Delete User ====
    public function destroy($iduser)
    {
        DB::delete("DELETE FROM user WHERE iduser = ?", [$iduser]);

        return redirect()
            ->route('datamaster.index', ['#user-section'])
            ->with('success', 'User berhasil dihapus.');
    }
}
