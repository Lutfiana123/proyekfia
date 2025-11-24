<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search global
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'LIKE', "%{$search}%")
                  ->orWhere('merk', 'LIKE', "%{$search}%")
                  ->orWhere('id_barang', 'LIKE', "%{$search}%")
                  ->orWhere('jenis_barang', 'LIKE', "%{$search}%");
            });
        }

        $barang = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|unique:barang,id_barang',
            'nama_barang' => 'required|string|max:255',
            'merk' => 'nullable|string|max:100',
            'jenis_barang' => 'nullable|string|max:100',
            'status' => 'required|string',
            'keterangan' => 'nullable|string|max:2000',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'merk' => 'nullable|string|max:100',
            'jenis_barang' => 'nullable|string|max:100',
            'status' => 'required|string',
            'keterangan' => 'nullable|string|max:2000',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }

    // Untuk dropdown peminjaman
    public function barangTersedia()
    {
        return Barang::where('status', 'Tersedia')->get();
    }
}
