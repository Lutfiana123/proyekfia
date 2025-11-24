@extends('layouts.app')

@section('title', 'Peminjaman - SIPPTI+')

@section('content')
{{-- Header Section dengan gradient biru --}}
<div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 rounded-2xl shadow-2xl p-8 mb-8 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2px, rgba(255,255,255,.1) 2px, rgba(255,255,255,.1) 4px);"></div>
    </div>

    <div class="relative z-10">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div class="flex items-center gap-4">
                <div class="bg-white bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                    <i class="fas fa-handshake text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold mb-2">Manajemen Peminjaman</h1>
                    <p class="text-blue-100 text-lg">Kelola dan pantau data peminjaman barang IT</p>
                    <div class="flex items-center mt-2 text-sm text-blue-200">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        {{ now()->format('d F Y, H:i') }} WIB
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                {{-- Stats Cards --}}
                <div class="flex gap-3">
                    <div class="bg-white bg-opacity-15 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-blue-200">Total</div>
                        <div class="text-xl font-bold">{{ $peminjaman->total() ?? 0 }}</div>
                    </div>
                    <div class="bg-white bg-opacity-15 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-blue-200">Dipinjam</div>
                        <div class="text-xl font-bold">{{ $peminjaman->where('status', 'Dipinjam')->count() ?? 0 }}</div>
                    </div>
                    <div class="bg-white bg-opacity-15 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-blue-200">Dikembalikan</div>
                        <div class="text-xl font-bold">{{ $peminjaman->where('status', 'Dikembalikan')->count() ?? 0 }}</div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex gap-3">
                    <button onclick="location.href='{{ route('peminjaman.create') }}'"
                        class="group bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 flex items-center gap-2 transform hover:scale-105 hover:shadow-lg">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Ajukan Peminjaman</span>
                    </button>

                    <button onclick="exportData()"
                        class="group bg-green-500 bg-opacity-80 hover:bg-opacity-100 text-white px-4 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-file-export group-hover:translate-x-1 transition-transform duration-300"></i>
                    </button>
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

@if(session('error'))
<div class="bg-gradient-to-r from-red-400 to-red-500 text-white px-6 py-4 rounded-xl mb-6 shadow-lg animate-pulse">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
        <div>
            <div class="font-semibold">Error!</div>
            <div>{{ session('error') }}</div>
        </div>
    </div>
</div>
@endif

