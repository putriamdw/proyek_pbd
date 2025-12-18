<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // INDEX
    public function index()
    {
        $user = DB::select('
            SELECT u.*, r.nama_role
            FROM v_user u
            LEFT JOIN v_role r ON u.idrole = r.idrole
        ');

        return view('datamaster.user.index', compact('user'));
    }

    // CREATE
    public function create()
    {
        $role = DB::select('SELECT * FROM v_role');
        return view('datamaster.user.create', compact('role'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'idrole'   => 'required|integer',
        ]);

        DB::insert('INSERT INTO user (username, password, idrole) VALUES (?, ?, ?)', [
            $request->username,
            bcrypt($request->password),
            $request->idrole
        ]);

        return redirect()->route('datamaster.user.index')->with('success', 'User berhasil ditambah');
    }

    // SHOW
    public function show($id)
    {
        $user = DB::selectOne('
            SELECT u.*, r.nama_role
            FROM v_user u
            LEFT JOIN v_role r ON u.idrole = r.idrole
            WHERE u.iduser = ?
        ', [$id]);

        return view('datamaster.user.show', compact('user'));
    }

    // EDIT
    public function edit($id)
    {
        $user  = DB::selectOne('SELECT * FROM v_user WHERE iduser = ?', [$id]);
        $role = DB::select('SELECT * FROM v_role');

        return view('datamaster.user.edit', compact('user', 'role'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required',
            'idrole'   => 'required|integer',
        ]);

        $password = $request->password ? bcrypt($request->password) : null;

        if ($password) {
            DB::update('UPDATE user SET username = ?, password = ?, idrole = ? WHERE iduser = ?', [
                $request->username,
                $password,
                $request->idrole,
                $id
            ]);
        } else {
            DB::update('UPDATE user SET username = ?, idrole = ? WHERE iduser = ?', [
                $request->username,
                $request->idrole,
                $id
            ]);
        }

        return redirect()->route('datamaster.user.index')->with('success', 'User berhasil diupdate');
    }

    // DESTROY
    public function destroy($id)
    {
        DB::delete('DELETE FROM user WHERE iduser = ?', [$id]);
        return redirect()->route('datamaster.user.index')->with('success', 'User berhasil dihapus');
    }
}
