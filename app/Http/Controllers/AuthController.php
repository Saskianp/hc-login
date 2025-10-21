<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class AuthController extends Controller
{
    // Tampilkan form login
    public function showLoginForm()
    {
        return view('login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Cari user berdasarkan username
        $user = User::where('username', $request->username)->first();

        // Cek apakah user ada dan password cocok
        if ($user && Hash::check($request->password, $user->password)) {
            // Simpan session manual
            Session::put('username', $user->username);

            // Flash message untuk tampilan modal di home
            Session::flash('success', 'Selamat datang, ' . $user->username . '!');

            return redirect()->route('home');
        } else {
            // Jika gagal
            Session::flash('error', 'Login gagal! Username atau Password salah.');
            return redirect()->back();
        }
    }

    // Logout
    public function logout()
    {
        Session::flush(); // hapus semua session
        Session::flash('success', 'Berhasil logout!');
        return redirect()->route('login');
    }
}