{{-- Filter and Search Controls --}}
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 mb-8 border border-gray-100 dark:border-gray-700">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center space-y-4 lg:space-y-0">
        {{-- Search Bar --}}
        <div class="flex-1 max-w-md">
            <div class="relative group">
                <input type="text" id="globalSearch"
                    class="w-full pl-12 pr-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-200 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:bg-white dark:focus:bg-gray-600 transition-all duration-300"
                    placeholder="Cari berdasarkan ID, Barang, NIP, Status...">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 dark:text-gray-500 group-focus-within:text-blue-500 transition-colors duration-300"></i>
            </div>
        </div>

        {{-- Filter Controls --}}
        <div class="flex flex-wrap items-center space-x-4">
            <div class="flex items-center space-x-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Status:</label>
                <select id="statusFilter" class="border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500 transition-colors duration-300">
                    <option value="">Semua</option>
                    <option value="Dipinjam">Dipinjam</option>
                    <option value="Dikembalikan">Dikembalikan</option>
                </select>
            </div>

            <div class="flex items-center space-x-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Unit Kerja:</label>
                <select id="unitFilter" class="border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg px-3py-2 text-sm focus:outline-none focus:border-blue-500 transition-colors duration-300">
                    <option value="">Semua</option>
                    @foreach($peminjaman->pluck('unit_kerja')->unique()->filter() as $unit)
                    <option value="{{ $unit }}">{{ $unit }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

{{-- Main Table Container --}}
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
    {{-- Table Header --}}
    <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Daftar Peminjaman Barang</h3>
                <div class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-full text-sm font-medium">
                    <span id="totalEntries">{{ $peminjaman->count() }}</span> data
                </div>
            </div>
            
            <button onclick="refreshTable()" class="text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 p-2 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900 transition-all duration-300" title="Refresh">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>

    {{-- Responsive Table dengan scrolling smooth --}}
    <div class="overflow-x-auto smooth-scroll">
        <table class="w-full min-w-[1200px]" id="dataTable">
            <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0 z-10 shadow-sm">
                <tr>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[80px]">No</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[120px]">ID Pinjam</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[180px]">Nama Peminjam</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[140px]">NIP</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[150px]">Unit Kerja</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[200px]">Barang</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[130px]">Tanggal Pinjam</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[150px]">Rencana Kembali</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[130px]">Status</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[250px]">Keperluan</th>
                    <th class="px-4 py-4 text-center text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[180px]">Opsi</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700" id="tableBody">
                @forelse($peminjaman as $index => $item)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200 animate-fadeIn" data-id="{{ $item->id_pinjam }}">
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 font-medium whitespace-nowrap">
                        {{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-4 py-4 text-sm font-semibold text-blue-600 dark:text-blue-400 whitespace-nowrap">
                        {{ $item->id_pinjam }}
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-user text-gray-400 dark:text-gray-500 text-xs"></i>
                            <span class="font-medium">{{ $item->nama_lengkap }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 font-mono whitespace-nowrap">{{ $item->nip_lengkap }}</td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 whitespace-nowrap">{{ $item->unit_kerja_lengkap }}</td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 whitespace-nowrap">
                        {{ $item->barang->merk ?? '-' }}
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 whitespace-nowrap">
                        @if($item->tgl_pinjam)
                        <div class="font-medium">{{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d/m/Y') }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('H:i') }}</div>
                        @else
                        <span class="text-gray-400 dark:text-gray-500">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 whitespace-nowrap">
                        @if($item->tgl_rencana_kembali)
                        <div class="font-medium">{{ \Carbon\Carbon::parse($item->tgl_rencana_kembali)->format('d/m/Y') }}</div>
                        @php
                        $today = \Carbon\Carbon::now();
                        $returnDate = \Carbon\Carbon::parse($item->tgl_rencana_kembali);
                        $isOverdue = $today->gt($returnDate) && $item->status == 'Dipinjam';
                        @endphp
                        @if($isOverdue)
                        <div class="text-xs text-red-500 dark:text-red-400 font-medium">Terlambat</div>
                        @else
                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($item->tgl_rencana_kembali)->format('H:i') }}</div>
                        @endif
                        @else
                        <span class="text-gray-400 dark:text-gray-500">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-sm whitespace-nowrap">
                        @php
                        $statusColors = [
                            'Dipinjam' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200',
                            'Dikembalikan' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200'
                        ];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $statusColors[$item->status] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200' }}">
                            <i class="fas fa-circle mr-1" style="font-size: 6px;"></i>
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200">
                        <div class="max-w-xs">
                            <div class="truncate" title="{{ $item->keperluan }}">
                                {{ $item->keperluan }}
                            </div>
                            @if(strlen($item->keperluan) > 50)
                            <button onclick="showFullDescription('{{ addslashes($item->keperluan) }}')"
                                class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-xs mt-1 whitespace-nowrap">
                                Lihat selengkapnya
                            </button>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-4 text-center whitespace-nowrap">
                        <div class="flex justify-center items-center">
                            <div class="flex bg-gray-100 dark:bg-gray-700 rounded-lg p-1">
                                {{-- Edit Button --}}
                                <a href="{{ route('peminjaman.edit', $item->id_pinjam) }}"
                                    class="text-blue-500 hover:text-white hover:bg-blue-500 p-2 rounded-md transition-all duration-300 group"
                                    title="Edit Peminjaman">
                                    <i class="fas fa-edit group-hover:scale-110 transition-transform duration-300"></i>
                                </a>

                                {{-- Download PDF Button --}}
                                <a href="{{ route('peminjaman.unduh', $item->id_pinjam) }}"
                                    class="text-green-500 hover:text-white hover:bg-green-500 p-2 rounded-md transition-all duration-300 group ml-1"
                                    target="_blank" title="Download Laporan PDF">
                                    <i class="fas fa-download group-hover:scale-110 transition-transform duration-300"></i>
                                </a>

                                {{-- Print Button --}}
                                <a href="{{ route('peminjaman.report', $item->id_pinjam) }}" target="_blank"
                                    class="text-purple-500 hover:text-white hover:bg-purple-500 p-2 rounded-md transition-all duration-300 group ml-1"
                                    title="Print Laporan (Cetak)">
                                    <i class="fas fa-print group-hover:scale-110 transition-transform duration-300"></i>
                                </a>

                                {{-- Delete Button --}}
                                <button onclick="confirmDelete('{{ $item->id_pinjam }}', '{{ $item->nama_lengkap }}')"
                                    class="text-red-500 hover:text-white hover:bg-red-500 p-2 rounded-md transition-all duration-300 group ml-1"
                                    title="Hapus Peminjaman">
                                    <i class="fas fa-trash group-hover:scale-110 transition-transform duration-300"></i>
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center space-y-4">
                            <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                                <i class="fas fa-handshake text-3xl text-gray-400 dark:text-gray-500"></i>
                            </div>
                            <div class="text-center">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-200 mb-2">Tidak ada data</h3>
                                <p class="text-gray-500 dark:text-gray-400 mb-4">Belum ada data peminjaman yang tercatat</p>
                                <button onclick="location.href='{{ route('peminjaman.create') }}'"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold transition-colors duration-300">
                                    <i class="fas fa-plus mr-2"></i>
                                    Ajukan Peminjaman Pertama
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($peminjaman->hasPages())
    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-3 sm:space-y-0">
            <div class="text-sm text-gray-700 dark:text-gray-300">
                Menampilkan {{ $peminjaman->firstItem() ?? 0 }} - {{ $peminjaman->lastItem() ?? 0 }}
                dari {{ $peminjaman->total() }} hasil
            </div>
            <div class="flex justify-center">
                {{ $peminjaman->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

{{-- Delete Modal --}}
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 animate-fadeIn">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full mx-4 transform scale-95 transition-all duration-300" id="deleteModalContent">
            <div class="p-6">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">Konfirmasi Penghapusan</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Tindakan ini tidak dapat dibatalkan</p>
                    </div>
                </div>

                <div class="mb-6">
                    <p class="text-gray-600 dark:text-gray-300 mb-4">Apakah Anda yakin ingin menghapus data peminjaman ini?</p>
                    <div class="bg-red-50 dark:bg-red-900/30 border-l-4 border-red-400 p-4 rounded">
                        <div class="flex">
                            <i class="fas fa-info-circle text-red-400 mr-2 mt-1"></i>
                            <div>
                                <p class="text-sm text-red-800 dark:text-red-200">
                                    Peminjaman oleh <strong id="deleteItemName">Peminjam</strong> akan dihapus secara permanen.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <button onclick="closeDeleteModal()"
                        class="px-6 py-3 text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl font-semibold transition-all duration-300">
                        Batal
                    </button>
                    <form id="deleteForm" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl font-semibold transition-all duration-300">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Description Modal --}}
<div id="descriptionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-2xl w-full mx-4">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">Detail Keperluan Peminjaman</h3>
                    <button onclick="closeDescriptionModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <p id="fullDescription" class="text-gray-700 dark:text-gray-200 leading-relaxed"></p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Search and filter functionality
    document.getElementById('globalSearch').addEventListener('input', function() {
        performSearch(this.value);
    });

    document.getElementById('statusFilter').addEventListener('change', function() {
        filterByStatus(this.value);
    });

    document.getElementById('unitFilter').addEventListener('change', function() {
        filterByUnit(this.value);
    });

    function performSearch(searchTerm) {
        const filter = searchTerm.toLowerCase().trim();
        const rows = document.querySelectorAll('#tableBody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            if (row.children.length === 1 && row.children[0].colSpan > 1) return;

            let shouldShow = false;
            const cells = row.querySelectorAll('td');

            for (let cell of cells) {
                const text = cell.textContent.toLowerCase();
                if (text.includes(filter)) {
                    shouldShow = true;
                    break;
                }
            }

            row.style.display = shouldShow ? '' : 'none';
            if (shouldShow) visibleCount++;
        });

        document.getElementById('totalEntries').textContent = visibleCount;
    }

    function filterByStatus(status) {
        const rows = document.querySelectorAll('#tableBody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            if (row.children.length === 1 && row.children[0].colSpan > 1) return;

            const statusCell = row.querySelector('td:nth-child(9)');
            if (!statusCell) return;

            const shouldShow = !status || statusCell.textContent.toLowerCase().includes(status.toLowerCase());
            row.style.display = shouldShow ? '' : 'none';
            if (shouldShow) visibleCount++;
        });

        document.getElementById('totalEntries').textContent = visibleCount;
    }

    function filterByUnit(unit) {
        const rows = document.querySelectorAll('#tableBody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            if (row.children.length === 1 && row.children[0].colSpan > 1) return;

            const unitCell = row.querySelector('td:nth-child(5)');
            if (!unitCell) return;

            const shouldShow = !unit || unitCell.textContent.includes(unit);
            row.style.display = shouldShow ? '' : 'none';
            if (shouldShow) visibleCount++;
        });

        document.getElementById('totalEntries').textContent = visibleCount;
    }

    function refreshTable() {
        location.reload();
    }

    function exportData() {
        const rows = document.querySelectorAll('#tableBody tr');
        let csvContent = "ID Pinjam,Nama,NIP,Unit Kerja,Barang,Tanggal Pinjam,Rencana Kembali,Status,Keperluan\n";

        rows.forEach(row => {
            if (row.style.display !== 'none' && row.children.length > 1) {
                const cells = row.querySelectorAll('td');
                const data = [
                    cells[1]?.textContent.trim() || '',
                    cells[2]?.textContent.trim() || '',
                    cells[3]?.textContent.trim() || '',
                    cells[4]?.textContent.trim() || '',
                    cells[5]?.textContent.trim() || '',
                    cells[6]?.textContent.trim() || '',
                    cells[7]?.textContent.trim() || '',
                    cells[8]?.textContent.trim() || '',
                    cells[9]?.textContent.trim() || ''
                ];
                csvContent += data.map(field => `"${field}"`).join(',') + '\n';
            }
        });

        const blob = new Blob([csvContent], {type: 'text/csv'});
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `laporan_peminjaman_${new Date().toISOString().slice(0,10)}.csv`;
        a.click();
        window.URL.revokeObjectURL(url);
    }

    function confirmDelete(id, itemName) {
        document.getElementById('deleteForm').action = `/peminjaman/${id}`;
        document.getElementById('deleteItemName').textContent = itemName;

        const modal = document.getElementById('deleteModal');
        const content = document.getElementById('deleteModalContent');

        modal.classList.remove('hidden');
        setTimeout(() => {
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }, 10);
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        const content = document.getElementById('deleteModalContent');

        content.classList.remove('scale-100');
        content.classList.add('scale-95');

        setTimeout(() => modal.classList.add('hidden'), 300);
    }

    function showFullDescription(description) {
        document.getElementById('fullDescription').textContent = description;
        document.getElementById('descriptionModal').classList.remove('hidden');
    }

    function closeDescriptionModal() {
        document.getElementById('descriptionModal').classList.add('hidden');
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDeleteModal();
            closeDescriptionModal();
        }
    });

    // Close modal on outside click
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });

    document.getElementById('descriptionModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDescriptionModal();
        }
    });
