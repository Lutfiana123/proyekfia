@extends('layouts.admin')

@section('title', 'Admin - Kelola Kerusakan')

@section('content')
{{-- Header Section --}}
<div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 rounded-2xl shadow-2xl p-8 mb-8 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2px, rgba(255,255,255,.1) 2px, rgba(255,255,255,.1) 4px);"></div>
    </div>

    <div class="relative z-10">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center space-y-4 lg:space-y-0">
            <div class="flex items-center space-x-4">
                <div class="bg-white bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                    <i class="fas fa-user-shield text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold mb-2">Kelola Laporan Kerusakan</h1>
                    <p class="text-blue-100 text-lg">Verifikasi dan tindak lanjut laporan kerusakan perangkat IT</p>
                    <div class="flex items-center mt-2 text-sm text-blue-200">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        {{ now()->format('d F Y, H:i') }} WIB
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                {{-- Stats Cards --}}
                <div class="flex space-x-3">
                    <div class="bg-white bg-opacity-15 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-blue-200">Total</div>
                        <div class="text-xl font-bold">{{ $kerusakan->total() }}</div>
                    </div>
                    <div class="bg-yellow-500 bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-yellow-200">Diajukan</div>
                        <div class="text-xl font-bold">{{ $kerusakan->where('status', 'diajukan')->count() }}</div>
                    </div>
                    <div class="bg-blue-500 bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-blue-200">Proses</div>
                        <div class="text-xl font-bold">{{ $kerusakan->where('status', 'proses_perbaikan')->count() }}</div>
                    </div>
                    <div class="bg-green-500 bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-green-200">Selesai</div>
                        <div class="text-xl font-bold">{{ $kerusakan->where('status', 'selesai')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Alert Messages --}}
@if(session('success'))
<div class="bg-gradient-to-r from-green-400 to-green-500 text-white px-6 py-4 rounded-xl mb-6 shadow-lg animate-pulse">
    <div class="flex items-center">
        <i class="fas fa-check-circle text-2xl mr-3"></i>
        <div>
            <div class="font-semibold">Berhasil!</div>
            <div>{{ session('success') }}</div>
        </div>
    </div>
</div>
@endif

{{-- Filter and Search --}}
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 mb-8 border border-gray-100 dark:border-gray-700">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center space-y-4 lg:space-y-0">
        <div class="flex-1 max-w-md">
            <div class="relative group">
                <input type="text" id="globalSearch"
                    class="w-full pl-12 pr-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl"
                    placeholder="Cari ID, Pelapor, Barang...">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
        </div>

        <div class="flex flex-wrap items-center space-x-4">
            <select id="statusFilter" class="border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-lg px-3 py-2">
                <option value="">Semua Status</option>
                <option value="diajukan">Diajukan</option>
                <option value="proses_perbaikan">Proses Perbaikan</option>
                <option value="selesai">Selesai</option>
            </select>

            <button onclick="exportData()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-file-export mr-2"></i>Export
            </button>
        </div>
    </div>
</div>

{{-- Main Table --}}
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
    <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Daftar Laporan Kerusakan</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[1600px]" id="dataTable">
            {{-- HEADER TABLE FULL --}}
            <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0 z-10 shadow-sm">
                <tr>
                    <th>No</th>
                    <th>ID Rusak</th>
                    <th>Nama</th>
                    <th>ID Barang</th>
                    <th>NIP</th>
                    <th>Bidang</th>
                    <th>ID Jenis</th>
                    <th>Nama Barang</th>
                    <th>Lokasi</th>
                    <th>Petugas Penerima</th>
                    <th>Tgl Kembali</th>
                    <th>Tgl Lapor</th>
                    <th>Deskripsi Rusak</th>
                    <th>Catatan Perbaikan</th>
                    <th>Petugas Kembali</th>
                    <th>Petugas Perbaikan</th>
                    <th>Level</th>
                    <th>Penanganan</th>
                    <th>Status</th>
                    <th>Unduh Cetak</th>
                    <th>Gambar</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            {{-- BODY TABLE FULL --}}
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @foreach($kerusakan as $item)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->id_rusak }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->id_barang }}</td>
                    <td>{{ $item->nip }}</td>
                    <td>{{ $item->bidang }}</td>
                    <td>{{ $item->id_jenis }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->petugas_penerima }}</td>

                    <td>{{ $item->tgl_kembali ? \Carbon\Carbon::parse($item->tgl_kembali)->format('d/m/Y H:i') : '-' }}</td>

                    <td>{{ $item->tgl_lapor ? \Carbon\Carbon::parse($item->tgl_lapor)->format('d/m/Y H:i') : '-' }}</td>

                    <td>{{ Str::limit($item->deskripsi_rusak, 40) }}</td>

                    <td>{{ Str::limit($item->catatan_perbaikan, 40) }}</td>

                    <td>{{ $item->petugas_kembali }}</td>

                    <td>{{ $item->petugas_perbaikan }}</td>

                    <td>{{ $item->level }}</td>

                    <td>{{ $item->penanganan }}</td>

                    <td>{{ $item->status }}</td>

                    <td>{{ $item->unduh_cetak ? 'Ya' : 'Tidak' }}</td>

                    <td>
                        @if($item->gambar)
                            <img src="{{ asset('storage/kerusakan/'.$item->gambar) }}" class="w-14 h-14 rounded object-cover">
                        @else
                            -
                        @endif
                    </td>

                    <td class="text-center">
                        <div class="flex justify-center space-x-2">
                            <a href="{{ route('admin.kerusakan.edit', $item->id_rusak) }}" class="text-blue-500 p-2">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.kerusakan.show', $item->id_rusak) }}" class="text-green-500 p-2">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button onclick="confirmDelete('{{ $item->id_rusak }}','{{ $item->nama_barang }}')" 
                                    class="text-red-500 p-2">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Delete Modal --}}
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold">Konfirmasi Penghapusan</h3>
                </div>

                <p class="mb-4 text-gray-600 dark:text-gray-300">
                    Yakin ingin menghapus laporan kerusakan: <strong id="deleteItemName"></strong>?
                </p>

                <div class="flex justify-end space-x-3">
                    <button onclick="closeDeleteModal()" class="px-6 py-3 bg-gray-200 dark:bg-gray-700 rounded-xl">
                        Batal
                    </button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl">
                            Ya, Hapus
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('deleteForm').action = `/admin/kerusakan/${id}`;
    document.getElementById('deleteItemName').textContent = name;
    document.getElementById('deleteModal').classList.remove('hidden');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

function exportData() {
    window.location.href = '{{ route("admin.kerusakan.index") }}?export=excel';
}

document.getElementById('globalSearch').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tableBody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

document.getElementById('statusFilter').addEventListener('change', function() {
    const status = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tableBody tr');
    rows.forEach(row => {
        row.style.display = (!status || row.textContent.toLowerCase().includes(status)) ? '' : 'none';
    });
});
</script>

@endsection
