<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    // Menampilkan semua vendor
    public function index(Request $request)
    {
        $status = $request->get('status', 'aktif');
        
        $query = "SELECT * FROM vendor";
        
        if ($status == 'aktif') {
            $query .= " WHERE status = 1";
        }

        $vendor = DB::select($query);

        return view('datamaster.vendor.index', compact('vendor', 'status'));
    }

    // Tampilkan form tambah vendor
    public function create()
    {
        return view('datamaster.vendor.create');
    }

    // Simpan data vendor baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|max:100',
            'badan_hukum' => 'required|in:B,P',
            'status' => 'required|in:A,I,1,0',
        ]);

        $status = $request->status == 'A' ? 1 : 0;

        DB::insert("INSERT INTO vendor (nama_vendor, badan_hukum, status) VALUES (?, ?, ?)", [
            $request->nama_vendor,
            $request->badan_hukum,
            $status
        ]);

        return redirect()->route('datamaster.vendor.index')->with('success', 'Vendor berhasil ditambahkan.');
    }

    // Tampilkan detail vendor
    public function show($id)
    {
        $vendor = DB::selectOne("SELECT * FROM vendor WHERE idvendor = ?", [$id]);

        return view('datamaster.vendor.show', compact('vendor'));
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $vendor = DB::selectOne("SELECT * FROM vendor WHERE idvendor = ?", [$id]);
        return view('datamaster.vendor.edit', compact('vendor'));
    }

    // Update data vendor
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_vendor' => 'required|max:100',
            'badan_hukum' => 'required|in:B,P',
            'status' => 'required|in:0,1',
        ]);

        DB::update("UPDATE vendor SET nama_vendor = ?, badan_hukum = ?, status = ? WHERE idvendor = ?", [
            $request->nama_vendor,
            $request->badan_hukum,
            $request->status,
            $id
        ]);

        return redirect()->route('datamaster.vendor.index')->with('success', 'Vendor berhasil diupdate.');
    }

    // Hapus vendor
    public function destroy($id)
    {
        DB::delete("DELETE FROM vendor WHERE idvendor = ?", [$id]);
        return redirect()->route('datamaster.vendor.index')->with('success', 'Vendor berhasil dihapus.');
    }
}
