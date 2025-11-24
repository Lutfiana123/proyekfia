<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (session('is_logged_in', false)) {
            return session('level') === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        $usernameInput = trim($request->username);
        $passwordInput = trim($request->password);

        Log::info('🔐 LOGIN ATTEMPT', [
            'username' => $usernameInput,
            'ip' => $request->ip(),
        ]);

        // Cari user berdasarkan username/email
        $user = DB::table('dash_pegawai')
            ->where(DB::raw("SUBSTRING_INDEX(email, '@', 1)"), $usernameInput)
            ->first();

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan')->withInput();
        }

        // Password = bagian sebelum '@' dari email
        $expectedPassword = explode('@', $user->email)[0];

        if ($passwordInput !== $expectedPassword) {
            return back()->with('error', 'Password salah')->withInput();
        }

        // Tentukan level
        $level = (intval(trim($user->id_unitkerja)) === 92610) ? 'admin' : 'user';

        // Simpan session
        session([
            'is_logged_in' => true,
            'nip'          => $user->nipbaru ?? $user->niplama,
            'nipbaru'      => $user->nipbaru,
            'niplama'      => $user->niplama,
            'nama'         => $user->nama,
            'email'        => $user->email,
            'bidang'       => $user->unitkerja,
            'id_unitkerja' => intval(trim($user->id_unitkerja)),
            'level'        => $level,
        ]);

        Log::info('✅ LOGIN SUCCESS', [
            'nip' => session('nip'),
            'nama' => session('nama'),
            'level' => $level,
        ]);

        // Redirect sesuai level
        return $level === 'admin'
            ? redirect()->route('admin.dashboard')->with('success', 'Selamat datang Admin ' . $user->nama)
            : redirect()->route('home')->with('success', 'Login berhasil! Selamat datang, ' . $user->nama);
    }

    public function logout(Request $request)
    {
        $nama = session('nama', 'User');
        Log::info('👋 LOGOUT', ['nama' => $nama]);

        $request->session()->flush();
        $request->session()->regenerate();

        return redirect()->route('login')->with('success', 'Logout berhasil.');
    }
}
