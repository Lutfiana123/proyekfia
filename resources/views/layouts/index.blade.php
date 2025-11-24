@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di SIPPTI+ - Sistem Inventaris PTI+')

@push('styles')
<style>
    /* Dashboard specific styles */
    .dashboard-card {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .dark .dashboard-card {
        background: rgba(31, 41, 55, 0.9);
        border: 1px solid rgba(75, 85, 99, 0.2);
    }

    .gradient-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
    }
    
    .gradient-card-green {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        position: relative;
        overflow: hidden;
    }
    
    .gradient-card-orange {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        position: relative;
        overflow: hidden;
    }
    
    .gradient-card-blue {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        position: relative;
        overflow: hidden;
    }

    .gradient-card::after,
    .gradient-card-green::after,
    .gradient-card-orange::after,
    .gradient-card-blue::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 50%);
        pointer-events: none;
    }

    .progress-bar {
        transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .card-hover {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        transform-style: preserve-3d;
    }

    .card-hover:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    .activity-item {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .activity-item:hover {
        border-left-color: #3b82f6;
        background: rgba(59, 130, 246, 0.05);
        transform: translateX(4px);
    }

    .weather-animation {
        animation: weatherFloat 8s ease-in-out infinite;
    }

    @keyframes weatherFloat {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        25% { transform: translateY(-10px) rotate(2deg); }
        50% { transform: translateY(0px) rotate(0deg); }
        75% { transform: translateY(-5px) rotate(-2deg); }
    }

    .calendar-day {
        transition: all 0.2s ease;
        position: relative;
    }

    .calendar-day:hover {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        transform: scale(1.1);
        z-index: 10;
    }

    .task-checkbox:checked + label {
        text-decoration: line-through;
        opacity: 0.6;
    }

    .stats-counter {
        font-variant-numeric: tabular-nums;
    }

    .welcome-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        position: relative;
    }

    .welcome-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        pointer-events: none;
    }

    .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        pointer-events: none;
    }

    .floating-shapes::before,
    .floating-shapes::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        animation: float 20s infinite ease-in-out;
    }

    .floating-shapes::before {
        width: 200px;
        height: 200px;
        top: -100px;
        right: -100px;
        animation-delay: -10s;
    }

    .floating-shapes::after {
        width: 150px;
        height: 150px;
        bottom: -75px;
        left: -75px;
        animation-delay: -5s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    .pulse-ring {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        animation: pulse 2s infinite;
        z-index: -1;
    }

    @keyframes pulse {
        0% {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
        }
        100% {
            transform: translate(-50%, -50%) scale(1.5);
            opacity: 0;
        }
    }

    .floating-animation {
        animation: floatMove 6s ease-in-out infinite;
    }

    @keyframes floatMove {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
</style>
@endpush

@section('content')
<div class="space-y-8 animate-fade-in">
    <!-- Welcome Hero Section -->
    <div class="welcome-bg rounded-3xl shadow-2xl overflow-hidden">
        <div class="floating-shapes"></div>
        <div class="relative p-8 lg:p-12 text-white">
            <div class="flex flex-col lg:flex-row items-center justify-between">
                <div class="lg:w-2/3 mb-8 lg:mb-0 z-10">
                    <div class="mb-6">
                        <h1 class="text-4xl lg:text-6xl font-bold mb-4 leading-tight">
                            Selamat Datang,
                        </h1>
                        <h2 class="text-3xl lg:text-5xl font-bold bg-gradient-to-r from-yellow-300 via-orange-400 to-pink-400 bg-clip-text text-transparent mb-4">
                            {{ auth()->user()->nama_pegawai ?? auth()->user()->name ?? 'User' }}! 👋
                        </h2>
                    </div>
                    
                    <p class="text-xl lg:text-2xl text-blue-100 mb-8 leading-relaxed opacity-90">
                        Kelola inventaris peralatan TI dengan mudah dan efisien melalui dashboard yang powerful ini. 
                        <span class="block mt-2 text-lg opacity-75">Mari mulai hari yang produktif!</span>
                    </p>
                    
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('kerusakan.create') }}" 
                           class="group bg-white bg-opacity-15 hover:bg-opacity-25 text-white px-8 py-4 rounded-2xl transition-all duration-300 flex items-center space-x-3 backdrop-blur-sm border border-white border-opacity-20 hover:scale-105 shadow-lg">
                            <div class="w-10 h-10 bg-red-500 bg-opacity-80 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-plus text-lg"></i>
                            </div>
                            <div>
                                <span class="font-semibold text-lg">Lapor Kerusakan</span>
                                <p class="text-sm opacity-75">Laporkan masalah peralatan</p>
                            </div>
                        </a>
                        
                        <a href="{{ route('peminjaman.create') }}" 
                           class="group bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white px-8 py-4 rounded-2xl transition-all duration-300 flex items-center space-x-3 shadow-lg hover:scale-105">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-handshake text-lg"></i>
                            </div>
                            <div>
                                <span class="font-semibold text-lg">Ajukan Peminjaman</span>
                                <p class="text-sm opacity-75">Pinjam peralatan TI</p>
                            </div>
                        </a>
                    </div>
                    
                    <!-- Quick Stats Preview -->
                    <div class="mt-8 flex flex-wrap gap-6 text-sm">
                        <div class="flex items-center space-x-2 bg-white bg-opacity-10 rounded-full px-4 py-2 backdrop-blur-sm">
                            <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                            <span>{{ $totalPeralatan ?? '45' }} Peralatan Tersedia</span>
                        </div>
                        <div class="flex items-center space-x-2 bg-white bg-opacity-10 rounded-full px-4 py-2 backdrop-blur-sm">
                            <div class="w-3 h-3 bg-blue-400 rounded-full animate-pulse"></div>
                            <span>{{ $totalPeminjaman ?? '8' }} Sedang Dipinjam</span>
                        </div>
                        <div class="flex items-center space-x-2 bg-white bg-opacity-10 rounded-full px-4 py-2 backdrop-blur-sm">
                            <div class="w-3 h-3 bg-yellow-400 rounded-full animate-pulse"></div>
                            <span>{{ $totalKerusakan ?? '12' }} Perlu Perbaikan</span>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/3 flex justify-center z-10">
                    <div class="relative">
                        <div class="w-40 h-40 lg:w-48 lg:h-48 bg-white bg-opacity-15 rounded-full flex items-center justify-center floating-animation backdrop-blur-sm shadow-2xl">
                            <i class="fas fa-laptop-medical text-7xl lg:text-8xl text-white drop-shadow-lg"></i>
                        </div>
                        <div class="absolute inset-0 rounded-full bg-white opacity-20 pulse-ring"></div>
                        <div class="absolute -top-4 -right-4 w-8 h-8 bg-green-400 rounded-full flex items-center justify-center animate-bounce">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <!-- Kerusakan Card -->
        <div class="gradient-card rounded-2xl p-6 text-white shadow-xl card-hover">
            <div class="flex items-center justify-between mb-6">
                <div class="bg-white bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                    <i class="fas fa-exclamation-triangle text-3xl"></i>
                </div>
                <div class="text-right">
                    <p class="text-4xl font-bold stats-counter" data-target="{{ $totalKerusakan ?? 12 }}">0</p>
                    <p class="text-sm opacity-80 font-medium">Total Issues</p>
                </div>
            </div>
            <div class="space-y-2">
                <h3 class="text-xl font-bold">Laporan Kerusakan</h3>
                <p class="text-sm opacity-90">Peralatan yang perlu diperbaiki</p>
                <div class="mt-4 bg-white bg-opacity-20 rounded-full h-3 overflow-hidden">
                    <div class="bg-white h-full rounded-full progress-bar" data-width="75" style="width: 0%"></div>
                </div>
                <div class="flex justify-between text-xs opacity-75 mt-2">
                    <span>Progress</span>
                    <span>75%</span>
                </div>
            </div>
        </div>

        <!-- Peminjaman Card -->
        <div class="gradient-card-green rounded-2xl p-6 text-white shadow-xl card-hover">
            <div class="flex items-center justify-between mb-6">
                <div class="bg-white bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                    <i class="fas fa-handshake text-3xl"></i>
                </div>
                <div class="text-right">
                    <p class="text-4xl font-bold stats-counter" data-target="{{ $totalPeminjaman ?? 8 }}">0</p>
                    <p class="text-sm opacity-80 font-medium">Active Loans</p>
                </div>
            </div>
            <div class="space-y-2">
                <h3 class="text-xl font-bold">Peminjaman Aktif</h3>
                <p class="text-sm opacity-90">Peralatan sedang dipinjam</p>
                <div class="mt-4 bg-white bg-opacity-20 rounded-full h-3 overflow-hidden">
                    <div class="bg-white h-full rounded-full progress-bar" data-width="60" style="width: 0%"></div>
                </div>
                <div class="flex justify-between text-xs opacity-75 mt-2">
                    <span>Utilization</span>
                    <span>60%</span>
                </div>
            </div>
        </div>

        <!-- Gangguan Card -->
        <div class="gradient-card-orange rounded-2xl p-6 text-white shadow-xl card-hover">
            <div class="flex items-center justify-between mb-6">
                <div class="bg-white bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                    <i class="fas fa-bug text-3xl"></i>
                </div>
                <div class="text-right">
                    <p class="text-4xl font-bold stats-counter" data-target="{{ $totalGangguan ?? 3 }}">0</p>
                    <p class="text-sm opacity-80 font-medium">System Issues</p>
                </div>
            </div>
            <div class="space-y-2">
                <h3 class="text-xl font-bold">Gangguan Sistem</h3>
                <p class="text-sm opacity-90">Masalah yang sedang ditangani</p>
                <div class="mt-4 bg-white bg-opacity-20 rounded-full h-3 overflow-hidden">
                    <div class="bg-white h-full rounded-full progress-bar" data-width="40" style="width: 0%"></div>
                </div>
                <div class="flex justify-between text-xs opacity-75 mt-2">
                    <span>Resolution</span>
                    <span>40%</span>
                </div>
            </div>
        </div>

        <!-- Peralatan Card -->
        <div class="gradient-card-blue rounded-2xl p-6 text-white shadow-xl card-hover">
            <div class="flex items-center justify-between mb-6">
                <div class="bg-white bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                    <i class="fas fa-desktop text-3xl"></i>
                </div>
                <div class="text-right">
                    <p class="text-4xl font-bold stats-counter" data-target="{{ $totalPeralatan ?? 45 }}">0</p>
                    <p class="text-sm opacity-80 font-medium">Available</p>
                </div>
            </div>
            <div class="space-y-2">
                <h3 class="text-xl font-bold">Peralatan Tersedia</h3>
                <p class="text-sm opacity-90">Siap untuk dipinjam</p>
                <div class="mt-4 bg-white bg-opacity-20 rounded-full h-3 overflow-hidden">
                    <div class="bg-white h-full rounded-full progress-bar" data-width="85" style="width: 0%"></div>
                </div>
                <div class="flex justify-between text-xs opacity-75 mt-2">
                    <span>Availability</span>
                    <span>85%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Content Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Recent Activities (2/3 width) -->
        <div class="xl:col-span-2 dashboard-card rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-500 via-purple-600 to-pink-500 p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold flex items-center">
                            <i class="fas fa-clock mr-3"></i>
                            Aktivitas Terbaru
                        </h3>
                        <p class="text-purple-100 mt-1">Pembaruan sistem real-time</p>
                    </div>
                    <button class="bg-white bg-opacity-20 hover:bg-opacity-30 px-4 py-2 rounded-xl transition-all duration-300 text-sm font-semibold">
                        <i class="fas fa-external-link-alt mr-2"></i>View All
                    </button>
                </div>
            </div>
            
            <div class="p-6 max-h-96 overflow-y-auto">
                <div class="space-y-4">
                    <!-- Activity Items -->
                    <div class="activity-item flex items-start space-x-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-plus text-white"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <p class="font-bold text-gray-800 dark:text-gray-200">Kerusakan Laptop Baru</p>
                                <span class="px-3 py-1 bg-red-100 text-red-600 dark:bg-red-900 dark:text-red-300 text-xs rounded-full font-semibold">Urgent</span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Laptop ASUS ROG G14 tidak dapat menyala - Ruang IT Lantai 2</p>
                            <div class="flex items-center justify-between mt-3">
                                <p class="text-xs text-gray-500 dark:text-gray-500 flex items-center">
                                    <i class="fas fa-clock mr-1"></i>
                                    2 jam yang lalu
                                </p>
                                <div class="flex items-center space-x-2">
                                    <img src="https://ui-avatars.com/api/?name=Ahmad+Rizki&size=20&background=3b82f6&color=fff" alt="User" class="w-5 h-5 rounded-full">
                                    <span class="text-xs text-gray-500">Ahmad Rizki</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="activity-item flex items-start space-x-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                        <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <p class="font-bold text-gray-800 dark:text-gray-200">Peminjaman Disetujui</p>
                                <span class="px-3 py-1 bg-green-100 text-green-600 dark:bg-green-900 dark:text-green-300 text-xs rounded-full font-semibold">Approved</span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Proyektor Epson EB-X41 untuk Meeting Room A</p>
                            <div class="flex items-center justify-between mt-3">
                                <p class="text-xs text-gray-500 dark:text-gray-500 flex items-center">
                                    <i class="fas fa-clock mr-1"></i>
                                    4 jam yang lalu
                                </p>
                                <div class="flex items-center space-x-2">
                                    <img src="https://ui-avatars.com/api/?name=Siti+Nurhaliza&size=20&background=10b981&color=fff" alt="User" class="w-5 h-5 rounded-full">
                                    <span class="text-xs text-gray-500">Siti Nurhaliza</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="activity-item flex items-start space-x-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                        <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-wrench text-white"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <p class="font-bold text-gray-800 dark:text-gray-200">Perbaikan Selesai</p>
                                <span class="px-3 py-1 bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300 text-xs rounded-full font-semibold">Completed</span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Printer HP LaserJet Pro M404dn telah diperbaiki dan siap digunakan</p>
                            <div class="flex items-center justify-between mt-3">
                                <p class="text-xs text-gray-500 dark:text-gray-500 flex items-center">
                                    <i class="fas fa-clock mr-1"></i>
                                    6 jam yang lalu
                                </p>
                                <div class="flex items-center space-x-2">
                                    <img src="https://ui-avatars.com/api/?name=Budi+Santoso&size=20&background=f59e0b&color=fff" alt="User" class="w-5 h-5 rounded-full">
                                    <span class="text-xs text-gray-500">Budi Santoso</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="activity-item flex items-start space-x-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                        <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-undo text-white"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <p class="font-bold text-gray-800 dark:text-gray-200">Pengembalian Peralatan</p>
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 dark:bg-gray-600 dark:text-gray-300 text-xs rounded-full font-semibold">Returned</span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kamera DSLR Canon EOS 90D dikembalikan dalam kondisi baik</p>
                            <div class="flex items-center justify-between mt-3">
                                <p class="text-xs text-gray-500 dark:text-gray-500 flex items-center">
                                    <i class="fas fa-clock mr-1"></i>
                                    1 hari yang lalu
                                </p>
                                <div class="flex items-center space-x-2">
                                    <img src="https://ui-avatars.com/api/?name=Maya+Sari&size=20&background=8b5cf6&color=fff" alt="User" class="w-5 h-5 rounded-full">
                                    <span class="text-xs text-gray-500">Maya Sari</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="activity-item flex items-start space-x-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                        <div class="w-12 h-12 bg-indigo-500 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-server text-white"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <p class="font-bold text-gray-800 dark:text-gray-200">Maintenance Terjadwal</p>
                                <span class="px-3 py-1 bg-indigo-100 text-indigo-600 dark:bg-indigo-900 dark:text-indigo-300 text-xs rounded-full font-semibold">Scheduled</span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Server maintenance dijadwalkan malam ini pukul 22:00 WIB</p>
                            <div class="flex items-center justify-between mt-3">
                                <p class="text-xs text-gray-500 dark:text-gray-500 flex items-center">
                                    <i class="fas fa-clock mr-1"></i>
                                    2 hari yang lalu
                                </p>
                                <div class="flex items-center space-x-2">
                                    <img src="https://ui-avatars.com/api/?name=System+Admin&size=20&background=6366f1&color=fff" alt="User" class="w-5 h-5 rounded-full">
                                    <span class="text-xs text-gray-500">System Admin</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar Content (1/3 width) -->
        <div class="space-y-6">
            <!-- Quick Stats -->
            <div class="dashboard-card rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6 text-white">
                    <h3 class="text-xl font-bold flex items-center">
                        <i class="fas fa-chart-pie mr-3"></i>
                        Status Overview
                    </h3>
                </div>
                <div class="p-6 space-y-6">
                    <!-- Equipment Status -->
                    <div>
                        <h4 class="font-bold text-gray-800 dark:text-gray-200 mb-4 flex items-center">
                            <i class="fas fa-desktop mr-2 text-blue-500"></i>
                            Status Peralatan
                        </h4>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">Tersedia</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="font-bold text-gray-800 dark:text-gray-200 mr-3">85%</span>
                                    <div class="w-20 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-green-500 h-full rounded-full progress-bar" data-width="85" style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-blue-500 rounded-full mr-3"></div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">Dipinjam</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="font-bold text-gray-800 dark:text-gray-200 mr-3">10%</span>
                                    <div class="w-20 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-blue-500 h-full rounded-full progress-bar" data-width="10" style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">Rusak</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="font-bold text-gray-800 dark:text-gray-200 mr-3">5%</span>
                                    <div class="w-20 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-red-500 h-full rounded-full progress-bar" data-width="5" style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Popular Equipment -->
                    <div>
                        <h4 class="font-bold text-gray-800 dark:text-gray-200 mb-4 flex items-center">
                            <i class="fas fa-fire mr-2 text-orange-500"></i>
                            Trending Minggu Ini
                        </h4>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-600 rounded-xl">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-500 bg-opacity-20 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-laptop text-blue-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">Laptop</p>
                                        <p class="text-xs text-gray-500">25 peminjaman</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-xs text-green-600 dark:text-green-400 font-semibold mr-2">+15%</span>
                                    <i class="fas fa-arrow-up text-green-500 text-xs"></i>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-gray-700 dark:to-gray-600 rounded-xl">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-green-500 bg-opacity-20 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-video text-green-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">Proyektor</p>
                                        <p class="text-xs text-gray-500">18 peminjaman</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-xs text-green-600 dark:text-green-400 font-semibold mr-2">+8%</span>
                                    <i class="fas fa-arrow-up text-green-500 text-xs"></i>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-red-50 to-pink-50 dark:from-gray-700 dark:to-gray-600 rounded-xl">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-red-500 bg-opacity-20 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-print text-red-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">Printer</p>
                                        <p class="text-xs text-gray-500">12 peminjaman</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-xs text-red-600 dark:text-red-400 font-semibold mr-2">-3%</span>
                                    <i class="fas fa-arrow-down text-red-500 text-xs"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Health -->
            <div class="dashboard-card rounded-2xl shadow-xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="font-bold text-gray-800 dark:text-gray-200 flex items-center">
                        <i class="fas fa-heartbeat mr-2 text-red-500"></i>
                        Kesehatan Sistem
                    </h4>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse mr-2"></div>
                        <span class="text-sm text-green-600 dark:text-green-400 font-semibold">Optimal</span>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-600 dark:text-gray-400">CPU Usage</span>
                            <span class="text-sm font-semibold text-gray-800 dark:text-gray-200">23%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full progress-bar" data-width="23" style="width: 0%"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Memory</span>
                            <span class="text-sm font-semibold text-gray-800 dark:text-gray-200">45%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full progress-bar" data-width="45" style="width: 0%"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Storage</span>
                            <span class="text-sm font-semibold text-gray-800 dark:text-gray-200">67%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full progress-bar" data-width="67" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weather Widget -->
            <div class="bg-gradient-to-br from-sky-400 via-blue-500 to-indigo-600 rounded-2xl shadow-xl p-6 text-white weather-animation">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-bold text-lg">Cuaca Hari Ini</h4>
                    <i class="fas fa-cloud-sun text-3xl opacity-80"></i>
                </div>
                
                <div class="text-center mb-4">
                    <div class="text-5xl font-bold mb-2">28°C</div>
                    <p class="text-blue-100 text-lg">Cerah Berawan</p>
                </div>
                
                <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                    <div class="bg-white bg-opacity-20 rounded-xl p-3 text-center backdrop-blur-sm">
                        <i class="fas fa-eye text-xl mb-2 block"></i>
                        <div>
                            <p class="font-semibold">Visibility</p>
                            <p class="text-blue-100">10 km</p>
                        </div>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-xl p-3 text-center backdrop-blur-sm">
                        <i class="fas fa-wind text-xl mb-2 block"></i>
                        <div>
                            <p class="font-semibold">Angin</p>
                            <p class="text-blue-100">15 km/h</p>
                        </div>
                    </div>
                </div>
                
                <div class="pt-4 border-t border-white border-opacity-20">
                    <p class="text-xs text-blue-100 text-center flex items-center justify-center">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        Semarang, Jawa Tengah
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="dashboard-card rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-indigo-600 p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold flex items-center">
                        <i class="fas fa-bolt mr-3"></i>
                        Aksi Cepat
                    </h3>
                    <p class="text-purple-100 mt-1">Akses fitur-fitur utama dengan cepat</p>
                </div>
                <div class="hidden md:flex items-center space-x-2 text-sm">
                    <kbd class="px-2 py-1 bg-white bg-opacity-20 rounded text-xs">Alt</kbd>
                    <span>+</span>
                    <kbd class="px-2 py-1 bg-white bg-opacity-20 rounded text-xs">Q</kbd>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Lapor Kerusakan -->
                <a href="{{ route('kerusakan.create') }}" 
                   class="group bg-gradient-to-br from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 p-6 rounded-2xl text-white transition-all duration-500 hover:scale-105 transform shadow-lg hover:shadow-2xl">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-opacity-30 group-hover:scale-110 transition-all duration-300 backdrop-blur-sm">
                            <i class="fas fa-exclamation-triangle text-3xl"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-2">Lapor Kerusakan</h4>
                        <p class="text-sm opacity-80 leading-relaxed">Laporkan peralatan yang mengalami kerusakan</p>
                        <div class="mt-4 flex items-center justify-center text-xs opacity-75">
                            <i class="fas fa-arrow-right mr-2"></i>
                            <span>Mulai Laporan</span>
                        </div>
                    </div>
                </a>

                <!-- Ajukan Peminjaman -->
                <a href="{{ route('peminjaman.create') }}" 
                   class="group bg-gradient-to-br from-blue-500 to-cyan-600 hover:from-blue-600 hover:to-cyan-700 p-6 rounded-2xl text-white transition-all duration-500 hover:scale-105 transform shadow-lg hover:shadow-2xl">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-opacity-30 group-hover:scale-110 transition-all duration-300 backdrop-blur-sm">
                            <i class="fas fa-plus text-3xl"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-2">Pinjam Peralatan</h4>
                        <p class="text-sm opacity-80 leading-relaxed">Ajukan peminjaman peralatan TI</p>
                        <div class="mt-4 flex items-center justify-center text-xs opacity-75">
                            <i class="fas fa-arrow-right mr-2"></i>
                            <span>Buat Permohonan</span>
                        </div>
                    </div>
                </a>

                <!-- Lihat Laporan -->
                <a href="{{ route('kerusakan.report') }}" 
                   class="group bg-gradient-to-br from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 p-6 rounded-2xl text-white transition-all duration-500 hover:scale-105 transform shadow-lg hover:shadow-2xl">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-opacity-30 group-hover:scale-110 transition-all duration-300 backdrop-blur-sm">
                            <i class="fas fa-chart-bar text-3xl"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-2">Lihat Laporan</h4>
                        <p class="text-sm opacity-80 leading-relaxed">Analisis data dan statistik sistem</p>
                        <div class="mt-4 flex items-center justify-center text-xs opacity-75">
                            <i class="fas fa-arrow-right mr-2"></i>
                            <span>Buka Analytics</span>
                        </div>
                    </div>
                </a>

                <!-- Cek Gangguan -->
                <a href="{{ route('gangguan.index') }}" 
                   class="group bg-gradient-to-br from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 p-6 rounded-2xl text-white transition-all duration-500 hover:scale-105 transform shadow-lg hover:shadow-2xl">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-opacity-30 group-hover:scale-110 transition-all duration-300 backdrop-blur-sm">
                            <i class="fas fa-bug text-3xl"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-2">Cek Gangguan</h4>
                        <p class="text-sm opacity-80 leading-relaxed">Monitor dan kelola gangguan sistem</p>
                        <div class="mt-4 flex items-center justify-center text-xs opacity-75">
                            <i class="fas fa-arrow-right mr-2"></i>
                            <span>Monitor Sistem</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Calendar & Tasks Widget -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Calendar Widget -->
        <div class="dashboard-card rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h4 class="font-bold text-xl text-gray-800 dark:text-gray-200 flex items-center">
                    <i class="fas fa-calendar-alt mr-3 text-blue-500"></i>
                    Kalender
                </h4>
                <div class="text-sm text-gray-500 dark:text-gray-400 font-semibold">{{ date('F Y') }}</div>
            </div>
            
            <!-- Calendar Navigation -->
            <div class="flex items-center justify-between mb-4">
                <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                    <i class="fas fa-chevron-left text-gray-600 dark:text-gray-400"></i>
                </button>
                <h5 class="font-semibold text-gray-800 dark:text-gray-200">{{ date('F Y') }}</h5>
                <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                    <i class="fas fa-chevron-right text-gray-600 dark:text-gray-400"></i>
                </button>
            </div>
            
            <!-- Calendar Grid -->
            <div class="grid grid-cols-7 gap-1 text-center text-sm">
                <!-- Days Header -->
                @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $day)
                <div class="font-semibold text-gray-500 dark:text-gray-400 py-3 text-xs">{{ $day }}</div>
                @endforeach

                <!-- Calendar Days -->
                @for($i = 1; $i <= 31; $i++)
                    @php
                        $isToday = $i == date('j');
                        $hasEvent = in_array($i, [5, 12, 18, 25]); // Sample event dates
                    @endphp
                    <div class="calendar-day p-2 h-10 flex items-center justify-center cursor-pointer rounded-lg text-sm
                        {{ $isToday ? 'bg-blue-500 text-white font-bold shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-blue-100 dark:hover:bg-blue-900' }}
                        {{ $hasEvent ? 'relative' : '' }}">
                        {{ $i }}
                        @if($hasEvent)
                            <div class="absolute bottom-1 left-1/2 transform -translate-x-1/2 w-1 h-1 bg-red-500 rounded-full"></div>
                        @endif
                    </div>
                @endfor
            </div>
            
            <!-- Upcoming Events -->
            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <h6 class="font-semibold text-gray-800 dark:text-gray-200 mb-3 text-sm">Agenda Mendatang</h6>
                <div class="space-y-2">
                    <div class="flex items-center text-xs text-gray-600 dark:text-gray-400">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                        <span>Meeting Tim IT - 12 {{ date('M') }}</span>
                    </div>
                    <div class="flex items-center text-xs text-gray-600 dark:text-gray-400">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                        <span>Training Sistem - 18 {{ date('M') }}</span>
                    </div>
                    <div class="flex items-center text-xs text-gray-600 dark:text-gray-400">
                        <div class="w-2 h-2 bg-yellow-500 rounded-full mr-3"></div>
                        <span>Maintenance Server - 25 {{ date('M') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasks & Reminders -->
        <div class="dashboard-card rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h4 class="font-bold text-xl text-gray-800 dark:text-gray-200 flex items-center">
                    <i class="fas fa-tasks mr-3 text-green-500"></i>
                    Tugas & Reminder
                </h4>
                <button onclick="addNewTask()" class="text-blue-500 hover:text-blue-600 text-sm font-medium bg-blue-50 dark:bg-blue-900 px-3 py-1 rounded-lg transition-colors">
                    <i class="fas fa-plus mr-1"></i>Tambah
                </button>
            </div>
            
            <div class="space-y-4">
                <!-- Task Items -->
                <div class="flex items-center p-4 bg-yellow-50 dark:bg-yellow-900 dark:bg-opacity-20 rounded-xl border-l-4 border-yellow-500">
                    <input type="checkbox" class="task-checkbox mr-4 h-5 w-5 text-yellow-500 rounded focus:ring-2 focus:ring-yellow-400" id="task1">
                    <label for="task1" class="flex-1 cursor-pointer">
                        <p class="font-semibold text-gray-800 dark:text-gray-200">Maintenance Server</p>
                        <p class="text-sm text-yellow-600 dark:text-yellow-400 flex items-center mt-1">
                            <i class="fas fa-clock mr-2"></i>
                            Hari ini, 22:00 WIB
                        </p>
                    </label>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 dark:bg-yellow-800 dark:text-yellow-300 text-xs rounded-full font-medium">High</span>
                        <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                    </div>
                </div>
                
                <div class="flex items-center p-4 bg-green-50 dark:bg-green-900 dark:bg-opacity-20 rounded-xl border-l-4 border-green-500">
                    <input type="checkbox" checked class="task-checkbox mr-4 h-5 w-5 text-green-500 rounded focus:ring-2 focus:ring-green-400" id="task2">
                    <label for="task2" class="flex-1 cursor-pointer">
                        <p class="font-semibold text-gray-800 dark:text-gray-200">Update Antivirus</p>
                        <p class="text-sm text-green-600 dark:text-green-400 flex items-center mt-1">
                            <i class="fas fa-check-circle mr-2"></i>
                            Completed - Kemarin
                        </p>
                    </label>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 bg-green-100 text-green-700 dark:bg-green-800 dark:text-green-300 text-xs rounded-full font-medium">Done</span>
                        <i class="fas fa-check-circle text-green-500"></i>
                    </div>
                </div>
                
                <div class="flex items-center p-4 bg-blue-50 dark:bg-blue-900 dark:bg-opacity-20 rounded-xl border-l-4 border-blue-500">
                    <input type="checkbox" class="task-checkbox mr-4 h-5 w-5 text-blue-500 rounded focus:ring-2 focus:ring-blue-400" id="task3">
                    <label for="task3" class="flex-1 cursor-pointer">
                        <p class="font-semibold text-gray-800 dark:text-gray-200">Backup Database</p>
                        <p class="text-sm text-blue-600 dark:text-blue-400 flex items-center mt-1">
                            <i class="fas fa-calendar-plus mr-2"></i>
                            Besok, 09:00 WIB
                        </p>
                    </label>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 dark:bg-blue-800 dark:text-blue-300 text-xs rounded-full font-medium">Medium</span>
                        <i class="fas fa-database text-blue-500"></i>
                    </div>
                </div>

                <div class="flex items-center p-4 bg-purple-50 dark:bg-purple-900 dark:bg-opacity-20 rounded-xl border-l-4 border-purple-500">
                    <input type="checkbox" class="task-checkbox mr-4 h-5 w-5 text-purple-500 rounded focus:ring-2 focus:ring-purple-400" id="task4">
                    <label for="task4" class="flex-1 cursor-pointer">
                        <p class="font-semibold text-gray-800 dark:text-gray-200">Review Laporan Bulanan</p>
                        <p class="text-sm text-purple-600 dark:text-purple-400 flex items-center mt-1">
                            <i class="fas fa-file-alt mr-2"></i>
                            Senin, 10:00 WIB
                        </p>
                    </label>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 bg-purple-100 text-purple-700 dark:bg-purple-800 dark:text-purple-300 text-xs rounded-full font-medium">Low</span>
                        <i class="fas fa-file-alt text-purple-500"></i>
                    </div>
                </div>
            </div>
            
            <!-- Task Summary -->
            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">3</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Pending</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-green-600">1</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Completed</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-yellow-600">1</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Urgent</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animated counter function
    function animateCounter(element, target, duration = 2000) {
        let current = 0;
        const increment = target / (duration / 16);
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.ceil(current);
            }
        }, 16);
    }

    // Initialize counters with staggered animation
    const counters = document.querySelectorAll('.stats-counter');
    counters.forEach((counter, index) => {
        const target = parseInt(counter.getAttribute('data-target'));
        if (!isNaN(target)) {
            counter.textContent = '0';
            setTimeout(() => {
                animateCounter(counter, target, 2000 + (index * 200));
            }, 500 + (index * 100));
        }
    });

    // Animate progress bars
    const progressBars = document.querySelectorAll('.progress-bar');
    progressBars.forEach((bar, index) => {
        const width = bar.getAttribute('data-width');
        if (width) {
            setTimeout(() => {
                bar.style.width = width + '%';
            }, 1000 + (index * 200));
        }
    });

    // Enhanced hover effects for cards
    document.querySelectorAll('.card-hover').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-12px) scale(1.02)';
            this.style.boxShadow = '0 25px 50px -12px rgba(0, 0, 0, 0.25)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = '';
        });
    });

    // Activity item interactions
    document.querySelectorAll('.activity-item').forEach(item => {
        item.addEventListener('click', function() {
            // Add ripple effect
            const ripple = document.createElement('div');
            ripple.className = 'absolute inset-0 bg-blue-500 bg-opacity-10 rounded-xl opacity-0 transition-opacity duration-300';
            this.style.position = 'relative';
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.style.opacity = '1';
            }, 10);
            
            setTimeout(() => {
                ripple.style.opacity = '0';
                setTimeout(() => {
                    if (ripple.parentNode) {
                        ripple.parentNode.removeChild(ripple);
                    }
                }, 300);
            }, 200);
        });
    });

    // Calendar interactions
    document.querySelectorAll('.calendar-day').forEach(day => {
        day.addEventListener('click', function() {
            // Remove previous selections
            document.querySelectorAll('.calendar-day').forEach(d => {
                if (!d.classList.contains('bg-blue-500')) {
                    d.classList.remove('bg-blue-100', 'text-blue-600', 'ring-2', 'ring-blue-300');
                }
            });
            
            // Add selection to clicked date
            if (!this.classList.contains('bg-blue-500')) {
                this.classList.add('bg-blue-100', 'text-blue-600', 'ring-2', 'ring-blue-300');
                
                // Show toast notification
                const dayNumber = this.textContent.trim();
                if (window.SIPPTI && window.SIPPTI.showToast) {
                    window.SIPPTI.showToast(`Tanggal ${dayNumber} dipilih`, 'info', 2000);
                }
            }
        });
    });

    // Task checkbox interactions with enhanced animations
    document.querySelectorAll('.task-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const taskContainer = this.closest('div');
            const label = this.nextElementSibling;
            const badge = taskContainer.querySelector('span');
            
            if (this.checked) {
                // Task completed animation
                taskContainer.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    taskContainer.style.transform = 'scale(1)';
                }, 150);
                
                // Update visual state
                label.classList.add('line-through', 'opacity-60');
                if (badge) {
                    badge.textContent = 'Done';
                    badge.className = 'px-2 py-1 bg-green-100 text-green-700 dark:bg-green-800 dark:text-green-300 text-xs rounded-full font-medium';
                }
                
                // Change container background
                taskContainer.classList.remove('bg-yellow-50', 'bg-blue-50', 'bg-purple-50', 'dark:bg-yellow-900', 'dark:bg-blue-900', 'dark:bg-purple-900');
                taskContainer.classList.add('bg-green-50', 'dark:bg-green-900');
                
                // Show completion notification
                if (window.SIPPTI && window.SIPPTI.showToast) {
                    window.SIPPTI.showToast('Tugas selesai! 🎉', 'success', 3000);
                }
                
            } else {
                // Task uncompleted
                label.classList.remove('line-through', 'opacity-60');
                taskContainer.classList.remove('bg-green-50', 'dark:bg-green-900');
                
                // Restore original background based on priority
                if (label.textContent.includes('Maintenance')) {
                    taskContainer.classList.add('bg-yellow-50', 'dark:bg-yellow-900');
                } else if (label.textContent.includes('Backup')) {
                    taskContainer.classList.add('bg-blue-50', 'dark:bg-blue-900');
                } else if (label.textContent.includes('Review')) {
                    taskContainer.classList.add('bg-purple-50', 'dark:bg-purple-900');
                }
            }
        });
    });

    // Quick action button enhancements
    document.querySelectorAll('a[href*="create"], a[href*="report"], a[href*="index"]').forEach(link => {
        link.addEventListener('click', function(e) {
            // Add loading state
            const icon = this.querySelector('i');
            const originalClass = icon?.className;
            
            if (icon && !icon.classList.contains('fa-spin')) {
                icon.className = 'fas fa-spinner fa-spin text-3xl';
                
                // Show loading toast
                if (window.SIPPTI && window.SIPPTI.showToast) {
                    window.SIPPTI.showToast('Memuat halaman...', 'info', 2000);
                }
                
                // Restore icon after delay (for demo)
                setTimeout(() => {
                    if (originalClass) {
                        icon.className = originalClass;
                    }
                }, 2000);
            }
        });
    });

    // Weather widget interaction
    const weatherWidget = document.querySelector('.weather-animation');
    if (weatherWidget) {
        weatherWidget.addEventListener('click', function() {
            this.style.transform = 'scale(1.05)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 200);
            
            if (window.SIPPTI && window.SIPPTI.showToast) {
                window.SIPPTI.showToast('Cuaca diperbaharui ☀️', 'info', 2000);
            }
        });
    }

    // Live time updates
    function updateLiveTime() {
        const timeElements = document.querySelectorAll('.live-time');
        timeElements.forEach(element => {
            const now = new Date();
            element.textContent = now.toLocaleTimeString('id-ID', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });
        });
    }
    
    // Update time every minute
    updateLiveTime();
    setInterval(updateLiveTime, 60000);

    // Add floating animation to welcome section elements
    const floatingElements = document.querySelectorAll('.floating-animation');
    floatingElements.forEach((element, index) => {
        element.style.animationDelay = `${index * 0.5}s`;
    });

    // System health monitoring simulation
    function updateSystemHealth() {
        const healthBars = document.querySelectorAll('.progress-bar');
        healthBars.forEach(bar => {
            const currentWidth = parseInt(bar.style.width);
            const variation = Math.random() * 10 - 5; // ±5% variation
            let newWidth = currentWidth + variation;
            
            // Keep within bounds
            newWidth = Math.max(5, Math.min(95, newWidth));
            
            bar.style.width = newWidth + '%';
            
            // Update color based on usage
            bar.classList.remove('bg-green-500', 'bg-yellow-500', 'bg-red-500');
            if (newWidth < 50) {
                bar.classList.add('bg-green-500');
            } else if (newWidth < 80) {
                bar.classList.add('bg-yellow-500');
            } else {
                bar.classList.add('bg-red-500');
            }
        });
    }
    
    // Update system health every 30 seconds
    setInterval(updateSystemHealth, 30000);

    // Add entrance animations for dashboard sections
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all dashboard sections
    document.querySelectorAll('.dashboard-card, .gradient-card, .gradient-card-green, .gradient-card-orange, .gradient-card-blue').forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(20px)';
        section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(section);
    });

    // Notification simulation
    function showRandomNotification() {
        const notifications = [
            { message: 'Peminjaman baru menunggu persetujuan', type: 'info' },
            { message: 'Maintenance server akan dimulai dalam 1 jam', type: 'warning' },
            { message: 'Backup database berhasil diselesaikan', type: 'success' },
            { message: 'Peralatan baru ditambahkan ke inventaris', type: 'info' }
        ];
        
        const randomNotif = notifications[Math.floor(Math.random() * notifications.length)];
        
        // Only show if user has been active (moved mouse recently)
        if (window.lastActivity && (Date.now() - window.lastActivity < 60000)) {
            if (window.SIPPTI && window.SIPPTI.showToast) {
                window.SIPPTI.showToast(randomNotif.message, randomNotif.type, 4000);
            }
        }
    }

    // Track user activity
    let activityTimer;
    function trackActivity() {
        window.lastActivity = Date.now();
        clearTimeout(activityTimer);
        activityTimer = setTimeout(() => {
            window.lastActivity = null;
        }, 300000); // 5 minutes
    }

    document.addEventListener('mousemove', trackActivity);
    document.addEventListener('click', trackActivity);
    document.addEventListener('keypress', trackActivity);

    // Show random notifications every 2-5 minutes
    setInterval(showRandomNotification, Math.random() * 180000 + 120000);

    // Enhanced keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Alt + Q for quick actions
        if (e.altKey && e.key.toLowerCase() === 'q') {
            e.preventDefault();
            const firstQuickAction = document.querySelector('a[href*="create"]');
            if (firstQuickAction) {
                firstQuickAction.focus();
                firstQuickAction.style.outline = '2px solid #3b82f6';
                setTimeout(() => {
                    firstQuickAction.style.outline = '';
                }, 2000);
            }
        }
        
        // Alt + R for refresh stats
        if (e.altKey && e.key.toLowerCase() === 'r') {
            e.preventDefault();
            if (window.SIPPTI && window.SIPPTI.showToast) {
                window.SIPPTI.showToast('Memperbarui statistik...', 'info', 2000);
            }
            
            // Re-animate counters
            counters.forEach((counter, index) => {
                const target = parseInt(counter.getAttribute('data-target'));
                if (!isNaN(target)) {
                    counter.textContent = '0';
                    setTimeout(() => {
                        animateCounter(counter, target, 1000);
                    }, index * 100);
                }
            });
        }
    });

    // Performance optimization: Lazy load non-critical animations
    setTimeout(() => {
        // Add subtle hover effects to activity items
        document.querySelectorAll('.activity-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.backgroundColor = 'rgba(59, 130, 246, 0.05)';
                this.style.borderLeftColor = '#3b82f6';
                this.style.transform = 'translateX(4px)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
                this.style.borderLeftColor = 'transparent';
                this.style.transform = 'translateX(0)';
            });
        });
    }, 2000);

    console.log('🚀 Dashboard initialized successfully!');
    console.log('⌨️  Keyboard shortcuts:');
    console.log('   Alt + D: Toggle dark mode');
    console.log('   Alt + S: Toggle sidebar');
    console.log('   Alt + Q: Focus quick actions');
    console.log('   Alt + R: Refresh statistics');
    console.log('   Escape: Close dropdowns');
});

// Global functions for task management
function addNewTask() {
    const taskName = prompt('Masukkan nama tugas baru:');
    if (taskName && taskName.trim()) {
        if (window.SIPPTI && window.SIPPTI.showToast) {
            window.SIPPTI.showToast('Fitur tambah tugas akan segera tersedia!', 'info', 3000);
        } else {
            alert('Fitur tambah tugas akan segera tersedia!');
        }
    }
}

// Export some functions for external use
window.DashboardUtils = {
    animateCounter: function(element, target, duration = 2000) {
        let current = 0;
        const increment = target / (duration / 16);
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.ceil(current);
            }
        }, 16);
    },
    
    updateSystemHealth: function() {
        // System health update logic here
        console.log('System health updated');
    }
};
</script>
@endpush
@endsection