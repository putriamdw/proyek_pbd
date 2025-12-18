<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{

    public function index(Request $request)
    {
        $status = $request->get('status', 'aktif');

        $query = "SELECT b.*, s.nama_satuan, u.username
                  FROM barang b
                  LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
                  LEFT JOIN user u ON b.iduser = u.iduser";

        if ($status === 'aktif') {
            $query .= " WHERE b.status = 1";
        }

        $barang = DB::select($query);

        return view('datamaster.barang.index', compact('barang', 'status'));
    }

    public function create()
    {
        $satuan = DB::select("SELECT * FROM v_satuan WHERE status = 1");
        return view('datamaster.barang.create', compact('satuan'));
    }

public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:45',
        'idsatuan' => 'required|integer',
        'harga' => 'required|numeric|min:0',
        'status' => 'required|in:0,1',
    ]);

    DB::insert("INSERT INTO barang (nama, idsatuan, harga, status, iduser)
                VALUES (?, ?, ?, ?, ?)", [
        $request->nama,
        $request->idsatuan,
        $request->harga,
        $request->status,
        1,
    ]);

    return redirect()->route('datamaster.barang.index')->with('success', 'Barang berhasil ditambahkan');
}

    public function edit($id)
    {
        $barang = DB::selectOne("SELECT * FROM barang WHERE idbarang = ?", [$id]);
        $satuan = DB::select("SELECT * FROM satuan WHERE status = 1");
        return view('datamaster.barang.edit', compact('barang', 'satuan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:45',
            'idsatuan' => 'required|integer',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:0,1',
        ]);

        DB::update("
    UPDATE barang 
    SET nama=?, idsatuan=?, harga=?, status=?, iduser=? 
    WHERE idbarang=?",
[
    $request->nama,
    $request->idsatuan,
    $request->harga,
    $request->status,
    1, // sementara default
    $id
]);
    
    return redirect()->route('datamaster.barang.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function show($id)
    {
        $barang = DB::selectOne(
            "SELECT b.*, s.nama_satuan, u.username
             FROM barang b
             LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
             LEFT JOIN user u ON b.iduser = u.iduser
             WHERE b.idbarang = ?", [$id]
        );

        return view('datamaster.barang.show', compact('barang'));
    }

    public function destroy($id)
    {
        DB::delete("DELETE FROM barang WHERE idbarang = ?", [$id]);
        return redirect()->route('datamaster.barang.index')->with('success', 'Barang berhasil dihapus');
    }
}
