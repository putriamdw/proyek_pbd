<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    // INDEX
    public function index(Request $request)
{
    $status = $request->get('status', 'aktif');

    $query = "SELECT * FROM satuan";

    if ($status === 'aktif') {
        $query .= " WHERE status = 1";
    } 
    // jika "semua" maka tidak pakai WHERE

    $query .= " ORDER BY status DESC";

    $satuan = DB::select($query);

    return view('datamaster.satuan.index', compact('satuan', 'status'));
}


    // CREATE
    public function create()
    {
        return view('datamaster.satuan.create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:100',
            'status_satuan' => 'required|in:0,1'
        ]);

        DB::insert("INSERT INTO satuan (nama_satuan, status) VALUES (?, ?)", [
            $request->nama_satuan,
            $request->status_satuan
        ]);

        return redirect()->route('datamaster.satuan.index')
                         ->with('success', 'Satuan berhasil ditambahkan');
    }

    // SHOW
    public function show($id)
    {
        $satuan = DB::selectOne("SELECT * FROM satuan WHERE idsatuan = ?", [$id]);

        if (!$satuan) {
            abort(404);
        }

        return view('datamaster.satuan.show', compact('satuan'));
    }

    // EDIT
    public function edit($id)
    {
        $satuan = DB::selectOne("SELECT * FROM satuan WHERE idsatuan = ?", [$id]);

        if (!$satuan) {
            abort(404);
        }

        return view('datamaster.satuan.edit', compact('satuan'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:100',
            'status' => 'required|in:0,1'
        ]);

        DB::update("UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?", [
            $request->nama_satuan,
            $request->status,
            $id
        ]);

        return redirect()->route('datamaster.satuan.index')
                         ->with('success', 'Satuan berhasil diperbarui');
    }

    // DESTROY
    public function destroy($id)
    {
        DB::delete("DELETE FROM satuan WHERE idsatuan = ?", [$id]);

        return redirect()->route('datamaster.satuan.index')
                         ->with('success', 'Satuan berhasil dihapus');
    }
}
