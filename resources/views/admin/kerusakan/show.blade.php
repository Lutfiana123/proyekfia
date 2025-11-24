@extends('layouts.admin')

@section('title', 'Detail Kerusakan - Admin SIPPTI+')
@section('page-title', 'Detail Laporan Kerusakan')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('admin.kerusakan.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Kerusakan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information (Left) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Laporan Info -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-3 text-blue-600"></i>
                    Informasi Laporan
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">ID Laporan</label>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $kerusakan->id_rusak }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Tanggal Lapor</label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                <i class="fas fa-calendar mr-2 text-blue-500"></i>
                                {{ date('d F Y, H:i', strtotime($kerusakan->tgl_lapor)) }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">ID Barang</label>
                            <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $kerusakan->id_barang }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Nama Barang</label>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $kerusakan->nama_barang ?? 'N/A' }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Merk / Kategori</label>
                            <p class="text-gray-900 dark:text-white">
                                {{ $kerusakan->merk ?? '-' }} / {{ $kerusakan->kategori ?? '-' }}
                            </p>
                        </div>

                        @if($kerusakan->teknisi)
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Teknisi</label>
                            <p class="text-gray-900 dark:text-white">
                                <i class="fas fa-user-cog mr-2 text-purple-500"></i>
                                {{ $kerusakan->teknisi }}
                            </p>
                        </div>
                        @endif
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Keterangan Kerusakan</label>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-gray-900 dark:text-white">{{ $kerusakan->keterangan }}</p>
                        </div>
                    </div>
                    
                    @if($kerusakan->foto)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Foto Kerusakan</label>
                        <img src="{{ asset('storage/' . $kerusakan->foto) }}" alt="Foto Kerusakan" class="rounded-lg border-2 border-gray-200 dark:border-gray-700 max-w-md hover:scale-105 transition-transform duration-300 cursor-pointer" onclick="showImageModal(this.src)">
                    </div>
                    @endif
                </div>
            </div>

            <!-- Pelapor Info -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-user mr-3 text-green-600"></i>
                    Informasi Pelapor
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Nama</label>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $kerusakan->nama_pelapor ?? 'N/A' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">NIP</label>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $kerusakan->nip }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Email</label>
                        <p class="text-gray-900 dark:text-white">
                            <i class="fas fa-envelope mr-2 text-blue-500"></i>
                            {{ $kerusakan->email ?? 'N/A' }}
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Unit Kerja</label>
                        <p class="text-gray-900 dark:text-white">
                            <i class="fas fa-building mr-2 text-purple-500"></i>
                            {{ $kerusakan->bidang ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Perbaikan Info -->
            @if($kerusakan->status_verifikasi == 'Disetujui')
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-wrench mr-3 text-orange-600"></i>
                    Informasi Perbaikan
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($kerusakan->tgl_mulai_perbaikan)
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Mulai Perbaikan</label>
                        <p class="text-gray-900 dark:text-white">{{ date('d/m/Y H:i', strtotime($kerusakan->tgl_mulai_perbaikan)) }}</p>
                    </div>
                    @endif

                    @if($kerusakan->tgl_selesai_perbaikan)
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Selesai Perbaikan</label>
                        <p class="text-gray-900 dark:text-white">{{ date('d/m/Y H:i', strtotime($kerusakan->tgl_selesai_perbaikan)) }}</p>
                    </div>
                    @endif

                    @if($kerusakan->biaya_perbaikan)
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Biaya Perbaikan</label>
                        <p class="text-xl font-bold text-green-600">Rp {{ number_format($kerusakan->biaya_perbaikan, 0, ',', '.') }}</p>
                    </div>
                    @endif

                    @if($kerusakan->catatan_perbaikan)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Catatan Perbaikan</label>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-gray-900 dark:text-white">{{ $kerusakan->catatan_perbaikan }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Repair History -->
            @if(isset($repairHistory) && count($repairHistory) > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-history mr-3 text-purple-600"></i>
                    Riwayat Perbaikan
                </h3>
                
                <div class="space-y-3">
                    @foreach($repairHistory as $history)
                    <div class="border-l-4 border-blue-500 pl-4 py-3 bg-gradient-to-r from-blue-50 to-transparent dark:from-blue-900/20 rounded-r-lg">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="font-bold text-gray-900 dark:text-white mb-1">{{ $history->status }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $history->catatan }}</p>
                                @if($history->teknisi)
                                <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">
                                    <i class="fas fa-user-cog mr-1"></i>Teknisi: {{ $history->teknisi }}
                                </p>
                                @endif
                                @if($history->updated_by)
                                <p class="text-xs text-gray-500 dark:text-gray-500">
                                    <i class="fas fa-user-edit mr-1"></i>Diupdate oleh: {{ $history->updated_by }}
                                </p>
                                @endif
                            </div>
                            <div class="text-right ml-4">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">{{ date('d/m/Y H:i', strtotime($history->tanggal)) }}</p>
                                @if($history->biaya)
                                <p class="text-sm font-bold text-green-600">Rp {{ number_format($history->biaya, 0, ',', '.') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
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
                        @if(is_null($kerusakan->status_verifikasi))
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-orange-100 text-orange-800 w-full justify-center">
                                <i class="fas fa-clock mr-2"></i>Belum Diverifikasi
                            </span>
                        @elseif($kerusakan->status_verifikasi == 'Disetujui')
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-green-100 text-green-800 w-full justify-center">
                                <i class="fas fa-check-circle mr-2"></i>Disetujui
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-red-100 text-red-800 w-full justify-center">
                                <i class="fas fa-times-circle mr-2"></i>Ditolak
                            </span>
                        @endif

                        @if($kerusakan->catatan_verifikasi)
                        <div class="mt-2 p-3 bg-gray-50 dark:bg-gray-700 rounded text-xs">
                            <p class="text-gray-600 dark:text-gray-400">Catatan:</p>
                            <p class="text-gray-900 dark:text-white mt-1">{{ $kerusakan->catatan_verifikasi }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Status Perbaikan</label>
                        @if($kerusakan->status == 'Diperbaiki')
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-green-100 text-green-800 w-full justify-center">
                                <i class="fas fa-check mr-2"></i>Diperbaiki
                            </span>
                        @elseif($kerusakan->status == 'Dalam Perbaikan')
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-yellow-100 text-yellow-800 w-full justify-center">
                                <i class="fas fa-wrench mr-2"></i>Dalam Perbaikan
                            </span>
                        @elseif($kerusakan->status == 'Menunggu')
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-blue-100 text-blue-800 w-full justify-center">
                                <i class="fas fa-hourglass-half mr-2"></i>Menunggu
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold bg-red-100 text-red-800 w-full justify-center">
                                <i class="fas fa-exclamation mr-2"></i>{{ $kerusakan->status }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Verification Form -->
            @if(is_null($kerusakan->status_verifikasi))
            <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 rounded-xl shadow-lg p-6 border-2 border-green-200 dark:border-green-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-check-double mr-2 text-green-600"></i>
                    Verifikasi Laporan
                </h3>
                
                <form action="{{ route('admin.kerusakan.verify', $kerusakan->id_rusak) }}" method="POST">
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
            @if($kerusakan->status_verifikasi == 'Disetujui')
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-xl shadow-lg p-6 border-2 border-blue-200 dark:border-blue-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-edit mr-2 text-blue-600"></i>
                    Update Status Perbaikan
                </h3>
                
                <form action="{{ route('admin.kerusakan.updateStatus', $kerusakan->id_rusak) }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
                        <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Pilih Status</option>
                            <option value="Menunggu" {{ $kerusakan->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="Dalam Perbaikan" {{ $kerusakan->status == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                            <option value="Diperbaiki" {{ $kerusakan->status == 'Diperbaiki' ? 'selected' : '' }}>Diperbaiki</option>
                            <option value="Tidak Dapat Diperbaiki">Tidak Dapat Diperbaiki</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Teknisi</label>
                        <input type="text" name="teknisi" value="{{ $kerusakan->teknisi }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Nama teknisi">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Biaya Perbaikan (Rp)</label>
                        <input type="number" name="biaya_perbaikan" value="{{ $kerusakan->biaya_perbaikan }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="0">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Catatan Perbaikan</label>
                        <textarea name="catatan_perbaikan" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Catatan perbaikan..."></textarea>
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