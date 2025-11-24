<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gangguan;
use App\Models\Barang;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GangguanController extends Controller
{
    // ============================
    // INDEX
    // ============================
    public function index(Request $request)
    {
        $query = Gangguan::query();

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter jenis laporan
        if ($request->filled('jenis_laporan')) {
            $query->where('jenis_laporan', $request->jenis_laporan);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_gangguan', 'like', "%$search%")
                  ->orWhere('nama', 'like', "%$search%")
                  ->orWhere('nip', 'like', "%$search%")
                  ->orWhere('deskripsi_gangguan', 'like', "%$search%");
            });
        }

        // Sorting
        $gangguanList = $query->orderBy(
                $request->get('sort_by', 'tanggal_lapor'),
                $request->get('sort_order', 'desc')
            )
            ->paginate(15);

        // Statistik
        $stats = [
            'total'             => Gangguan::count(),
            'diajukan'          => Gangguan::where('status', 'Diajukan')->count(),
            'proses_perbaikan'  => Gangguan::where('status', 'Proses Perbaikan')->count(),
            'selesai'           => Gangguan::where('status', 'Selesai')->count(),
        ];

        return view('admin.gangguan.index', compact('gangguanList', 'stats'));
    }

    // ============================
    // CREATE
    // ============================
    public function create()
    {
        return view('admin.gangguan.create', [
            'pegawaiList' => Pegawai::all(),
            'barangList'  => Barang::all(), 
        ]);
    }

    // ============================
    // STORE
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'nama'              => 'required|string|max:255',
            'nip'               => 'required|string|max:18',
            'unit_kerja'        => 'nullable|string|max:150',
            'jenis_laporan'     => 'required|in:gangguan_jaringan,setting_jaringan,gangguan_perangkat',
            'id_barang'         => 'nullable|string|max:18',
            'jenis_barang'      => 'nullable|string|max:100',
            'deskripsi_gangguan'=> 'required|string',
            'lokasi_perangkat'  => 'nullable|string|max:150',
            'tanggal_lapor'     => 'required|date',
            'status'            => 'required|in:Diajukan,Proses Perbaikan,Selesai',
        ]);

        try {
            DB::beginTransaction();

            $last = Gangguan::where('id_gangguan', 'LIKE', 'GNG-'.date('ymd').'%')
                ->orderBy('id_gangguan', 'desc')
                ->first();

            $idGangguan = $last
                ? 'GNG-'.date('ymd').'-'.str_pad(intval(substr($last->id_gangguan, -3)) + 1, 3, '0', STR_PAD_LEFT)
                : 'GNG-'.date('ymd').'-001';

            $data = $request->all();
            $data['id_gangguan'] = $idGangguan;

            Gangguan::create($data);

            DB::commit();

            return redirect()->route('admin.gangguan.index')
                ->with('success', 'Laporan gangguan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return back()->with('error', 'Gagal membuat laporan gangguan');
        }
    }

    // ============================
    // SHOW
    // ============================
    public function show($id)
    {
        $gangguan = Gangguan::findOrFail($id);
        return view('admin.gangguan.show', compact('gangguan'));
    }

    // ============================
    // EDIT
    // ============================
    public function edit($id)
    {
        $gangguan = Gangguan::findOrFail($id);
        return view('admin.gangguan.edit', [
            'gangguan'   => $gangguan,
            'pegawaiList'=> Pegawai::all(),
            'barangList' => Barang::all(),
        ]);
    }

    // ============================
    // UPDATE
    // ============================
    public function update(Request $request, $id)
    {
        $gangguan = Gangguan::findOrFail($id);

        $request->validate([
            'nama'              => 'required|string|max:255',
            'nip'               => 'required|string|max:18',
            'unit_kerja'        => 'nullable|string|max:150',
            'jenis_laporan'     => 'required|in:gangguan_jaringan,setting_jaringan,gangguan_perangkat',
            'id_barang'         => 'nullable|string|max:18',
            'jenis_barang'      => 'nullable|string|max:100',
            'deskripsi_gangguan'=> 'required|string',
            'lokasi_perangkat'  => 'nullable|string|max:150',
            'status'            => 'required|in:Diajukan,Proses Perbaikan,Selesai',
        ]);

        try {
            $gangguan->update($request->all());

            return redirect()->route('admin.gangguan.index')
                ->with('success', 'Laporan gangguan berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return back()->with('error', 'Gagal memperbarui laporan gangguan');
        }
    }

    // ============================
    // DELETE
    // ============================
    public function destroy($id)
    {
        $gangguan = Gangguan::findOrFail($id);
        $gangguan->delete();

        return redirect()->route('admin.gangguan.index')
            ->with('success', 'Laporan gangguan berhasil dihapus!');
    }
}
