@extends('layouts.app')

@section('title', 'Dashboard - SIPPTI+')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    
    {{-- News Ticker --}}
    <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-600 text-white rounded-2xl shadow-2xl mb-8 overflow-hidden">
        <div class="flex items-center px-4 py-4">
            <div class="flex items-center space-x-3 mr-6 flex-shrink-0">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-bullhorn text-yellow-300 text-lg"></i>
                </div>
                <span class="font-bold text-sm lg:text-base uppercase tracking-wide">Info Terkini</span>
            </div>
            <div class="flex-1 overflow-hidden">
                <div class="ticker-wrapper">
                    <div class="ticker-content">
                        @php
                            $tickerMessages = [
                                'Selamat datang di SIPPTI+ - Sistem Inventaris Perangkat TI BPS Jawa Tengah',
                                'Laporkan kerusakan perangkat melalui menu Kerusakan untuk penanganan cepat',
                                'Peminjaman perangkat memerlukan persetujuan admin sistem',
                                'Gunakan menu Gangguan untuk melaporkan masalah jaringan atau sistem',
                                'Hubungi admin jika mengalami kesulitan menggunakan aplikasi',
                            ];
                        @endphp
                        @foreach($tickerMessages as $message)
                            <span class="ticker-item">{{ $message }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Welcome Card --}}
    <div class="bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl shadow-xl p-6 lg:p-8 mb-8 border border-gray-200 dark:border-gray-700">
        <div class="flex items-center space-x-6">
            <div class="relative">
                <div class="w-16 h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg transform rotate-3 hover:rotate-0 transition-transform duration-300">
                    <i class="fas fa-user-tie text-white text-2xl lg:text-3xl"></i>
                </div>
                <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 rounded-full border-4 border-white dark:border-gray-800"></div>
            </div>
            <div class="flex-1 min-w-0">
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white mb-2">
                    Selamat Datang, {{ session('nama', 'User') }}! 👋
                </h1>
                <p class="text-base lg:text-lg text-gray-600 dark:text-gray-300 mb-3">
                    Sistem Inventaris dan Pengelolaan Perangkat Teknologi Informasi
                </p>
                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
                        <span class="font-medium">BPS Provinsi Jawa Tengah</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock mr-2 text-blue-500"></i>
                        <span class="font-medium">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- User Info Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        {{-- NIP Card --}}
        <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center mb-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-md mr-3">
                            <i class="fas fa-id-card text-white"></i>
                        </div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">NIP</p>
                    </div>
                    <p class="text-xl font-bold text-gray-900 dark:text-white font-mono">
                        {{ session('nipbaru') ?: session('niplama') ?: session('nip', 'N/A') }}
                    </p>
                </div>
                <i class="fas fa-chevron-right text-gray-300 dark:text-gray-600 group-hover:text-blue-500 group-hover:translate-x-1 transition-all duration-300"></i>
            </div>
        </div>

        {{-- Unit Kerja Card --}}
        <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center mb-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-md mr-3">
                            <i class="fas fa-building text-white"></i>
                        </div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Unit Kerja</p>
                    </div>
                    <p class="text-xl font-bold text-gray-900 dark:text-white truncate">
                        {{ session('bidang', 'BPS Jawa Tengah') }}
                    </p>
                </div>
                <i class="fas fa-chevron-right text-gray-300 dark:text-gray-600 group-hover:text-green-500 group-hover:translate-x-1 transition-all duration-300"></i>
            </div>
        </div>

        {{-- Last Login Card --}}
        <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 sm:col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center mb-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md mr-3">
                            <i class="fas fa-clock text-white"></i>
                        </div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Login Terakhir</p>
                    </div>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ now()->format('H:i') }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        {{ now()->isoFormat('dddd, D MMM Y') }}
                    </p>
                </div>
                <i class="fas fa-chevron-right text-gray-300 dark:text-gray-600 group-hover:text-purple-500 group-hover:translate-x-1 transition-all duration-300"></i>
            </div>
        </div>
    </div>

    {{-- Quick Actions Menu --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 lg:p-8 mb-8 border border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fas fa-th-large mr-3 text-blue-600"></i>
                Menu Utama
            </h3>
            <span class="px-4 py-2 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 rounded-full text-sm font-semibold">
                3 Menu
            </span>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Kerusakan Menu --}}
            <a href="{{ route('kerusakan.index') }}"
               class="group relative overflow-hidden p-8 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl text-white hover:from-red-600 hover:to-red-700 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-opacity-30 group-hover:rotate-6 transition-all duration-300 shadow-xl">
                        <i class="fas fa-tools text-4xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold mb-2">Kerusakan</h4>
                    <p class="text-red-100 text-sm leading-relaxed">Kelola laporan kerusakan perangkat teknologi informasi</p>
                    <div class="mt-4 px-4 py-2 bg-white bg-opacity-20 rounded-full text-xs font-semibold backdrop-blur-sm">
                        Lihat Detail →
                    </div>
                </div>
            </a>

            {{-- Peminjaman Menu --}}
            <a href="{{ route('peminjaman.index') }}"
               class="group relative overflow-hidden p-8 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl text-white hover:from-green-600 hover:to-green-700 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-opacity-30 group-hover:rotate-6 transition-all duration-300 shadow-xl">
                        <i class="fas fa-handshake text-4xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold mb-2">Peminjaman</h4>
                    <p class="text-green-100 text-sm leading-relaxed">Kelola peminjaman perangkat dan fasilitas IT</p>
                    <div class="mt-4 px-4 py-2 bg-white bg-opacity-20 rounded-full text-xs font-semibold backdrop-blur-sm">
                        Lihat Detail →
                    </div>
                </div>
            </a>

            {{-- Gangguan Menu - ICON UPDATED --}}
            <a href="{{ route('gangguan.index') }}"
               class="group relative overflow-hidden p-8 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl text-white hover:from-yellow-600 hover:to-orange-600 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl sm:col-span-2 lg:col-span-1">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-opacity-30 group-hover:rotate-6 transition-all duration-300 shadow-xl">
                        <i class="fas fa-exclamation-triangle text-4xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold mb-2">Gangguan</h4>
                    <p class="text-yellow-100 text-sm leading-relaxed">Kelola gangguan jaringan, sistem dan layanan IT</p>
                    <div class="mt-4 px-4 py-2 bg-white bg-opacity-20 rounded-full text-xs font-semibold backdrop-blur-sm">
                        Lihat Detail →
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Statistics Dashboard --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
        {{-- Total Laporan --}}
        <div class="group bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl shadow-lg p-6 text-white hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>
                <i class="fas fa-arrow-up text-white text-opacity-50"></i>
            </div>
            <p class="text-sm font-semibold text-blue-100 uppercase tracking-wide mb-1">Total Laporan</p>
            <p class="text-4xl font-bold">
                {{ ($totalKerusakan ?? 0) + ($totalPeminjaman ?? 0) + ($totalGangguan ?? 0) }}
            </p>
            <p class="text-xs text-blue-200 mt-2">Semua kategori</p>
        </div>

        {{-- Kerusakan Aktif --}}
        <div class="group bg-gradient-to-br from-red-500 to-red-600 rounded-2xl shadow-lg p-6 text-white hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-tools text-2xl"></i>
                </div>
                <i class="fas fa-exclamation-circle text-white text-opacity-50"></i>
            </div>
            <p class="text-sm font-semibold text-red-100 uppercase tracking-wide mb-1">Kerusakan</p>
            <p class="text-4xl font-bold">
                {{ $kerusakanAktif ?? $totalKerusakan ?? 0 }}
            </p>
            <p class="text-xs text-red-200 mt-2">Belum selesai</p>
        </div>

        {{-- Peminjaman Aktif --}}
        <div class="group bg-gradient-to-br from-green-500 to-green-600 rounded-2xl shadow-lg p-6 text-white hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-handshake text-2xl"></i>
                </div>
                <i class="fas fa-clock text-white text-opacity-50"></i>
            </div>
            <p class="text-sm font-semibold text-green-100 uppercase tracking-wide mb-1">Peminjaman</p>
            <p class="text-4xl font-bold">
                {{ $peminjamanAktif ?? $totalPeminjaman ?? 0 }}
            </p>
            <p class="text-xs text-green-200 mt-2">Sedang dipinjam</p>
        </div>

        {{-- Gangguan Terbuka --}}
        <div class="group bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl shadow-lg p-6 text-white hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                </div>
                <i class="fas fa-exclamation-triangle text-white text-opacity-50"></i>
            </div>
            <p class="text-sm font-semibold text-yellow-100 uppercase tracking-wide mb-1">Gangguan</p>
            <p class="text-4xl font-bold">
                {{ $gangguanTerbuka ?? $totalGangguan ?? 0 }}
            </p>
            <p class="text-xs text-yellow-200 mt-2">Perlu ditangani</p>
        </div>
    </div>

