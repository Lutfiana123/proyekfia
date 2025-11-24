@extends('layouts.admin')

@section('title', 'Admin - Kelola Peminjaman')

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
                    <i class="fas fa-clipboard-list text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold mb-2">Kelola Peminjaman Barang</h1>
                    <p class="text-blue-100 text-lg">Monitoring dan verifikasi peminjaman barang</p>
                    <div class="flex items-center mt-2 text-sm text-blue-200">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        {{ now()->format('d F Y, H:i') }} WIB
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="flex space-x-3">
                <div class="bg-white bg-opacity-15 backdrop-blur-sm px-4 py-2 rounded-xl">
                    <div class="text-xs text-blue-200">Total</div>
                    <div class="text-xl font-bold">{{ $peminjaman->total() }}</div>
                </div>
                <div class="bg-yellow-500 bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-xl">
                    <div class="text-xs text-yellow-200">Diajukan</div>
                    <div class="text-xl font-bold">{{ $peminjaman->where('status', 'Diajukan')->count() }}</div>
                </div>
                <div class="bg-blue-500 bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-xl">
                    <div class="text-xs text-blue-200">Dipinjam</div>
                    <div class="text-xl font-bold">{{ $peminjaman->where('status', 'Dipinjam')->count() }}</div>
                </div>
                <div class="bg-green-500 bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-xl">
                    <div class="text-xs text-green-200">Dikembalikan</div>
                    <div class="text-xl font-bold">{{ $peminjaman->where('status', 'Dikembalikan')->count() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Alert --}}
@if(session('success'))
<div class="bg-gradient-to-r from-green-400 to-green-500 text-white px-6 py-4 rounded-xl mb-6 shadow-lg">
    <div class="flex items-center">
        <i class="fas fa-check-circle text-2xl mr-3"></i>
        <div>
            <div class="font-semibold">Berhasil!</div>
            <div>{{ session('success') }}</div>
        </div>
    </div>
</div>
@endif

{{-- Search & Filter --}}
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 mb-8 border border-gray-100 dark:border-gray-700">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center space-y-4 lg:space-y-0">
        <div class="flex-1 max-w-md">
            <div class="relative group">
                <input type="text" id="globalSearch"
                    class="w-full pl-12 pr-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl"
                    placeholder="Cari ID, Nama, Barang...">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
        </div>

        <div class="flex flex-wrap items-center space-x-4">
            <select id="statusFilter"
                class="border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-lg px-3 py-2">
                <option value="">Semua Status</option>
                <option value="Diajukan">Diajukan</option>
                <option value="Dipinjam">Dipinjam</option>
                <option value="Dikembalikan">Dikembalikan</option>
            </select>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
    <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 px-6 py-4 border-b">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
            Daftar Peminjaman Barang
        </h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[1300px]" id="dataTable">
            <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0 shadow-sm">
                <tr>
                    <th class="px-4 py-4">No</th>
                    <th class="px-4 py-4">ID Pinjam</th>
                    <th class="px-4 py-4">NIP</th>
                    <th class="px-4 py-4">Nama</th>
                    <th class="px-4 py-4">Unit Kerja</th>
                    <th class="px-4 py-4">ID Barang</th>
                    <th class="px-4 py-4">Nama Barang</th>
                    <th class="px-4 py-4">Tgl Pinjam</th>
                    <th class="px-4 py-4">Tgl Rencana Kembali</th>
                    <th class="px-4 py-4">Keperluan</th>
                    <th class="px-4 py-4">Status</th>
                    <th class="px-4 py-4">Pemberi</th>
                    <th class="px-4 py-4">Penerima</th>
                    <th class="px-4 py-4">Catatan</th>
                    <th class="px-4 py-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="tableBody" class="divide-y dark:divide-gray-700">
                @forelse($peminjaman as $item)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-4">{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}</td>
                    <td class="px-4 py-4 font-semibold text-blue-600">{{ $item->id_pinjam }}</td>
                    <td class="px-4 py-4">{{ $item->nip }}</td>
                    <td class="px-4 py-4">{{ $item->nama }}</td>
                    <td class="px-4 py-4">{{ $item->unit_kerja }}</td>
                    <td class="px-4 py-4">{{ $item->id_barang }}</td>
                    <td class="px-4 py-4">{{ $item->nama_barang }}</td>
                    <td class="px-4 py-4">{{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d M Y') }}</td>
                    <td class="px-4 py-4">{{ \Carbon\Carbon::parse($item->tgl_rencana_kembali)->format('d M Y') }}</td>
                    <td class="px-4 py-4">{{ $item->keperluan }}</td>

                    {{-- Status --}}
                    <td class="px-4 py-4">
                        @php
                            $badges = [
                                'Diajukan' => 'bg-yellow-100 text-yellow-800',
                                'Dipinjam' => 'bg-blue-100 text-blue-800',
                                'Dikembalikan' => 'bg-green-100 text-green-800'
                            ];
                            $class = $badges[$item->status] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $class }}">
                            {{ $item->status }}
                        </span>
                    </td>

                    <td class="px-4 py-4">{{ $item->petugas_pemberi }}</td>
                    <td class="px-4 py-4">{{ $item->petugas_penerima }}</td>
                    <td class="px-4 py-4">{{ $item->catatan }}</td>

                    <td class="px-4 py-4 text-center">
                        <div class="flex justify-center space-x-2">
                            <a href="{{ route('admin.peminjaman.edit', $item->id_pinjam) }}"
                                class="text-blue-500 hover:text-white hover:bg-blue-500 p-2 rounded-md"
                                title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.peminjaman.show', $item->id_pinjam) }}"
                                class="text-green-500 hover:text-white hover:bg-green-500 p-2 rounded-md"
                                title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button onclick="confirmDelete('{{ $item->id_pinjam }}')"
                                class="text-red-500 hover:text-white hover:bg-red-500 p-2 rounded-md"
                                title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="15" class="px-6 py-12 text-center text-gray-500">
                        Tidak ada data peminjaman
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($peminjaman->hasPages())
    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t">
        <div class="flex justify-between items-center">
            <div class="text-sm">
                Menampilkan {{ $peminjaman->firstItem() }} - {{ $peminjaman->lastItem() }} dari {{ $peminjaman->total() }} data
            </div>
            <div>{{ $peminjaman->links() }}</div>
        </div>
    </div>
    @endif
</div>

{{-- DELETE MODAL --}}
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full p-6">
            <h3 class="text-xl font-bold mb-4">Konfirmasi Penghapusan</h3>
            <p class="mb-6">Apakah Anda yakin ingin menghapus data ini?</p>
            <div class="flex justify-end space-x-3">
                <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    document.getElementById('deleteForm').action = `/admin/peminjaman/${id}`;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

document.getElementById('globalSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tableBody tr');
    rows.forEach(r => r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none');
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
