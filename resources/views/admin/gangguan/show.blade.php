@extends('layouts.admin')

@section('title', 'Detail Peminjaman - Admin SIPPTI+')
@section('page-title', 'Detail Laporan Peminjaman')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back Button -->
    <div>
        <a href="{{ route('admin.peminjaman.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Peminjaman
        </a>
    </div>

    <!-- Informasi Peminjaman -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
            <i class="fas fa-info-circle mr-3 text-blue-600"></i>Informasi Peminjaman
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">ID Peminjaman</p>
                <p class="font-semibold text-gray-900 dark:text-white">{{ $peminjaman->id_pinjam }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal Pinjam</p>
                <p class="font-semibold text-gray-900 dark:text-white">{{ date('d F Y, H:i', strtotime($peminjaman->tgl_pinjam)) }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Barang</p>
                <p class="font-semibold text-gray-900 dark:text-white">{{ $peminjaman->nama_barang ?? '-' }} ({{ $peminjaman->merk ?? '-' }})</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Petugas</p>
                <p class="text-gray-900 dark:text-white">{{ $peminjaman->petugas ?? '-' }}</p>
            </div>
            @if($peminjaman->foto)
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Foto Barang</p>
                <img src="{{ asset('storage/' . $peminjaman->foto) }}" alt="Foto Barang" class="rounded-lg border-2 border-gray-200 dark:border-gray-700 max-w-md hover:scale-105 transition-transform duration-300 cursor-pointer" onclick="showImageModal(this.src)">
            </div>
            @endif
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Keterangan</p>
                <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <p class="text-gray-900 dark:text-white">{{ $peminjaman->keterangan ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Peminjam -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
            <i class="fas fa-user mr-3 text-green-600"></i>Informasi Peminjam
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Nama</p>
                <p class="text-gray-900 dark:text-white">{{ $peminjaman->nama_peminjam ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">NIP</p>
                <p class="text-gray-900 dark:text-white">{{ $peminjaman->nip ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
                <p class="text-gray-900 dark:text-white">{{ $peminjaman->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Unit Kerja</p>
                <p class="text-gray-900 dark:text-white">{{ $peminjaman->bidang ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Status Peminjaman -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
            <i class="fas fa-info-circle mr-3 text-purple-600"></i>Status Peminjaman
        </h3>
        <div class="space-y-2">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Verifikasi</p>
                @if(is_null($peminjaman->status_verifikasi))
                    <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-orange-100 text-orange-800">
                        <i class="fas fa-clock mr-2"></i>Belum Diverifikasi
                    </span>
                @elseif($peminjaman->status_verifikasi == 'Disetujui')
                    <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-2"></i>Disetujui
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-red-100 text-red-800">
                        <i class="fas fa-times-circle mr-2"></i>Ditolak
                    </span>
                @endif
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Status Peminjaman</p>
                @if($peminjaman->status == 'Dipinjam')
                    <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-yellow-100 text-yellow-800">
                        <i class="fas fa-box mr-2"></i>Dipinjam
                    </span>
                @elseif($peminjaman->status == 'Dikembalikan')
                    <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-green-100 text-green-800">
                        <i class="fas fa-undo mr-2"></i>Dikembalikan
                    </span>
                @elseif($peminjaman->status == 'Terlambat')
                    <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-red-100 text-red-800">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Terlambat
                    </span>
                @endif
            </div>
        </div>

        @if($peminjaman->catatan_verifikasi)
        <div class="mt-3 p-3 bg-gray-50 dark:bg-gray-700 rounded text-sm">
            <p class="text-gray-600 dark:text-gray-400">Catatan Verifikasi:</p>
            <p class="text-gray-900 dark:text-white">{{ $peminjaman->catatan_verifikasi }}</p>
        </div>
        @endif
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black bg-opacity-90" onclick="closeImageModal()">
    <div class="flex items-center justify-center min-h-screen p-4">
        <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-screen rounded-lg">
    </div>
</div>

@endsection

@push('scripts')
<script>
function showImageModal(src) {
    document.getElementById('imageModal').classList.remove('hidden');
    document.getElementById('modalImage').src = src;
}
function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
}
</script>
@endpush