{{-- ✅ DATA TERBARU (5 ITEMS) - REAL-TIME AUTO UPDATE --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    {{-- Kerusakan Terbaru --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-white flex items-center">
                    <i class="fas fa-tools mr-3"></i>
                    Kerusakan Terbaru
                </h3>
                <p class="text-sm text-red-100 mt-1">5 laporan terbaru</p>
            </div>
            <a href="{{ route('kerusakan.index') }}" class="text-white hover:text-red-100 transition-colors">
                <i class="fas fa-external-link-alt"></i>
            </a>
        </div>
        <div class="p-4 min-h-[400px] max-h-[500px] overflow-y-auto">
            @forelse($rusak as $index => $item)
            @php
                // ✅ NORMALISASI STATUS - HARUS KONSISTEN DENGAN DASHBOARD
                $statusRaw = strtolower(trim($item->status ?? 'pending'));
                
                // Mapping status database → display
                $statusDisplay = match($statusRaw) {
                    'pending', 'menunggu' => 'Diajukan',
                    'diajukan' => 'Diajukan',
                    'proses_perbaikan', 'proses', 'dalam proses', 'dalam_proses' => 'Proses Perbaikan',
                    'selesai', 'done', 'completed', 'diperbaiki' => 'Selesai',
                    default => 'Diajukan' // Default untuk status unknown
                };
                
                // Warna badge berdasarkan status
                $statusClass = match($statusDisplay) {
                    'Diajukan' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                    'Proses Perbaikan' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                    'Selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                    default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'
                };
            @endphp
            <div class="mb-3 last:mb-0 p-4 bg-red-50 dark:bg-red-900/20 rounded-xl border border-red-100 dark:border-red-800 hover:shadow-md transition-all duration-200">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-red-100 dark:bg-red-800 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-wrench text-red-600 dark:text-red-400"></i>
                    </div>
                    <div class="ml-3 flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white truncate" title="{{ $item->nama_barang }}">
                            {{ $item->nama_barang }}
                        </p>
                        <div class="flex items-center justify-between mt-2">
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                {{ \Carbon\Carbon::parse($item->tgl_lapor)->format('d/m/Y') }}
                            </p>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusClass }}">
                                {{ $statusDisplay }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="flex flex-col items-center justify-center h-full py-12">
                <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-inbox text-4xl text-gray-300 dark:text-gray-600"></i>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Belum ada laporan kerusakan</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Peminjaman Terbaru --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-white flex items-center">
                    <i class="fas fa-handshake mr-3"></i>
                    Peminjaman Terbaru
                </h3>
                <p class="text-sm text-green-100 mt-1">5 peminjaman terbaru</p>
            </div>
            <a href="{{ route('peminjaman.index') }}" class="text-white hover:text-green-100 transition-colors">
                <i class="fas fa-external-link-alt"></i>
            </a>
        </div>
        <div class="p-4 min-h-[400px] max-h-[500px] overflow-y-auto">
            @forelse($pinjam_kembali as $index => $item)
            <div class="mb-3 last:mb-0 p-4 bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-100 dark:border-green-800 hover:shadow-md transition-all duration-200">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-green-100 dark:bg-green-800 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-box text-green-600 dark:text-green-400"></i>
                    </div>
                    <div class="ml-3 flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white truncate" title="{{ $item->nama_barang }}">
                            {{ $item->nama_barang }}
                        </p>
                        <div class="flex items-center justify-between mt-2">
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                {{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d/m/Y') }}
                            </p>
                            @php
                                $statusPinjamNormalized = strtolower($item->status);
                                $statusPinjamDisplay = match($statusPinjamNormalized) {
                                    'pending', 'diajukan' => 'Pending',
                                    'dipinjam', 'sedang dipinjam' => 'Dipinjam',
                                    'kembali', 'selesai' => 'Kembali',
                                    default => ucfirst($item->status)
                                };
                                
                                $statusPinjamClass = match($statusPinjamNormalized) {
                                    'pending', 'diajukan' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                    'dipinjam', 'sedang dipinjam' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                                    'kembali', 'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                    default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'
                                };
                            @endphp
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusPinjamClass }}">
                                {{ $statusPinjamDisplay }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="flex flex-col items-center justify-center h-full py-12">
                <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-inbox text-4xl text-gray-300 dark:text-gray-600"></i>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Belum ada peminjaman aktif</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Gangguan Terbaru --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-4 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-white flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3"></i>
                    Gangguan Terbaru
                </h3>
                <p class="text-sm text-yellow-100 mt-1">5 gangguan terbaru</p>
            </div>
            <a href="{{ route('gangguan.index') }}" class="text-white hover:text-yellow-100 transition-colors">
                <i class="fas fa-external-link-alt"></i>
            </a>
        </div>
        <div class="p-4 min-h-[400px] max-h-[500px] overflow-y-auto">
            @forelse($gangguan as $index => $item)
            <div class="mb-3 last:mb-0 p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-xl border border-yellow-100 dark:border-yellow-800 hover:shadow-md transition-all duration-200">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-800 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400"></i>
                    </div>
                    <div class="ml-3 flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white truncate" title="{{ $item->judul ?? 'Gangguan' }}">
                            {{ Str::limit($item->judul ?? str_replace('_', ' ', ucfirst($item->jenis_laporan ?? 'Gangguan')), 30) }}
                        </p>
                        <div class="flex items-center justify-between mt-2">
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal_lapor)->format('d/m/Y') }}
                            </p>
                            @php
                                $statusGangguanNormalized = strtolower($item->status);
                                $statusGangguanDisplay = match($statusGangguanNormalized) {
                                    'diajukan', 'pending' => 'Diajukan',
                                    'proses_perbaikan', 'proses', 'dalam proses' => 'Proses Perbaikan',
                                    'selesai', 'done', 'completed' => 'Selesai',
                                    default => ucfirst($item->status)
                                };
                                
                                $statusGangguanClass = match($statusGangguanNormalized) {
                                    'diajukan', 'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                    'proses_perbaikan', 'proses', 'dalam proses' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                                    'selesai', 'done', 'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                    default => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300'
                                };
                            @endphp
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusGangguanClass }}">
                                {{ $statusGangguanDisplay }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="flex flex-col items-center justify-center h-full py-12">
                <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-inbox text-4xl text-gray-300 dark:text-gray-600"></i>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Belum ada laporan gangguan</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

    {{-- System Information --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 lg:p-8 border border-gray-100 dark:border-gray-700">
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
            <i class="fas fa-info-circle mr-3 text-blue-600"></i>
            Informasi Sistem
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 rounded-2xl border border-blue-200 dark:border-blue-700 hover:shadow-lg transition-all duration-300">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg transform hover:rotate-6 transition-transform duration-300">
                    <i class="fas fa-server text-white text-2xl"></i>
                </div>
                <p class="text-sm font-semibold text-gray-600 dark:text-gray-300 mb-2 uppercase tracking-wide">Sistem</p>
                <p class="text-xl font-bold text-blue-600 dark:text-blue-400">SIPPTI+</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Version 1.0</p>
            </div>

            <div class="text-center p-6 bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900 dark:to-green-800 rounded-2xl border border-green-200 dark:border-green-700 hover:shadow-lg transition-all duration-300">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg transform hover:rotate-6 transition-transform duration-300">
                    <i class="fas fa-check-circle text-white text-2xl"></i>
                </div>
                <p class="text-sm font-semibold text-gray-600 dark:text-gray-300 mb-2 uppercase tracking-wide">Status Server</p>
                <p class="text-xl font-bold text-green-600 dark:text-green-400">Online</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Berjalan Normal</p>
            </div>

            <div class="text-center p-6 bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900 dark:to-orange-800 rounded-2xl border border-orange-200 dark:border-orange-700 hover:shadow-lg transition-all duration-300">
                <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg transform hover:rotate-6 transition-transform duration-300">
                    <i class="fas fa-calendar text-white text-2xl"></i>
                </div>
                <p class="text-sm font-semibold text-gray-600 dark:text-gray-300 mb-2 uppercase tracking-wide">Tanggal</p>
                <p class="text-xl font-bold text-orange-600 dark:text-orange-400">{{ now()->format('d/m/Y') }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">{{ now()->isoFormat('dddd') }}</p>
            </div>

            <div class="text-center p-6 bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900 dark:to-purple-800 rounded-2xl border border-purple-200 dark:border-purple-700 hover:shadow-lg transition-all duration-300">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg transform hover:rotate-6 transition-transform duration-300">
                    <i class="fas fa-users text-white text-2xl"></i>
                </div>
                <p class="text-sm font-semibold text-gray-600 dark:text-gray-300 mb-2 uppercase tracking-wide">User Aktif</p>
                <p class="text-xl font-bold text-purple-600 dark:text-purple-400">1</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Anda Login</p>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* News Ticker Animation */
.ticker-wrapper {
    overflow: hidden;
    white-space: nowrap;
    width: 100%;
}

.ticker-content {
    display: inline-block;
    animation: scroll-left 80s linear infinite;
    padding-left: 100%;
}

.ticker-item {
    display: inline-block;
    padding-right: 100px;
    font-weight: 500;
}

@keyframes scroll-left {
    0% { transform: translate3d(0, 0, 0); }
    100% { transform: translate3d(-100%, 0, 0); }
}

.ticker-wrapper:hover .ticker-content {
    animation-play-state: paused;
}

/* Custom Scrollbar */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.dark .overflow-y-auto::-webkit-scrollbar-track {
    background: #374151;
}

.dark .overflow-y-auto::-webkit-scrollbar-thumb {
    background: #6B7280;
}

.dark .overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #9CA3AF;
}
</style>
@endpush

@push('scripts')
<script>
// Auto-refresh data terbaru setiap 5 menit
setInterval(function() {
    location.reload();
}, 300000); // 5 menit = 300000ms

console.log('✅ Dashboard loaded with live data');
</script>
@endpush
@endsection