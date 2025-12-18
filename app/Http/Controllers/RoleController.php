<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $roles = DB::select("SELECT * FROM role ORDER BY idrole ASC");
        return view('datamaster.role.index', ['role' => $roles]);
    }

    public function create()
    {
        return view('datamaster.role.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|string|max:255',
        ]);

        DB::insert("INSERT INTO role (nama_role) VALUES (?)", [$request->nama_role]);

        return redirect()->route('datamaster.role.index')->with('success', 'Role berhasil ditambahkan');
    }

    public function show($id)
    {
        $role = DB::select("SELECT * FROM role WHERE idrole = ?", [$id]);
        $role = $role ? $role[0] : null;

        return view('datamaster.role.show', compact('role'));
    }


    public function edit($id)
    {
        $role = DB::select("SELECT * FROM role WHERE idrole = ?", [$id]);
        $role = $role ? $role[0] : null;

        return view('datamaster.role.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_role' => 'required|string|max:255',
        ]);

        DB::update("UPDATE role SET nama_role = ? WHERE idrole = ?", [$request->nama_role, $id]);

        return redirect()->route('datamaster.role.index')->with('success', 'Role berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::delete("DELETE FROM role WHERE idrole = ?", [$id]);
        return redirect()->route('datamaster.role.index')->with('success', 'Role berhasil dihapus');
    }
}
