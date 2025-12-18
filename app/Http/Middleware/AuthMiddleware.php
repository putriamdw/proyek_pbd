<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Ambil user_id dari session
        $userId = Session::get('user_id');

        if (!$userId) {
            return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu');
        }

        // Ambil user + role dari database pakai query raw
        $userData = DB::select("
            SELECT u.iduser, u.username, u.idrole, r.nama_role
            FROM `user` u
            LEFT JOIN `role` r ON u.idrole = r.idrole
            WHERE u.iduser = ? 
            LIMIT 1
        ", [$userId]);

        $user = $userData[0] ?? null;

        if (!$user) {
            Session::forget('user_id');
            return redirect()->route('login')->with('error', 'User tidak ditemukan');
        }

        // Simpan user data ke request agar bisa dipakai di controller / view
        $request->merge(['auth_user' => $user]);

        return $next($request);
    }
}
