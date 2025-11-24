@extends('layouts.admin')

@section('title', 'Detail Peminjaman - Admin SIPPTI+')
@section('page-title', 'Detail Laporan Peminjaman')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('admin.peminjaman.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Peminjaman
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information (Left) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Peminjaman Info -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-3 text-blue-600"></i>
                    Informasi Peminjaman
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">ID Peminjaman</label>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $peminjaman->id_pinjam }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Tanggal Pinjam</label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                <i class="fas fa-calendar mr-2 text-blue-500"></i>
                                {{ date('d F Y, H:i', strtotime($peminjaman->tgl_pinjam)) }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">ID Barang</label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $peminjaman->id_barang }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Nama Barang</label>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $peminjaman->nama_barang ?? 'N/A' }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Merk / Kategori</label>
                            <p class="text-gray-900 dark:text-white">
                                {{ $peminjaman->merk ?? '-' }} / {{ $peminjaman->kategori ?? '-' }}
                            </p>
                        </div>

                        @if($peminjaman->petugas)
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Petugas</label>
                            <p class="text-gray-900 dark:text-white">
                                <i class="fas fa-user-cog mr-2 text-purple-500"></i>
                                {{ $peminjaman->petugas }}
                            </p>
                        </div>
                        @endif
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Keterangan Peminjaman</label>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-gray-900 dark:text-white">{{ $peminjaman->keterangan }}</p>
                        </div>
                    </div>
                    
                    @if($peminjaman->foto)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Foto Barang</label>
                        <img src="{{ asset('storage/' . $peminjaman->foto) }}" alt="Foto Barang" class="rounded-lg border-2 border-gray-200 dark:border-gray-700 max-w-md hover:scale-105 transition-transform duration-300 cursor-pointer" onclick="showImageModal(this.src)">
                    </div>
                    @endif
                </div>
            </div>

            <!-- Peminjam Info -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-user mr-3 text-green-600"></i>
                    Informasi Peminjam
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Nama</label>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $peminjaman->nama_peminjam ?? 'N/A' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">NIP</label>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $peminjaman->nip }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Email</label>
                        <p class="text-gray-900 dark:text-white">
                            <i class="fas fa-envelope mr-2 text-blue-500"></i>
                            {{ $peminjaman->email ?? 'N/A' }}
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Unit Kerja</label>
                        <p class="text-gray-900 dark:text-white">
                            <i class="fas fa-building mr-2 text-purple-500"></i>
                            {{ $peminjaman->bidang ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pengembalian Info -->
            @if($peminjaman->status_verifikasi == 'Disetujui')
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-undo mr-3 text-orange-600"></i>
                    Informasi Pengembalian
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($peminjaman->tgl_kembali)
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Tanggal Kembali</label>
                        <p class="text-gray-900 dark:text-white">{{ date('d/m/Y H:i', strtotime($peminjaman->tgl_kembali)) }}</p>
                    </div>
                    @endif

                    @if($peminjaman->catatan_pengembalian)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Catatan Pengembalian</label>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-gray-900 dark:text-white">{{ $peminjaman->catatan_pengembalian }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Actions Sidebar (Right) -->
        <div class="space-y-6">
            <!-- Status Card -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Status</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Verifikasi</label>
                        @if(is_null($peminjaman->status_verifikasi))
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-orange-100 text-orange-800 w-full justify-center">
                                <i class="fas fa-clock mr-2"></i>Belum Diverifikasi
                            </span>
                        @elseif($peminjaman->status_verifikasi == 'Disetujui')
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-green-100 text-green-800 w-full justify-center">
                                <i class="fas fa-check-circle mr-2"></i>Disetujui
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-red-100 text-red-800 w-full justify-center">
                                <i class="fas fa-times-circle mr-2"></i>Ditolak
                            </span>
                        @endif

                        @if($peminjaman->catatan_verifikasi)
                        <div class="mt-2 p-3 bg-gray-50 dark:bg-gray-700 rounded text-xs">
                            <p class="text-gray-600 dark:text-gray-400">Catatan:</p>
                            <p class="text-gray-900 dark:text-white mt-1">{{ $peminjaman->catatan_verifikasi }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Status Peminjaman</label>
                        @if($peminjaman->status == 'Dipinjam')
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-yellow-100 text-yellow-800 w-full justify-center">
                                <i class="fas fa-box mr-2"></i>Dipinjam
                            </span>
                        @elseif($peminjaman->status == 'Dikembalikan')
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-green-100 text-green-800 w-full justify-center">
                                <i class="fas fa-undo mr-2"></i>Dikembalikan
                            </span>
                        @elseif($peminjaman->status == 'Terlambat')
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-red-100 text-red-800 w-full justify-center">
                                <i class="fas fa-exclamation-triangle mr-2"></i>Terlambat
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Verification Form -->
            @if(is_null($peminjaman->status_verifikasi))
            <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 rounded-xl shadow-lg p-6 border-2 border-green-200 dark:border-green-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-check-double mr-2 text-green-600"></i>
                    Verifikasi Peminjaman
                </h3>
                
                <form action="{{ route('admin.peminjaman.verify', $peminjaman->id_pinjam) }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status Verifikasi *</label>
                        <select name="status_verifikasi" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Pilih Status</option>
                            <option value="Disetujui">✓ Disetujui</option>
                            <option value="Ditolak">✗ Ditolak</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Catatan Verifikasi *</label>
                        <textarea name="catatan_verifikasi" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Masukkan catatan verifikasi..."></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg transition-colors font-semibold">
                        <i class="fas fa-check mr-2"></i>Verifikasi Sekarang
                    </button>
                </form>
            </div>
            @endif

            <!-- Update Status Form -->
            @if($peminjaman->status_verifikasi == 'Disetujui')
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-xl shadow-lg p-6 border-2 border-blue-200 dark:border-blue-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-edit mr-2 text-blue-600"></i>
                    Update Status Peminjaman
                </h3>
                
                <form action="{{ route('admin.peminjaman.updateStatus', $peminjaman->id_pinjam) }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
                        <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Pilih Status</option>
                            <option value="Dipinjam" {{ $peminjaman->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="Dikembalikan" {{ $peminjaman->status == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="Terlambat" {{ $peminjaman->status == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Kembali</label>
                        <input type="datetime-local" name="tgl_kembali" value="{{ $peminjaman->tgl_kembali ? date('Y-m-d\TH:i', strtotime($peminjaman->tgl_kembali)) : '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Catatan Pengembalian</label>
                        <textarea name="catatan_pengembalian" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Catatan pengembalian..."></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg transition-colors font-semibold">
                        <i class="fas fa-save mr-2"></i>Update Status
                    </button>
                </form>
            </div>
            @endif
        </div>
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
