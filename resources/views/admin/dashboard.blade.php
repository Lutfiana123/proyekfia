@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('subtitle', 'Pusat Kontrol & Monitoring Sistem')

@push('styles')
<style>
    .stat-card {
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .chart-container {
        position: relative;
        height: 300px;
    }
    
    .table-hover tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-hover tbody tr:hover {
        background: rgba(59, 130, 246, 0.05);
        transform: translateX(5px);
    }
    
    .status-badge {
        animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
</style>
@endpush

@section('content')
<div class="space-y-8">
    
    {{-- Welcome Header --}}
    <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 rounded-3xl shadow-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-24 -mb-24"></div>
        
        <div class="relative z-10 flex items-center justify-between">
            <div class="flex-1">
                <h1 class="text-4xl font-bold mb-2 flex items-center">
                    <i class="fas fa-user-shield mr-4 text-5xl"></i>
                    Selamat Datang, Admin!
                </h1>
                <p class="text-xl text-blue-100 mb-4">{{ session('nama', 'Administrator') }}</p>
                <p class="text-lg text-blue-200">
                    Dashboard Monitoring & Kontrol Sistem SIPPTI+
                </p>
                <div class="mt-4 flex items-center space-x-4 text-sm">
                    <div class="flex items-center bg-white bg-opacity-20 rounded-full px-4 py-2">
                        <i class="fas fa-calendar mr-2"></i>
                        {{ now()->isoFormat('dddd, D MMMM Y') }}
                    </div>
                    <div class="flex items-center bg-white bg-opacity-20 rounded-full px-4 py-2">
                        <i class="fas fa-clock mr-2"></i>
                        {{ now()->format('H:i') }} WIB
                    </div>
                </div>
            </div>
            
            <div class="hidden lg:block">
                <div class="w-48 h-48 bg-white bg-opacity-10 rounded-full flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-chart-line text-8xl text-white opacity-80"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Statistics Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        {{-- Kerusakan Stats --}}
        <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-xl flex items-center justify-center">
                    <i class="fas fa-tools text-red-600 dark:text-red-400 text-xl"></i>
                </div>
                <a href="{{ route('admin.kerusakan.index') }}" class="text-blue-600 hover:text-blue-700">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2 uppercase">Kerusakan</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ $totalKerusakan }}</p>
            <div class="flex items-center justify-between text-sm">
                <span class="text-orange-600 font-medium">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    {{ $kerusakanAktif }} Aktif
                </span>
                <span class="text-green-600 font-medium">
                    <i class="fas fa-check-circle mr-1"></i>
                    {{ $kerusakanSelesai }} Selesai
                </span>
            </div>
            <div class="mt-3 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                <div class="bg-red-500 h-2 rounded-full" style="width: {{ $totalKerusakan > 0 ? ($kerusakanSelesai / $totalKerusakan * 100) : 0 }}%"></div>
            </div>
        </div>

        {{-- Peminjaman Stats --}}
        <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-xl flex items-center justify-center">
                    <i class="fas fa-handshake text-green-600 dark:text-green-400 text-xl"></i>
                </div>
                <a href="{{ route('admin.peminjaman.index') }}" class="text-blue-600 hover:text-blue-700">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2 uppercase">Peminjaman</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ $totalPeminjaman }}</p>
            <div class="flex items-center justify-between text-sm">
                <span class="text-blue-600 font-medium">
                    <i class="fas fa-clock mr-1"></i>
                    {{ $peminjamanAktif }} Dipinjam
                </span>
                <span class="text-green-600 font-medium">
                    <i class="fas fa-undo mr-1"></i>
                    {{ $peminjamanSelesai }} Kembali
                </span>
            </div>
            <div class="mt-3 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $totalPeminjaman > 0 ? ($peminjamanSelesai / $totalPeminjaman * 100) : 0 }}%"></div>
            </div>
        </div>

        {{-- Gangguan Stats --}}
        <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900 rounded-xl flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400 text-xl"></i>
                </div>
                <a href="{{ route('admin.gangguan.index') }}" class="text-blue-600 hover:text-blue-700">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2 uppercase">Gangguan</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ $totalGangguan }}</p>
            <div class="flex items-center justify-between text-sm">
                <span class="text-orange-600 font-medium">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    {{ $gangguanTerbuka }} Terbuka
                </span>
                <span class="text-green-600 font-medium">
                    <i class="fas fa-check-circle mr-1"></i>
                    {{ $gangguanSelesai }} Selesai
                </span>
            </div>
            <div class="mt-3 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $totalGangguan > 0 ? ($gangguanSelesai / $totalGangguan * 100) : 0 }}%"></div>
            </div>
        </div>

        {{-- System Stats --}}
        <div class="stat-card bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-xl flex items-center justify-center">
                    <i class="fas fa-database text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <div class="text-green-600">
                    <i class="fas fa-check-circle text-xl status-badge"></i>
                </div>
            </div>
            <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2 uppercase">System</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ $totalBarang }}</p>
            <div class="flex items-center justify-between text-sm">
                <span class="text-blue-600 font-medium">
                    <i class="fas fa-box mr-1"></i>
                    Barang
                </span>
                <span class="text-purple-600 font-medium">
                    <i class="fas fa-users mr-1"></i>
                    {{ $totalPegawai }} Pegawai
                </span>
            </div>
            <div class="mt-3 flex items-center text-xs text-green-600">
                <i class="fas fa-server mr-2"></i>
                <span>System Online & Running</span>
            </div>
        </div>
    </div>

    {{-- Charts & Analytics --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- Monthly Trends Chart --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <i class="fas fa-chart-line mr-3 text-blue-600"></i>
                Tren Bulanan (6 Bulan Terakhir)
            </h3>
            <div class="chart-container">
                <canvas id="trendsChart"></canvas>
            </div>
        </div>

        {{-- Status Distribution Chart --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <i class="fas fa-chart-pie mr-3 text-purple-600"></i>
                Distribusi Status
            </h3>
            <div class="chart-container">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Latest Kerusakan --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <i class="fas fa-tools mr-2"></i>
                        Kerusakan Terbaru
                    </h3>
                    <p class="text-sm text-red-100 mt-1">10 laporan terakhir</p>
                </div>
                <a href="{{ route('admin.kerusakan.index') }}" class="text-white hover:text-red-100">
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                @forelse($latestKerusakan as $item)
                <div class="mb-3 p-3 bg-red-50 dark:bg-red-900/20 rounded-xl border border-red-100 dark:border-red-800 hover:shadow-md transition-all">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $item->nama_barang }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                <i class="fas fa-user mr-1"></i>{{ $item->nama_pelapor }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                {{ \Carbon\Carbon::parse($item->tgl_lapor)->format('d/m/Y H:i') }}
                            </p>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $item->status === 'selesai' ? 'bg-green-100 text-green-800' : 
                               ($item->status === 'proses_perbaikan' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-center text-gray-500 py-8">Belum ada data</p>
                @endforelse
            </div>
        </div>

        {{-- Latest Peminjaman --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <i class="fas fa-handshake mr-2"></i>
                        Peminjaman Terbaru
                    </h3>
                    <p class="text-sm text-green-100 mt-1">10 transaksi terakhir</p>
                </div>
                <a href="{{ route('admin.peminjaman.index') }}" class="text-white hover:text-green-100">
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                @forelse($latestPeminjaman as $item)
                <div class="mb-3 p-3 bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-100 dark:border-green-800 hover:shadow-md transition-all">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $item->nama_barang }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                <i class="fas fa-user mr-1"></i>{{ $item->nama_peminjam }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                {{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d/m/Y') }}
                            </p>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $item->tgl_kembali_aktual ? 'bg-green-100 text-green-800' : 
                               ($item->status === 'dipinjam' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ $item->tgl_kembali_aktual ? 'Kembali' : ucfirst($item->status) }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-center text-gray-500 py-8">Belum ada data</p>
                @endforelse
            </div>
        </div>

        {{-- Latest Gangguan --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-4 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Gangguan Terbaru
                    </h3>
                    <p class="text-sm text-yellow-100 mt-1">10 laporan terakhir</p>
                </div>
                <a href="{{ route('admin.gangguan.index') }}" class="text-white hover:text-yellow-100">
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                @forelse($latestGangguan as $item)
                <div class="mb-3 p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-xl border border-yellow-100 dark:border-yellow-800 hover:shadow-md transition-all">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ Str::limit($item->judul, 30) }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                <i class="fas fa-user mr-1"></i>{{ $item->nama_pelapor }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                {{ \Carbon\Carbon::parse($item->tanggal_lapor)->format('d/m/Y H:i') }}
                            </p>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $item->status === 'selesai' ? 'bg-green-100 text-green-800' : 
                               ($item->status === 'proses_perbaikan' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-center text-gray-500 py-8">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Top Users & Equipment --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- Top Active Users --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <i class="fas fa-users mr-3 text-purple-600"></i>
                Pengguna Paling Aktif
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full table-hover">
                    <thead>
                        <tr class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="pb-3">#</th>
                            <th class="pb-3">NIP</th>
                            <th class="pb-3">Nama</th>
                            <th class="pb-3">Unit Kerja</th>
                            <th class="pb-3 text-right">Total Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($topUsers as $index => $user)
                        <tr class="border-t border-gray-100 dark:border-gray-700">
                            <td class="py-3">
                                <span class="w-8 h-8 flex items-center justify-center rounded-full
                                    {{ $index === 0 ? 'bg-yellow-100 text-yellow-800' : 
                                       ($index === 1 ? 'bg-gray-100 text-gray-800' : 
                                       ($index === 2 ? 'bg-orange-100 text-orange-800' : 'bg-blue-100 text-blue-800')) }}">
                                    {{ $index + 1 }}
                                </span>
                            </td>
                            <td class="py-3 font-mono text-xs">{{ $user['nip'] }}</td>
                            <td class="py-3 font-medium">{{ $user['nama'] }}</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400 text-xs">{{ $user['unit_kerja'] }}</td>
                            <td class="py-3 text-right">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 rounded-full font-bold">
                                    {{ $user['total'] }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Top Equipment --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <i class="fas fa-box mr-3 text-green-600"></i>
                Barang Paling Sering Digunakan
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full table-hover">
                    <thead>
                        <tr class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="pb-3">#</th>
                            <th class="pb-3">ID</th>
                            <th class="pb-3">Nama Barang</th>
                            <th class="pb-3">Jenis</th>
                            <th class="pb-3 text-right">Frekuensi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($topBarang as $index => $barang)
                        <tr class="border-t border-gray-100 dark:border-gray-700">
                            <td class="py-3">
                                <span class="w-8 h-8 flex items-center justify-center rounded-full
                                    {{ $index === 0 ? 'bg-yellow-100 text-yellow-800' : 
                                       ($index === 1 ? 'bg-gray-100 text-gray-800' : 
                                       ($index === 2 ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800')) }}">
                                    {{ $index + 1 }}
                                </span>
                            </td>
                            <td class="py-3 font-mono text-xs">{{ $barang['id_barang'] }}</td>
                            <td class="py-3 font-medium">{{ $barang['nama_barang'] }}</td>
                            <td class="py-3 text-gray-600 dark:text-gray-400 text-xs">{{ $barang['jenis'] }}</td>
                            <td class="py-3 text-right">
                                <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300 rounded-full font-bold">
                                    {{ $barang['total'] }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
            <i class="fas fa-bolt mr-3 text-yellow-600"></i>
            Aksi Cepat Admin
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.kerusakan.index') }}" class="p-4 bg-red-50 dark:bg-red-900/20 rounded-xl hover:shadow-lg transition-all text-center group">
                <i class="fas fa-tools text-3xl text-red-600 dark:text-red-400 mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-semibold text-gray-900 dark:text-white">Kelola Kerusakan</p>
            </a>
            <a href="{{ route('admin.peminjaman.index') }}" class="p-4 bg-green-50 dark:bg-green-900/20 rounded-xl hover:shadow-lg transition-all text-center group">
                <i class="fas fa-handshake text-3xl text-green-600 dark:text-green-400 mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-semibold text-gray-900 dark:text-white">Kelola Peminjaman</p>
            </a>
            <a href="{{ route('admin.gangguan.index') }}" class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-xl hover:shadow-lg transition-all text-center group">
                <i class="fas fa-exclamation-triangle text-3xl text-yellow-600 dark:text-yellow-400 mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-semibold text-gray-900 dark:text-white">Kelola Gangguan</p>
            </a>
            <a href="{{ route('laporan.kerusakan.index') }}" class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl hover:shadow-lg transition-all text-center group">
                <i class="fas fa-file-alt text-3xl text-blue-600 dark:text-blue-400 mb-2 group-hover:scale-110 transition-transform"></i>
                <p class="font-semibold text-gray-900 dark:text-white">Laporan</p>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Trends Chart
    const trendsCtx = document.getElementById('trendsChart');
    if (trendsCtx) {
        new Chart(trendsCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyKerusakan->pluck('month')) !!},
                datasets: [
                    {
                        label: 'Kerusakan',
                        data: {!! json_encode($monthlyKerusakan->pluck('count')) !!},
                        borderColor: 'rgb(239, 68, 68)',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        tension: 0.4
                    },
                    {
                        label: 'Peminjaman',
                        data: {!! json_encode($monthlyPeminjaman->pluck('count')) !!},
                        borderColor: 'rgb(34, 197, 94)',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        tension: 0.4
                    },
                    {
                        label: 'Gangguan',
                        data: {!! json_encode($monthlyGangguan->pluck('count')) !!},
                        borderColor: 'rgb(251, 191, 36)',
                        backgroundColor: 'rgba(251, 191, 36, 0.1)',
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        const totalKerusakan = {!! $kerusakanByStatus->sum('count') !!};
        const totalPeminjaman = {!! $peminjamanByStatus->sum('count') !!};
        const totalGangguan = {!! $gangguanByStatus->sum('count') !!};
        
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Kerusakan', 'Peminjaman', 'Gangguan'],
                datasets: [{
                    data: [totalKerusakan, totalPeminjaman, totalGangguan],
                    backgroundColor: [
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(251, 191, 36, 0.8)'
                    ],
                    borderColor: [
                        'rgb(239, 68, 68)',
                        'rgb(34, 197, 94)',
                        'rgb(251, 191, 36)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    }

    // Auto-refresh stats every 5 minutes
    setInterval(async function() {
        try {
            const response = await fetch('/admin/stats');
            const data = await response.json();
            
            if (data.success) {
                console.log('✅ Stats updated', data.data);
                // Optionally update UI with new stats
            }
        } catch (error) {
            console.error('❌ Error updating stats:', error);
        }
    }, 300000); // 5 minutes

    console.log('✅ Admin Dashboard loaded successfully');
});
</script>
@endpush