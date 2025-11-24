<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman beserta summary status
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with('barang')
            ->orderBy('tgl_pinjam', 'desc')
            ->paginate(10);

        $totalDiajukan = Peminjaman::where('status', 'Diajukan')->count();
        $totalDipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $totalDikembalikan = Peminjaman::where('status', 'Dikembalikan')->count();

        return view('admin.peminjaman.index', compact(
            'peminjaman',
            'totalDiajukan',
            'totalDipinjam',
            'totalDikembalikan'
        ));
    }

    // Form edit peminjaman
    public function edit($id_pinjam)
    {
        $peminjaman = Peminjaman::where('id_pinjam', $id_pinjam)
            ->with('barang')
            ->firstOrFail();

        $barangList = Barang::orderBy('nama_barang')->get();

        $petugas = Pegawai::where('id', session('id'))->first();

        if (!$petugas) {
            $petugas = (object) [
                'nama' => '-',
                'nip' => '-'
            ];
        }

        return view('admin.peminjaman.edit', compact('peminjaman', 'barangList', 'petugas'));
    }

    // Update peminjaman
    public function update(Request $request, $id_pinjam)
    {
        $request->validate([
            'status' => 'required|in:Diajukan,Dipinjam,Dikembalikan',
            'tgl_pinjam' => 'required|date',
            'tgl_rencana_kembali' => 'required|date',
            'tgl_kembali_aktual' => 'nullable|date',
            'petugas_pemberi' => 'nullable|string|max:50',
            'petugas_penerima' => 'nullable|string|max:50',
            'keperluan' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $peminjaman = Peminjaman::where('id_pinjam', $id_pinjam)->firstOrFail();

            $tglPinjam = $request->tgl_pinjam ?? $peminjaman->tgl_pinjam;
            $tglRencana = $request->tgl_rencana_kembali ?? $peminjaman->tgl_rencana_kembali;

            $peminjaman->status = $request->status;
            $peminjaman->tgl_pinjam = $tglPinjam;
            $peminjaman->tgl_rencana_kembali = $tglRencana;
            $peminjaman->tgl_kembali_aktual = $request->tgl_kembali_aktual;
            $peminjaman->petugas_pemberi = $request->petugas_pemberi;
            $peminjaman->petugas_penerima = $request->petugas_penerima;
            $peminjaman->keperluan = $request->keperluan;
            $peminjaman->save();

            if ($request->status === 'Dikembalikan' && $peminjaman->id_barang) {
                Barang::where('id_barang', $peminjaman->id_barang)
                    ->update(['status_barang' => 'Tersedia']);
            }

            DB::commit();

            return redirect()->route('admin.peminjaman.index')
                ->with('success', 'Peminjaman berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update peminjaman error: ' . $e->getMessage());
            return back()->withErrors(['msg' => 'Terjadi kesalahan saat menyimpan data.']);
        }
    }

    // Hapus peminjaman
    public function destroy($id_pinjam)
    {
        $peminjaman = Peminjaman::where('id_pinjam', $id_pinjam)->firstOrFail();
        $peminjaman->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }

    // API: Ambil daftar barang berdasarkan jenis
    public function getBarangByJenis($jenisId)
    {
        $barang = Barang::where('id_jenis', $jenisId)->get();
        return response()->json($barang);
    }

    // API: Tampilkan detail peminjaman
    public function show($id_pinjam)
    {
        try {
            $peminjaman = Peminjaman::with('barang')->where('id_pinjam', $id_pinjam)->firstOrFail();
            return response()->json(['success' => true, 'data' => $peminjaman]);
        } catch (\Exception $e) {
            Log::error('Show peminjaman error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Data peminjaman tidak ditemukan'], 404);
        }
    }
}
