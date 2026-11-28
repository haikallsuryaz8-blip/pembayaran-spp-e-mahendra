<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Login Petugas & Admin
    public function showLoginPetugas()
    {
        if (Auth::guard('petugas')->check()) {
            return redirect()->route('dashboard');
        }
        if (Auth::guard('siswa')->check()) {
            return redirect()->route('siswa.history');
        }
        return view('auth.login_petugas');
    }

    public function loginPetugas(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::guard('petugas')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->with('error', 'Username atau Password petugas salah!')->withInput();
    }

    // 2. Login Siswa (Portal Mandiri)
    public function showLoginSiswa()
    {
        if (Auth::guard('siswa')->check()) {
            return redirect()->route('siswa.history');
        }
        if (Auth::guard('petugas')->check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login_siswa');
    }

    public function loginSiswa(Request $request)
    {
        $request->validate([
            'nisn' => 'required',
            'password' => 'required',
        ]);

        $credentialsNisn = [
            'nisn' => $request->nisn,
            'password' => $request->password,
        ];

        $credentialsNis = [
            'nis' => $request->nisn,
            'password' => $request->password,
        ];

        if (Auth::guard('siswa')->attempt($credentialsNisn) || Auth::guard('siswa')->attempt($credentialsNis)) {
            $request->session()->regenerate();
            return redirect()->intended(route('siswa.history'));
        }

        return back()->with('error', 'NISN atau Password / NIS salah!')->withInput();
    }

    // 3. Logout
    public function logout(Request $request)
    {
        $wasSiswa = Auth::guard('siswa')->check();

        if (Auth::guard('petugas')->check()) {
            Auth::guard('petugas')->logout();
        }
        if ($wasSiswa) {
            Auth::guard('siswa')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($wasSiswa) {
            return redirect()->route('login.siswa')->with('success', 'Berhasil keluar dari portal siswa!');
        }

        return redirect()->route('login')->with('success', 'Berhasil keluar dari panel petugas!');
    }
}
