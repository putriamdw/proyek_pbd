<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    public function index(Request $request)
    {
        $show_all = $request->query('show_all', 0);

        if ($show_all) {
            $margins = DB::select("
                SELECT m.*, 
                       u.username AS kasir,
                       CONCAT(m.persen, '%') AS margin_label,
                       ROUND((100 + m.persen), 2) AS simulasi
                FROM margin_penjualan m
                LEFT JOIN user u ON m.iduser = u.iduser
                ORDER BY m.status DESC, m.created_at DESC
            ");
        } else {
            $margins = DB::select("
                SELECT m.*, 
                       u.username AS kasir,
                       CONCAT(m.persen, '%') AS margin_label,
                       ROUND((100 + m.persen), 2) AS simulasi
                FROM margin_penjualan m
                LEFT JOIN user u ON m.iduser = u.iduser
                WHERE m.status = 1
                ORDER BY m.created_at DESC
            ");
        }

         $users = DB::select("SELECT iduser, username FROM user"); // tambahan
        return view('datamaster.margin_penjualan.index', compact('margins', 'show_all'));
    }

    public function show($id)
    {
        $margin = DB::selectOne("
            SELECT m.*, u.username AS kasir
            FROM margin_penjualan m
            LEFT JOIN user u ON m.iduser = u.iduser
            WHERE idmargin_penjualan = ?
        ", [$id]);

        return view('datamaster.margin_penjualan.show', compact('margin'));
    }

    public function create()
    {
        $users = DB::select("SELECT iduser, username FROM user");
        return view('datamaster.margin_penjualan.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0',
            'iduser' => 'required|integer',
        ]);

        // Auto nonaktifkan margin lama
        DB::statement("CALL sp_create_margin_penjualan(?, ?)", [
            $request->persen,
            $request->iduser
        ]);

        return redirect()
            ->route('datamaster.margin_penjualan.index')
            ->with('success', 'Margin baru berhasil dibuat dan otomatis diaktifkan.');
    }

    public function edit($id)
    {
        $margin = DB::selectOne("SELECT * FROM margin_penjualan WHERE idmargin_penjualan = ?", [$id]);
        $users = DB::select("SELECT iduser, username FROM user");

        return view('datamaster.margin_penjualan.edit', compact('margin', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0',
            'status' => 'required|integer|in:0,1',
            'iduser' => 'required|integer',
        ]);

        DB::statement("CALL sp_update_margin_penjualan(?, ?, ?, ?)", [
            $id,
            $request->persen,
            $request->status,
            $request->iduser
        ]);

        return redirect()
            ->route('datamaster.margin_penjualan.index')
            ->with('success', 'Margin berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::table('margin_penjualan')->where('idmargin_penjualan', $id)->delete();

        return redirect()
            ->route('margin_penjualan.index')
            ->with('success', 'Margin berhasil dihapus.');
    }
}
