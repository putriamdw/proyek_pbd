<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Cek apakah view v_user ada
        $tableOrView = DB::selectOne("
            SELECT TABLE_NAME 
            FROM information_schema.tables 
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'v_user'
        ") ? 'v_user' : 'user';

        $user = DB::selectOne("
            SELECT iduser, username, password, idrole
            FROM {$tableOrView}
            WHERE username = ?
            LIMIT 1
        ", [$request->username]);

        if ($user) {
            // Jika password plain text
            if ($user->password === $request->password) {
                Session::put('iduser', $user->iduser);
                Session::put('username', $user->username);
                Session::put('idrole', $user->idrole ?? null);
                return redirect()->route('dashboard');
            }

            // Jika password di-hash (comment ini jika tidak di-hash)
            // if (Hash::check($request->password, $user->password)) {
            //     Session::put('iduser', $user->iduser);
            //     Session::put('username', $user->username);
            //     Session::put('idrole', $user->idrole ?? null);
            //     return redirect()->route('dashboard');
            // }
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
}
