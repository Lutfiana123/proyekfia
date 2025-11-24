<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('session.auth');
    }

    public function index()
    {
        try {
            $nip = session('nipbaru') ?? session('niplama') ?? session('nip');
            
            if (!$nip) {
                Log::warning('Profile access without NIP');
                return redirect()->route('home')->with('error', 'Data NIP tidak ditemukan. Silakan login ulang.');
            }

            Log::info('Loading profile for NIP: ' . $nip);

            $pegawai = DB::table('dash_pegawai')
                ->where(function($query) use ($nip) {
                    $query->where('nipbaru', $nip)
                          ->orWhere('niplama', $nip);
                })
                ->first();

            if (!$pegawai) {
                Log::error('Pegawai not found for NIP: ' . $nip);
                return redirect()->route('home')->with('error', 'Data pegawai tidak ditemukan');
            }

            $stats = [
                'total_kerusakan' => DB::table('rusak')
                    ->where('nip', $nip)
                    ->count(),
                    
                'total_peminjaman' => DB::table('peminjaman')
                    ->where('nip', $nip)
                    ->count(),
                    
                'total_gangguan' => DB::table('gangguan')
                    ->where('nip', $nip)
                    ->count(),
            ];

            Log::info('Profile loaded successfully', ['nip' => $nip, 'stats' => $stats]);

            return view('profile.index', compact('pegawai', 'stats'));

        } catch (\Exception $e) {
            Log::error('Error loading profile: ' . $e->getMessage());
            return redirect()->route('home')->with('error', 'Gagal memuat profil.');
        }
    }

    public function update(Request $request)
    {
        try {
            $nip = session('nipbaru') ?? session('niplama') ?? session('nip');
            
            if (!$nip) {
                return redirect()->back()->with('error', 'Sesi berakhir. Silakan login ulang.');
            }

            $validated = $request->validate([
                'email' => 'required|email|max:255',
                'telepon' => 'nullable|string|max:20',
            ], [
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
            ]);

            $updated = DB::table('dash_pegawai')
                ->where(function($query) use ($nip) {
                    $query->where('nipbaru', $nip)
                          ->orWhere('niplama', $nip);
                })
                ->update([
                    'email' => $validated['email'],
                    'notlp' => $validated['telepon'],
                    'updated_at' => now(),
                ]);

            if ($updated) {
                session(['email' => $validated['email']]);
                Log::info('Profile updated for NIP: ' . $nip);
                return redirect()->back()->with('success', '✅ Profil berhasil diperbarui!');
            }

            return redirect()->back()->with('info', 'Tidak ada perubahan data');

        } catch (\Exception $e) {
            Log::error('Error updating profile: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui profil.');
        }
    }

    public function updatePassword(Request $request)
    {
        try {
            $nip = session('nipbaru') ?? session('niplama') ?? session('nip');
            
            if (!$nip) {
                return redirect()->back()->with('error', 'Sesi berakhir. Silakan login ulang.');
            }

            $validated = $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:6|confirmed',
            ], [
                'current_password.required' => 'Password lama wajib diisi',
                'new_password.required' => 'Password baru wajib diisi',
                'new_password.min' => 'Password minimal 6 karakter',
                'new_password.confirmed' => 'Konfirmasi password tidak cocok',
            ]);

            $user = DB::table('dash_pegawai')
                ->where(function($query) use ($nip) {
                    $query->where('nipbaru', $nip)
                          ->orWhere('niplama', $nip);
                })
                ->first();

            if (!$user) {
                return redirect()->back()->with('error', 'Data user tidak ditemukan');
            }

            if (!Hash::check($validated['current_password'], $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'Password lama tidak sesuai'])
                    ->with('error', '❌ Password lama salah!');
            }

            $updated = DB::table('dash_pegawai')
                ->where(function($query) use ($nip) {
                    $query->where('nipbaru', $nip)
                          ->orWhere('niplama', $nip);
                })
                ->update([
                    'password' => Hash::make($validated['new_password']),
                    'updated_at' => now(),
                ]);

            if ($updated) {
                Log::info('Password updated for NIP: ' . $nip);
                return redirect()->back()->with('success', '✅ Password berhasil diubah!');
            }

            return redirect()->back()->with('error', 'Gagal mengubah password');

        } catch (\Exception $e) {
            Log::error('Error updating password: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengubah password.');
        }
    }
}