</script>
@endpush

@push('styles')
<style>
    .animate-fadeIn {
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Smooth scrolling untuk tabel */
    .smooth-scroll {
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
    }

    /* Custom scrollbar yang lebih smooth */
    .smooth-scroll::-webkit-scrollbar {
        height: 12px;
        width: 12px;
    }

    .smooth-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    .smooth-scroll::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        border-radius: 10px;
        border: 2px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .smooth-scroll::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        transform: scale(1.1);
    }

    .smooth-scroll::-webkit-scrollbar-corner {
        background: transparent;
    }

    /* Dark mode scrollbar */
    .dark .smooth-scroll::-webkit-scrollbar-track {
        background: #374151;
    }

    .dark .smooth-scroll::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #60a5fa, #a78bfa);
        border: 2px solid #374151;
    }

    .dark .smooth-scroll::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    }

    /* Optimasi performa untuk tabel besar */
    #dataTable {
        transform: translateZ(0);
        backface-visibility: hidden;
        perspective: 1000;
    }

    /* Smooth transitions untuk semua elemen */
    * {
        transition-property: color, background-color, border-color, transform, opacity;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 200ms;
    }

    /* Hover effects yang smooth */
    tr {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Loading state */
    .loading {
        opacity: 0.6;
        pointer-events: none;
    }

    /* Print styles */
    @media print {
        .no-print {
            display: none !important;
        }
        
        .smooth-scroll {
            overflow: visible !important;
        }
    }

    /* Mobile optimization */
    @media (max-width: 768px) {
        .smooth-scroll {
            scroll-behavior: smooth;
        }
        
        .smooth-scroll::-webkit-scrollbar {
            height: 6px;
        }
    }
</style>
@endpush
@endsection