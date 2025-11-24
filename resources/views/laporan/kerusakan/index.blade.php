@extends('layouts.app')

@section('title', 'Laporan Kerusakan - SIPPTI+')

@section('content')
<div class="container-fluid px-4 py-6">
    {{-- Header Section --}}
    <div class="bg-gradient-to-r from-red-500 via-pink-500 to-purple-600 rounded-2xl shadow-2xl p-8 mb-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(255,255,255,.05) 10px, rgba(255,255,255,.05) 20px);"></div>
        </div>
        
        <div class="relative z-10">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center">
                <div class="flex items-center space-x-4 mb-4 lg:mb-0">
                    <div class="bg-white bg-opacity-20 p-4 rounded-xl backdrop-blur-sm">
                        <i class="fas fa-tools text-4xl"></i>
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold mb-2 flex items-center">
                            <i class="fas fa-clipboard-list mr-3"></i>
                            Laporan Kerusakan
                        </h1>
                        <p class="text-red-100 text-lg">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            Periode: {{ $namaBulan }} {{ $tahun }}
                        </p>
                        <p class="text-red-200 text-sm mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Laporan lengkap data kerusakan peralatan IT dari input user
                        </p>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <div class="bg-white bg-opacity-20 backdrop-blur-sm px-6 py-3 rounded-xl border border-white border-opacity-30">
                        <div class="text-xs text-red-100 uppercase tracking-wider flex items-center">
                            <i class="fas fa-database mr-2"></i>
                            Total Laporan
                        </div>
                        <div class="text-3xl font-bold">{{ $stats['total'] }}</div>
                    </div>
                    <div class="bg-white bg-opacity-20 backdrop-blur-sm px-6 py-3 rounded-xl border border-white border-opacity-30">
                        <div class="text-xs text-red-100 uppercase tracking-wider flex items-center">
                            <i class="far fa-calendar mr-2"></i>
                            Periode
                        </div>
                        <div class="text-lg font-semibold">{{ $namaBulan }} '{{ substr($tahun, -2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Section --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 mb-6 border border-gray-100 dark:border-gray-700">
        <div class="flex items-center mb-6">
            <div class="bg-purple-100 dark:bg-purple-900 p-2 rounded-lg mr-3">
                <i class="fas fa-filter text-purple-600 dark:text-purple-400 text-lg"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">Filter & Ekspor Data</h3>
        </div>

        <form method="GET" action="{{ route('laporan.kerusakan.index') }}" id="filterForm" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Periode Bulan --}}
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        <i class="fas fa-calendar mr-2 text-purple-600"></i>Periode Bulan
                    </label>
                    <select name="bulan" class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                        <option value="">🗓️ Semua Bulan</option>
                        @for($i = 1; $i <= 12; $i++)
                            @php
                                $bulanPad = str_pad($i, 2, '0', STR_PAD_LEFT);
                                $namaBulanList = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            @endphp
                            <option value="{{ $bulanPad }}" {{ $bulan == $bulanPad ? 'selected' : '' }}>
                                {{ $namaBulanList[$i] }}
                            </option>
                        @endfor
                    </select>
                </div>

                {{-- Tahun --}}
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        <i class="fas fa-calendar-alt mr-2 text-purple-600"></i>Tahun
                    </label>
                    <select name="tahun" class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                        @php
                            $currentYear = date('Y');
                            $startYear = 2020;
                        @endphp
                        @for($y = $currentYear; $y >= $startYear; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>📅 {{ $y }}</option>
                        @endfor
                    </select>
                </div>

                {{-- Status --}}
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        <i class="fas fa-flag mr-2 text-purple-600"></i>Status Kerusakan
                    </label>
                    <select name="status" class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                        <option value="">📋 Semua Status</option>
                        <option value="diajukan" {{ $status == 'diajukan' ? 'selected' : '' }}>⏳ Diajukan</option>
                        <option value="proses_perbaikan" {{ $status == 'proses_perbaikan' ? 'selected' : '' }}>🔧 Proses Perbaikan</option>
                        <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                    </select>
                </div>

                {{-- Button Group --}}
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white px-6 py-3 rounded-xl font-bold transition-all duration-200 transform hover:scale-105 hover:shadow-lg flex items-center justify-center">
                        <i class="fas fa-search mr-2"></i>Tampilkan
                    </button>
                    <button type="button" onclick="resetFilter()" class="bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 px-4 py-3 rounded-xl transition-all duration-200 hover:shadow-md" title="Reset Filter">
                        <i class="fas fa-redo-alt"></i>
                    </button>
                </div>
            </div>
        </form>

        {{-- Export Buttons --}}
        <div class="flex flex-wrap gap-3 mt-6 pt-6 border-t-2 border-gray-200 dark:border-gray-700">
            <a href="{{ route('laporan.kerusakan.export', request()->all()) }}" 
               class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 flex items-center transform hover:scale-105 hover:shadow-lg">
                <i class="fas fa-file-excel mr-2 text-lg"></i>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('laporan.kerusakan.pdf', request()->all()) }}" 
               class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 flex items-center transform hover:scale-105 hover:shadow-lg">
                <i class="fas fa-file-pdf mr-2 text-lg"></i>
                <span>Download PDF</span>
            </a>
            <a href="{{ route('laporan.kerusakan.cetak', request()->all()) }}" 
               target="_blank"
               class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 flex items-center transform hover:scale-105 hover:shadow-lg">
                <i class="fas fa-print mr-2 text-lg"></i>
                <span>Cetak Laporan</span>
            </a>
            <button onclick="location.href='{{ route('kerusakan.index') }}'" 
                    class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 flex items-center transform hover:scale-105 hover:shadow-lg">
                <i class="fas fa-arrow-left mr-2"></i>
                <span>Kembali</span>
            </button>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Total --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 border-l-4 border-blue-500 transform hover:scale-105 transition-all duration-300 hover:shadow-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase tracking-wide">Total Laporan</p>
                    <p class="text-4xl font-bold text-gray-800 dark:text-gray-100 mt-2">{{ $stats['total'] }}</p>
                    <p class="text-xs text-gray-400 mt-1">Semua periode</p>
                </div>
                <div class="bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900 dark:to-blue-800 p-4 rounded-2xl">
                    <i class="fas fa-clipboard-list text-blue-600 dark:text-blue-400 text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Diajukan --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 border-l-4 border-yellow-500 transform hover:scale-105 transition-all duration-300 hover:shadow-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase tracking-wide">Diajukan</p>
                    <p class="text-4xl font-bold text-gray-800 dark:text-gray-100 mt-2">{{ $stats['pending'] }}</p>
                    <p class="text-xs text-gray-400 mt-1">Menunggu review</p>
                </div>
                <div class="bg-gradient-to-br from-yellow-100 to-yellow-200 dark:from-yellow-900 dark:to-yellow-800 p-4 rounded-2xl">
                    <i class="fas fa-hourglass-half text-yellow-600 dark:text-yellow-400 text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Proses Perbaikan --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 border-l-4 border-purple-500 transform hover:scale-105 transition-all duration-300 hover:shadow-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase tracking-wide">Proses Perbaikan</p>
                    <p class="text-4xl font-bold text-gray-800 dark:text-gray-100 mt-2">{{ $stats['proses'] }}</p>
                    <p class="text-xs text-gray-400 mt-1">Sedang dikerjakan</p>
                </div>
                <div class="bg-gradient-to-br from-purple-100 to-purple-200 dark:from-purple-900 dark:to-purple-800 p-4 rounded-2xl">
                    <i class="fas fa-tools text-purple-600 dark:text-purple-400 text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Selesai --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 border-l-4 border-green-500 transform hover:scale-105 transition-all duration-300 hover:shadow-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase tracking-wide">Selesai</p>
                    <p class="text-4xl font-bold text-gray-800 dark:text-gray-100 mt-2">{{ $stats['selesai'] }}</p>
                    <p class="text-xs text-gray-400 mt-1">Perbaikan selesai</p>
                </div>
                <div class="bg-gradient-to-br from-green-100 to-green-200 dark:from-green-900 dark:to-green-800 p-4 rounded-2xl">
                    <i class="fas fa-check-circle text-green-600 dark:text-green-400 text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Level Statistics --}}
    @if(isset($levelStats))
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-gray-800 dark:to-gray-700 rounded-2xl shadow-xl p-6 border-2 border-green-200 dark:border-green-900 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-600 dark:text-green-400 text-sm font-bold uppercase tracking-wide">Level Ringan</p>
                    <p class="text-3xl font-bold text-green-700 dark:text-green-300 mt-2">{{ $levelStats['ringan'] }}</p>
                    <p class="text-xs text-green-500 mt-1">Mudah diperbaiki</p>
                </div>
                <div class="bg-green-200 dark:bg-green-900 p-4 rounded-2xl">
                    <i class="fas fa-smile text-green-600 dark:text-green-400 text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-gray-800 dark:to-gray-700 rounded-2xl shadow-xl p-6 border-2 border-yellow-200 dark:border-yellow-900 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-600 dark:text-yellow-400 text-sm font-bold uppercase tracking-wide">Level Sedang</p>
                    <p class="text-3xl font-bold text-yellow-700 dark:text-yellow-300 mt-2">{{ $levelStats['sedang'] }}</p>
                    <p class="text-xs text-yellow-500 mt-1">Perlu perhatian</p>
                </div>
                <div class="bg-yellow-200 dark:bg-yellow-900 p-4 rounded-2xl">
                    <i class="fas fa-meh text-yellow-600 dark:text-yellow-400 text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-50 to-red-100 dark:from-gray-800 dark:to-gray-700 rounded-2xl shadow-xl p-6 border-2 border-red-200 dark:border-red-900 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-600 dark:text-red-400 text-sm font-bold uppercase tracking-wide">Level Berat</p>
                    <p class="text-3xl font-bold text-red-700 dark:text-red-300 mt-2">{{ $levelStats['berat'] }}</p>
                    <p class="text-xs text-red-500 mt-1">Perlu penanganan serius</p>
                </div>
                <div class="bg-red-200 dark:bg-red-900 p-4 rounded-2xl">
                    <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-3xl"></i>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Data Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700">
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 px-6 py-4 border-b-2 border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center">
                    <i class="fas fa-table mr-2 text-purple-600"></i>
                    Data Laporan Kerusakan dari Input User
                </h3>
                <div class="flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
                    <i class="fas fa-database"></i>
                    <span class="font-semibold">{{ $data->count() }} Data</span>
                </div>
            </div>
        </div>

        {{-- SMOOTH SCROLL WRAPPER --}}
        <div class="overflow-x-auto smooth-scrollbar">
            <table class="w-full min-w-max">
                <thead class="bg-gradient-to-r from-purple-600 to-pink-600 text-white sticky top-0 z-10">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider whitespace-nowrap">No</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider whitespace-nowrap">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider whitespace-nowrap">Pegawai</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider whitespace-nowrap">NIP</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider whitespace-nowrap">Jenis Barang</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider whitespace-nowrap">Nama Barang</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider whitespace-nowrap">NIB</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider whitespace-nowrap">Kerusakan</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider whitespace-nowrap">Level</th>
                        <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($data as $index => $item)
                        <tr class="hover:bg-purple-50 dark:hover:bg-gray-700 transition-colors duration-200">
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                <i class="fas fa-calendar-day text-gray-400 mr-2"></i>
                                {{ \Carbon\Carbon::parse($item->tgl_lapor)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                <i class="fas fa-user text-gray-400 mr-2"></i>
                                {{ $item->nama_pegawai }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">{{ $item->nip ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded-md">
                                    {{ $item->jenis_barang_nama }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                {{ $item->nama_barang }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                {{ $item->nib_barang }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                <div class="max-w-xs truncate" title="{{ $item->deskripsi_rusak ?? '-' }}">
                                    {{ Str::limit($item->deskripsi_rusak ?? '-', 60) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm whitespace-nowrap">
                                @if($item->level)
                                    <span class="px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide inline-flex items-center
                                        {{ $item->level == 'ringan' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 
                                           ($item->level == 'sedang' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200') }}">
                                        <i class="fas fa-circle text-xs mr-1"></i>
                                        {{ ucfirst($item->level) }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-xs">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @php
                                    $statusLabel = $item->status;
                                    if($item->status == 'diajukan') {
                                        $statusLabel = 'Diajukan';
                                        $statusClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
                                        $statusIcon = 'hourglass-half';
                                    } elseif($item->status == 'proses_perbaikan') {
                                        $statusLabel = 'Proses Perbaikan';
                                        $statusClass = 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200';
                                        $statusIcon = 'tools';
                                    } elseif($item->status == 'selesai') {
                                        $statusLabel = 'Selesai';
                                        $statusClass = 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
                                        $statusIcon = 'check-circle';
                                    } else {
                                        $statusLabel = ucfirst($item->status);
                                        $statusClass = 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
                                        $statusIcon = 'question-circle';
                                    }
                                @endphp
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide {{ $statusClass }}">
                                    <i class="fas fa-{{ $statusIcon }} mr-1"></i>
                                    {{ $statusLabel }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center space-y-4">
                                    <div class="bg-gray-100 dark:bg-gray-700 p-8 rounded-full">
                                        <i class="fas fa-inbox text-6xl text-gray-300 dark:text-gray-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-gray-700 dark:text-gray-300 font-bold text-lg mb-2">Tidak ada data untuk periode ini</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Silakan ubah filter untuk melihat data lain</p>
                                    </div>
                                    <button onclick="resetFilter()" class="mt-4 bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition-all duration-200">
                                        <i class="fas fa-redo mr-2"></i>Reset Filter
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Table Footer --}}
        @if($data->count() > 0)
        <div class="bg-gray-50 dark:bg-gray-900 px-6 py-4 border-t-2 border-gray-200 dark:border-gray-700">
            <div class="flex flex-col sm:flex-row justify-between items-center space-y-3 sm:space-y-0">
                <div class="text-sm text-gray-600 dark:text-gray-400 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>
                    Menampilkan <span class="font-bold mx-1">{{ $data->count() }}</span> dari <span class="font-bold mx-1">{{ $stats['total'] }}</span> total laporan
                </div>
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    <i class="fas fa-download mr-2"></i>
                    Gunakan tombol export untuk mengunduh data lengkap
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
    function resetFilter() {
        window.location.href = "{{ route('laporan.kerusakan.index') }}";
    }

    // Auto-submit on filter change (optional)
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const selects = filterForm.querySelectorAll('select');

        selects.forEach(select => {
            select.addEventListener('change', function() {
                // Uncomment below to auto-submit on change
                // filterForm.submit();
            });
        });
    });
</script>

<style>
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

    tbody tr {
        animation: fadeIn 0.3s ease-in-out;
    }

    /* ===== SMOOTH SCROLLBAR ===== */
    .smooth-scrollbar {
        overflow-x: auto;
        overflow-y: hidden;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: #a855f7 #fce7f3;
    }

    /* Custom Webkit Scrollbar */
    .smooth-scrollbar::-webkit-scrollbar {
        height: 12px;
        width: 12px;
    }

    .smooth-scrollbar::-webkit-scrollbar-track {
        background: linear-gradient(90deg, #fce7f3 0%, #fae8ff 100%);
        border-radius: 10px;
        margin: 0 10px;
    }

    .smooth-scrollbar::-webkit-scrollbar-thumb {
        background: linear-gradient(90deg, #a855f7 0%, #ec4899 100%);
        border-radius: 10px;
        border: 2px solid #fce7f3;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .smooth-scrollbar::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(90deg, #9333ea 0%, #db2777 100%);
        border-color: #fbcfe8;
        transform: scaleY(1.2);
    }

    .smooth-scrollbar::-webkit-scrollbar-thumb:active {
        background: linear-gradient(90deg, #7e22ce 0%, #be185d 100%);
    }

    .smooth-scrollbar::-webkit-scrollbar-corner {
        background: transparent;
    }

    /* Dark mode scrollbar */
    .dark .smooth-scrollbar::-webkit-scrollbar-track {
        background: linear-gradient(90deg, #374151 0%, #1f2937 100%);
        border-color: #4b5563;
    }

    .dark .smooth-scrollbar::-webkit-scrollbar-thumb {
        background: linear-gradient(90deg, #c084fc 0%, #f472b6 100%);
        border-color: #374151;
    }

    .dark .smooth-scrollbar::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(90deg, #a855f7 0%, #ec4899 100%);
        border-color: #4b5563;
    }

    /* Smooth scroll */
    html {
        scroll-behavior: smooth;
    }

    /* Table optimization */
    table {
        transform: translateZ(0);
        backface-visibility: hidden;
        perspective: 1000px;
    }

    /* Smooth transitions */
    * {
        transition-property: color, background-color, border-color, transform, opacity;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 200ms;
    }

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

        .smooth-scrollbar {
            overflow: visible !important;
        }
    }

    /* Mobile optimization */
    @media (max-width: 768px) {
        .smooth-scrollbar::-webkit-scrollbar {
            height: 8px;
        }

        .smooth-scrollbar::-webkit-scrollbar-thumb {
            border-width: 1px;
        }
    }

    /* Hover effects */
    .smooth-scrollbar:hover::-webkit-scrollbar-thumb {
        background: linear-gradient(90deg, #9333ea 0%, #db2777 100%);
    }

    /* Firefox scrollbar */
    @supports (scrollbar-color: auto) {
        .smooth-scrollbar {
            scrollbar-color: #a855f7 #fce7f3;
            scrollbar-width: thin;
        }

        .dark .smooth-scrollbar {
            scrollbar-color: #c084fc #374151;
        }
    }
</style>
@endsection