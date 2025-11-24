@extends('layouts.app')

@section('title', 'Gangguan IT - SIPPTI+')

@section('content')
{{-- Header Section dengan gradient merah/orange --}}
<div class="bg-gradient-to-r from-red-600 via-orange-600 to-yellow-600 rounded-2xl shadow-2xl p-8 mb-8 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2px, rgba(255,255,255,.1) 2px, rgba(255,255,255,.1) 4px);"></div>
    </div>

    <div class="relative z-10">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center space-y-4 lg:space-y-0">
            <div class="flex items-center space-x-4">
                <div class="bg-white bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                    <i class="fas fa-exclamation-triangle text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold mb-2">Manajemen Gangguan IT</h1>
                    <p class="text-orange-100 text-lg">Kelola dan pantau laporan gangguan dan permintaan IT</p>
                    <div class="flex items-center mt-2 text-sm text-orange-200">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        {{ now()->format('d F Y, H:i') }} WIB
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                {{-- Stats Cards --}}
                <div class="flex space-x-3">
                    <div class="bg-white bg-opacity-15 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-orange-200">Total Gangguan</div>
                        <div class="text-xl font-bold">{{ $total }}</div>
                    </div>
                    <div class="bg-white bg-opacity-15 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-orange-200">Diajukan</div>
                        <div class="text-xl font-bold">{{ $pending }}</div>
                    </div>
                    <div class="bg-white bg-opacity-15 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-orange-200">Selesai</div>
                        <div class="text-xl font-bold">{{ $proses }}</div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex space-x-3">
                    <button onclick="location.href='{{ route('gangguan.create') }}'"
                        class="group bg-white bg-opacity-20 hover:bg-opacity-30 backdrop-blur-sm text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 flex items-center space-x-2 transform hover:scale-105 hover:shadow-lg">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Lapor Gangguan</span>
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
                    class="w-full pl-12 pr-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-200 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:border-red-500 focus:bg-white dark:focus:bg-gray-600 transition-all duration-300"
                    placeholder="Cari berdasarkan ID, Nama, Jenis, Status...">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 dark:text-gray-500 group-focus-within:text-red-500 transition-colors duration-300"></i>
            </div>
        </div>

        {{-- Filter Controls --}}
        <div class="flex flex-wrap items-center space-x-4">
            <div class="flex items-center space-x-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Jenis:</label>
                <select id="jenisFilter" class="border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-500 transition-colors duration-300">
                    <option value="">Semua</option>
                    <option value="gangguan_jaringan">Gangguan Jaringan</option>
                    <option value="setting_jaringan">Setting Jaringan</option>
                    <option value="gangguan_perangkat">Gangguan Perangkat</option>
                </select>
            </div>

            <div class="flex items-center space-x-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Status:</label>
                <select id="statusFilter" class="border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-red-500 transition-colors duration-300">
                    <option value="">Semua</option>
                    <option value="diajukan">Diajukan</option>
                    <option value="proses_perbaikan">Proses Perbaikan</option>
                    <option value="selesai">Selesai</option>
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
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Daftar Laporan Gangguan</h3>
                <div class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 px-3 py-1 rounded-full text-sm font-medium">
                    <span id="totalEntries">{{ $gangguan->count() }}</span> laporan
                </div>
            </div>
            
            <button onclick="refreshTable()" class="text-gray-500 dark:text-gray-400 hover:text-red-600 dark:hover:text-red-400 p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900 transition-all duration-300" title="Refresh">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>

    {{-- Responsive Table dengan scrolling smooth --}}
    <div class="overflow-x-auto smooth-scroll">
        <table class="w-full min-w-[1100px]" id="dataTable">
            <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0 z-10 shadow-sm">
                <tr>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[80px]">No</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[120px]">ID Gangguan</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[150px]">Nama</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[120px]">NIP</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[120px]">Unit Kerja</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[140px]">Jenis</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[120px]">Tanggal</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[120px]">Status</th>
                    <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[200px]">Deskripsi</th>
                    <th class="px-4 py-4 text-center text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-600 min-w-[150px]">Opsi</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700" id="tableBody">
                @forelse($gangguan as $index => $item)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200 animate-fadeIn" data-id="{{ $item->id_gangguan }}">
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 font-medium whitespace-nowrap">
                        {{ ($gangguan->currentPage() - 1) * $gangguan->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-4 py-4 text-sm font-semibold text-red-600 dark:text-red-400 whitespace-nowrap">
                        {{ $item->id_gangguan }}
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-user text-gray-400 text-xs"></i>
                            <span class="font-medium">{{ $item->nama }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 font-mono whitespace-nowrap">{{ $item->nip }}</td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 whitespace-nowrap">{{ $item->unit_kerja }}</td>
                    <td class="px-4 py-4 text-sm whitespace-nowrap">
                        @php
                        $jenisColors = [
                            'gangguan_jaringan' => 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200',
                            'setting_jaringan' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200',
                            'gangguan_perangkat' => 'bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200'
                        ];
                        $jenisNames = [
                            'gangguan_jaringan' => 'Gangguan Jaringan',
                            'setting_jaringan' => 'Setting Jaringan',
                            'gangguan_perangkat' => 'Gangguan Perangkat'
                        ];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $jenisColors[$item->jenis_laporan] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200' }}">
                            {{ $jenisNames[$item->jenis_laporan] ?? $item->jenis_laporan }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200 whitespace-nowrap">
                        @if($item->tanggal_lapor)
                        <div class="font-medium">{{ \Carbon\Carbon::parse($item->tanggal_lapor)->format('d/m/Y') }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($item->tanggal_lapor)->format('H:i') }}</div>
                        @else
                        <span class="text-gray-400 dark:text-gray-500">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-sm whitespace-nowrap">
                        {{-- ✅ STATUS BADGE FIXED - SAMA SEPERTI KERUSAKAN --}}
                        @php
                        // Normalize status ke lowercase dan trim
                        $normalizedStatus = strtolower(trim($item->status ?? ''));
                        
                        $statusColors = [
                            'diajukan' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200',
                            'proses_perbaikan' => 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200',
                            'selesai' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200'
                        ];
                        
                        $statusLabels = [
                            'diajukan' => 'Diajukan',
                            'proses_perbaikan' => 'Proses Perbaikan',
                            'selesai' => 'Selesai'
                        ];
                        
                        $statusIcon = [
                            'diajukan' => 'hourglass-half',
                            'proses_perbaikan' => 'tools',
                            'selesai' => 'check-circle'
                        ];
                        
                        $badgeClass = $statusColors[$normalizedStatus] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200';
                        $label = $statusLabels[$normalizedStatus] ?? ucfirst(str_replace('_', ' ', $item->status));
                        $icon = $statusIcon[$normalizedStatus] ?? 'question-circle';
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $badgeClass }}">
                            <i class="fas fa-{{ $icon }} mr-1" style="font-size: 10px;"></i>
                            {{ $label }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-200">
                        <div class="max-w-xs">
                            @php
                            $deskripsi = $item->deskripsi_gangguan ?? $item->deskripsi_setting ?? $item->deskripsi_perangkat ?? 'Tidak ada deskripsi';
                            @endphp
                            <div class="truncate" title="{{ $deskripsi }}">
                                {{ $deskripsi }}
                            </div>
                            @if(strlen($deskripsi) > 50)
                            <button onclick="showFullDescription('{{ addslashes($deskripsi) }}')"
                                class="text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 text-xs mt-1 whitespace-nowrap">
                                Lihat selengkapnya
                            </button>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-4 text-center whitespace-nowrap">
                        <div class="flex justify-center items-center">
                            <div class="flex bg-gray-100 dark:bg-gray-700 rounded-lg p-1">
                                {{-- Edit Button --}}
                                <a href="{{ route('gangguan.edit', $item->id_gangguan) }}"
                                    class="text-blue-500 hover:text-white hover:bg-blue-500 p-2 rounded-md transition-all duration-300 group"
                                    title="Edit Gangguan">
                                    <i class="fas fa-edit group-hover:scale-110 transition-transform duration-300"></i>
                                </a>

                                {{-- Download PDF Button --}}
                                <a href="{{ route('gangguan.unduh', $item->id_gangguan) }}"
                                    class="text-green-500 hover:text-white hover:bg-green-500 p-2 rounded-md transition-all duration-300 group ml-1"
                                    target="_blank" title="Download Laporan PDF">
                                    <i class="fas fa-download group-hover:scale-110 transition-transform duration-300"></i>
                                </a>

                                {{-- Print Button --}}
                                <a href="{{ route('gangguan.report', $item->id_gangguan) }}" target="_blank"
                                    class="text-purple-500 hover:text-white hover:bg-purple-500 p-2 rounded-md transition-all duration-300 group ml-1"
                                    title="Print Laporan (Cetak)">
                                    <i class="fas fa-print group-hover:scale-110 transition-transform duration-300"></i>
                                </a>

                                {{-- Delete Button --}}
                                <button onclick="confirmDelete('{{ $item->id_gangguan }}', '{{ $item->nama }}')"
                                    class="text-red-500 hover:text-white hover:bg-red-500 p-2 rounded-md transition-all duration-300 group ml-1"
                                    title="Hapus Gangguan">
                                    <i class="fas fa-trash group-hover:scale-110 transition-transform duration-300"></i>
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center space-y-4">
                            <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-3xl text-gray-400 dark:text-gray-500"></i>
                            </div>
                            <div class="text-center">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-200 mb-2">Tidak ada data</h3>
                                <p class="text-gray-500 dark:text-gray-400 mb-4">Belum ada data gangguan yang tercatat</p>
                                <button onclick="location.href='{{ route('gangguan.create') }}'"
                                    class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-semibold transition-colors duration-300">
                                    <i class="fas fa-plus mr-2"></i>
                                    Laporkan Gangguan Pertama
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
    @if($gangguan->hasPages())
    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-3 sm:space-y-0">
            <div class="text-sm text-gray-700 dark:text-gray-300">
                Menampilkan {{ $gangguan->firstItem() ?? 0 }} - {{ $gangguan->lastItem() ?? 0 }}
                dari {{ $gangguan->total() }} hasil
            </div>
            <div class="flex justify-center">
                {{ $gangguan->links() }}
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
                    <p class="text-gray-600 dark:text-gray-300 mb-4">Apakah Anda yakin ingin menghapus laporan gangguan ini?</p>
                    <div class="bg-red-50 dark:bg-red-900/30 border-l-4 border-red-400 p-4 rounded">
                        <div class="flex">
                            <i class="fas fa-info-circle text-red-400 mr-2 mt-1"></i>
                            <div>
                                <p class="text-sm text-red-800 dark:text-red-200">
                                    Gangguan <strong id="deleteItemName">Item</strong> akan dihapus secara permanen.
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
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">Detail Deskripsi Gangguan</h3>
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
    document.getElementById('globalSearch').addEventListener('input', function() {
        performSearch(this.value);
    });

    document.getElementById('jenisFilter').addEventListener('change', function() {
        filterByJenis(this.value);
    });

    document.getElementById('statusFilter').addEventListener('change', function() {
        filterByStatus(this.value);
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

    function filterByJenis(jenis) {
        const rows = document.querySelectorAll('#tableBody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            if (row.children.length === 1 && row.children[0].colSpan > 1) return;

            const jenisCell = row.querySelector('td:nth-child(6)');
            if (!jenisCell) return;

            const shouldShow = !jenis || jenisCell.textContent.toLowerCase().includes(jenis.toLowerCase().replace('_', ' '));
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

            const statusCell = row.querySelector('td:nth-child(8)');
            if (!statusCell) return;

            const shouldShow = !status || statusCell.textContent.toLowerCase().includes(status.toLowerCase().replace('_', ' '));
            row.style.display = shouldShow ? '' : 'none';
            if (shouldShow) visibleCount++;
        });

        document.getElementById('totalEntries').textContent = visibleCount;
    }

    function refreshTable() {
        location.reload();
    }

    function confirmDelete(id, itemName) {
        document.getElementById('deleteForm').action = `/gangguan/${id}`;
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

    function exportData() {
        // Export ke CSV sederhana
        const rows = document.querySelectorAll('#tableBody tr');
        let csvContent = "ID Gangguan,Nama,NIP,Unit Kerja,Jenis,Tanggal Lapor,Status,Deskripsi\n";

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
                    cells[8]?.textContent.trim() || ''
                ];
                csvContent += data.map(field => `"${field}"`).join(',') + '\n';
            }
        });

        const blob = new Blob([csvContent], {type: 'text/csv'});
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `laporan_gangguan_${new Date().toISOString().slice(0,10)}.csv`;
        a.click();
        window.URL.revokeObjectURL(url);
    }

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
        background: #fef2f2;
        border-radius: 10px;
    }

    .smooth-scroll::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #ef4444, #f97316);
        border-radius: 10px;
        border: 2px solid #fef2f2;
        transition: all 0.3s ease;
    }

    .smooth-scroll::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #dc2626, #ea580c);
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
        background: linear-gradient(135deg, #f87171, #fb923c);
        border: 2px solid #374151;
    }

    .dark .smooth-scroll::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #ef4444, #f97316);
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
        .smooth-scroll::-webkit-scrollbar {
            height: 6px;
        }
        
        .smooth-scroll::-webkit-scrollbar-thumb {
            border-width: 1px;
        }
    }

    /* Hover effects */
    .smooth-scroll:hover::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #ea580c, #dc2626);
    }

    /* Firefox scrollbar */
    @supports (scrollbar-color: auto) {
        .smooth-scroll {
            scrollbar-color: #f97316 #fef2f2;
            scrollbar-width: thin;
        }

        .dark .smooth-scroll {
            scrollbar-color: #fb923c #374151;
        }
    }
</style>
@endpush
@endsection