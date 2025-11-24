<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kerusakan;
use App\Models\JenisBarang;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KerusakanController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data + relasi yang diperlukan
        $query = Kerusakan::with([
            'barang',
            'barang.jenisBarang'
        ]);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id_rusak', 'LIKE', "%{$search}%")
                    ->orWhere('nama', 'LIKE', "%{$search}%")
                    ->orWhere('nip', 'LIKE', "%{$search}%")
                    ->orWhere('bidang', 'LIKE', "%{$search}%")
                    ->orWhere('deskripsi_rusak', 'LIKE', "%{$search}%")
                    ->orWhere('catatan_perbaikan', 'LIKE', "%{$search}%")
                    ->orWhere('lokasi', 'LIKE', "%{$search}%")
                    ->orWhere('petugas_penerima', 'LIKE', "%{$search}%")
                    ->orWhere('petugas_kembali', 'LIKE', "%{$search}%")
                    ->orWhere('petugas_perbaikan', 'LIKE', "%{$search}%")
                    ->orWhere('status', 'LIKE', "%{$search}%")
                    ->orWhere('level', 'LIKE', "%{$search}%");
            });
        }

        // Urutkan terbaru berdasarkan tanggal lapor
        $kerusakan = $query->orderBy('tgl_lapor', 'desc')->paginate(10);

        // Statistik dashboard
        $stats = [
            'total' => Kerusakan::count(),
            'pending' => Kerusakan::where('status', 'Pending')->count(),
            'proses' => Kerusakan::where('status', 'Proses')->count(),
            'selesai' => Kerusakan::where('status', 'Selesai')->count(),
        ];

        return view('admin.kerusakan.index', compact('kerusakan', 'stats'));
    }

    public function create()
    {
        $jenisBarangList = JenisBarang::all();
        return view('admin.kerusakan.create', compact('jenisBarangList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required',
            'tgl_lapor' => 'nullable|date',
            'deskripsi_rusak' => 'required|string|max:5000',
            'level' => 'nullable|string',
            'status' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'nama' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:255',
            'bidang' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'petugas_penerima' => 'nullable|string|max:255',
        ]);

        $data = $request->except('gambar');

        // Upload gambar
        if ($request->hasFile('gambar')) {
            $fileName = time() . '_' . $request->file('gambar')->getClientOriginalName();
            $data['gambar'] = $request->file('gambar')->storeAs('kerusakan', $fileName, 'public');
        }

        $data['tgl_lapor'] = $data['tgl_lapor'] ?? now();

        Kerusakan::create($data);

        return redirect()->route('admin.kerusakan.index')
            ->with('success', 'Data kerusakan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kerusakan = Kerusakan::with(['barang.jenisBarang'])->findOrFail($id);
        return view('admin.kerusakan.show', compact('kerusakan'));
    }

    public function edit($id)
    {
        $kerusakan = Kerusakan::with(['barang'])->findOrFail($id);
        $jenisBarangList = JenisBarang::all();
        $barangList = Barang::where('id_jenis', $kerusakan->barang->id_jenis ?? null)->get();

        return view('admin.kerusakan.edit', compact('kerusakan', 'jenisBarangList', 'barangList'));
    }

    public function update(Request $request, $id)
    {
        $kerusakan = Kerusakan::findOrFail($id);

        $request->validate([
            'id_barang' => 'required',
            'deskripsi_rusak' => 'required|string|max:5000',
            'level' => 'nullable|string',
            'status' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'petugas_penerima' => 'nullable|string|max:255',
            'petugas_kembali' => 'nullable|string|max:255',
            'petugas_perbaikan' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $data = $request->except('gambar');

        // Gambar baru
        if ($request->hasFile('gambar')) {
            if ($kerusakan->gambar && Storage::disk('public')->exists($kerusakan->gambar)) {
                Storage::disk('public')->delete($kerusakan->gambar);
            }

            $fileName = time() . '_' . $request->file('gambar')->getClientOriginalName();
            $data['gambar'] = $request->file('gambar')->storeAs('kerusakan', $fileName, 'public');
        }

        // Jika status berubah ke selesai → catat tanggal kembali
        if ($request->status == 'Selesai' && $kerusakan->status != 'Selesai') {
            $data['tgl_kembali'] = now();
        }

        $kerusakan->update($data);

        return redirect()->route('admin.kerusakan.index')
            ->with('success', 'Data kerusakan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kerusakan = Kerusakan::findOrFail($id);

        if ($kerusakan->gambar && Storage::disk('public')->exists($kerusakan->gambar)) {
            Storage::disk('public')->delete($kerusakan->gambar);
        }

        $kerusakan->delete();

        return redirect()->route('admin.kerusakan.index')
            ->with('success', 'Data kerusakan berhasil dihapus.');
    }
}
