<?php
// app/Http/Controllers/Api/BarangController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function getBarangByJenis(Request $request)
    {
        $request->validate([
            'jenis_id' => 'required'
        ]);

        $jenisId = $request->get('jenis_id');

        $barang = Barang::query()
            ->where('id_jenis', $jenisId)
            // ->where('status', 'OK') // OPSIONAL: kalau mau filter, sesuaikan NILAI aslinya di DB kamu
            ->select('id_barang', 'merk', 'NIB', 'pemegang')
            ->orderBy('merk')
            ->get();

        return response()->json($barang);
    }
}
