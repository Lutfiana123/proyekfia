{{-- resources/views/peminjaman/edit.blade.php - FIXED COMPLETE --}}
@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-6 mt-6 transition-colors duration-500">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-700 dark:text-gray-100 flex items-center">
            <i class="fas fa-edit text-blue-600 mr-3"></i>
            Edit Data Peminjaman
        </h2>
        <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
            <i class="fas fa-calendar-alt"></i>
            <span>{{ now()->format('d M Y, H:i') }}</span>
        </div>
    </div>

    {{-- Progress Indicator --}}
    <div class="mb-6">
        <div class="flex items-center justify-center space-x-4">
            <div class="flex items-center text-blue-600">
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg">1</div>
                <span class="ml-2 font-medium">Data Peminjam</span>
            </div>
            <div class="w-16 h-1 bg-gradient-to-r from-blue-600 to-green-600"></div>
            <div class="flex items-center text-green-600">
                <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg">2</div>
                <span class="ml-2 font-medium">Detail Peminjaman</span>
            </div>
            <div class="w-16 h-1 bg-gradient-to-r from-green-600 to-purple-600"></div>
            <div class="flex items-center text-purple-600">
                <div class="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg">3</div>
                <span class="ml-2 font-medium">Simpan</span>
            </div>
        </div>
    </div>

    {{-- Alert untuk status edit --}}
    <div class="mb-6 p-4 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-yellow-900 dark:to-orange-900 border-l-4 border-yellow-400 rounded-lg shadow-md">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-yellow-600 dark:text-yellow-400 text-2xl"></i>
            </div>
            <div class="ml-3">
                <h4 class="font-semibold text-yellow-800 dark:text-yellow-200">Mode Edit Aktif</h4>
                <p class="text-sm text-yellow-700 dark:text-yellow-300">
                    Anda sedang mengedit peminjaman <strong class="font-bold">{{ $peminjaman->id_pinjam }}</strong> oleh <strong>{{ $peminjaman->nama }}</strong>
                </p>
            </div>
        </div>
    </div>

    {{-- Debug Info --}}
    @if(config('app.debug'))
    <div class="mb-4 p-4 bg-blue-50 dark:bg-blue-900 rounded-lg text-sm border border-blue-200">
        <div class="font-bold text-blue-800 dark:text-blue-200 mb-2">🔍 Debug Information:</div>
        <div class="grid grid-cols-2 gap-2 text-blue-700 dark:text-blue-300">
            <div><strong>Jenis ID:</strong> {{ $peminjaman->barang->id_jenis ?? 'N/A' }}</div>
            <div><strong>Barang ID:</strong> {{ $peminjaman->id_barang }}</div>
            <div><strong>Merk:</strong> {{ $peminjaman->barang->merk ?? 'N/A' }}</div>
            <div><strong>Nama Jenis:</strong> {{ $peminjaman->barang->id_jenis ?? 'N/A' }}</div>
        </div>
    </div>
    @endif

    {{-- Error Validasi --}}
    @if ($errors->any())
    <div class="mb-6 p-4 rounded-lg bg-red-50 dark:bg-red-900 border-l-4 border-red-400 shadow-md animate-shake">
        <div class="flex items-center mb-2">
            <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 mr-2 text-xl"></i>
            <h4 class="font-semibold text-red-800 dark:text-red-200">Terjadi Kesalahan:</h4>
        </div>
        <ul class="list-disc list-inside text-red-700 dark:text-red-300 space-y-1 ml-6">
            @foreach ($errors->all() as $error)
            <li class="text-sm">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('peminjaman.update', $peminjaman->id_pinjam) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Section 1: Data Peminjam --}}
        <div class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 dark:from-gray-800 dark:to-gray-700 rounded-2xl p-6 border-l-4 border-blue-500 shadow-lg">
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-3 shadow-md">
                    <i class="fas fa-user-circle text-white text-xl"></i>
                </div>
                Data Peminjam
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- ID Pinjam --}}
                <div class="group">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-id-card text-blue-500 mr-2"></i>
                        ID Peminjaman
                    </label>
                    <input type="text" name="id_pinjam" value="{{ $peminjaman->id_pinjam }}"
                        class="w-full p-3 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white font-mono font-bold
                               cursor-not-allowed shadow-inner"
                        readonly>
                </div>

                {{-- Nama --}}
                <div class="group">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-user text-blue-500 mr-2"></i>
                        Nama Peminjam <span class="text-red-500">*</span>
                    </label>
                    @php
                    $currentUserNip = session('nip');
                    $isCurrentUser = $currentUserNip && $currentUserNip == $peminjaman->nip;
                    $defaultNama = old('nama') ?: ($isCurrentUser ? session('nama', $peminjaman->nama) : $peminjaman->nama);
                    @endphp
                    <input type="text" name="nama"
                        value="{{ $defaultNama }}"
                        class="w-full p-3 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               {{ $isCurrentUser ? 'bg-gray-100 dark:bg-gray-700 cursor-not-allowed' : 'bg-white dark:bg-gray-800' }}
                               text-gray-900 dark:text-white
                               focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200 shadow-sm"
                        {{ $isCurrentUser ? 'readonly' : 'required' }}>
                    @if($isCurrentUser)
                    <p class="text-blue-600 text-xs mt-1 flex items-center">
                        <i class="fas fa-lock mr-1"></i>
                        Data dari profil Anda yang sedang login
                    </p>
                    @endif
                </div>

                {{-- NIP --}}
                <div class="group">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-id-badge text-blue-500 mr-2"></i>
                        NIP <span class="text-red-500">*</span>
                    </label>
                    @php
                    $defaultNip = old('nip') ?: ($isCurrentUser ? session('nip', $peminjaman->nip) : $peminjaman->nip);
                    @endphp
                    <input type="text" name="nip"
                        value="{{ $defaultNip }}"
                        class="w-full p-3 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               {{ $isCurrentUser ? 'bg-gray-100 dark:bg-gray-700 cursor-not-allowed' : 'bg-white dark:bg-gray-800' }}
                               text-gray-900 dark:text-white font-mono
                               focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200 shadow-sm"
                        {{ $isCurrentUser ? 'readonly' : 'required' }}>
                    @if($isCurrentUser)
                    <p class="text-blue-600 text-xs mt-1 flex items-center">
                        <i class="fas fa-lock mr-1"></i>
                        NIP Anda yang sedang login
                    </p>
                    @endif
                </div>

                {{-- Unit Kerja --}}
                <div class="group">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-building text-blue-500 mr-2"></i>
                        Unit Kerja / Bidang
                    </label>
                    @php
                    $defaultUnitKerja = old('unit_kerja') ?:
                    ($isCurrentUser ? session('bidang', session('unitkerja', $peminjaman->unit_kerja)) :
                    $peminjaman->unit_kerja);
                    @endphp
                    <input type="text" name="unit_kerja"
                        value="{{ $defaultUnitKerja }}"
                        class="w-full p-3 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               {{ $isCurrentUser ? 'bg-gray-100 dark:bg-gray-700 cursor-not-allowed' : 'bg-white dark:bg-gray-800' }}
                               text-gray-900 dark:text-white
                               focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200 shadow-sm"
                        {{ $isCurrentUser ? 'readonly' : '' }}
                        placeholder="Masukkan unit kerja / bidang">
                    @if($isCurrentUser)
                    <p class="text-blue-600 text-xs mt-1 flex items-center">
                        <i class="fas fa-lock mr-1"></i>
                        Unit kerja dari profil Anda
                    </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Section 2: Detail Peminjaman --}}
        <div class="bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 dark:from-gray-800 dark:to-gray-700 rounded-2xl p-6 border-l-4 border-green-500 shadow-lg">
            <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center mr-3 shadow-md">
                    <i class="fas fa-clipboard-list text-white text-xl"></i>
                </div>
                Detail Peminjaman
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Jenis Barang --}}
                <div class="group">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-tags text-green-500 mr-2"></i>
                        Jenis Barang <span class="text-red-500">*</span>
                    </label>
                    <select name="id_jenis_barang" id="id_jenis_barang"
                        class="w-full p-3 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                               focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200 shadow-sm
                               cursor-pointer hover:border-green-400"
                        required>
                        <option value="">-- Pilih Jenis Barang --</option>
                        @foreach ($jenisBarangList as $jenis)
                        <option value="{{ $jenis->id_jenis }}"
                            {{ old('id_jenis_barang', $peminjaman->barang->id_jenis ?? '') == $jenis->id_jenis ? 'selected' : '' }}>
                            {{ $jenis->nm_jenis }}
                        </option>
                        @endforeach
                    </select>
                    <p class="text-gray-500 text-xs mt-1 flex items-center">
                        <i class="fas fa-info-circle mr-1"></i>
                        Pilih jenis barang terlebih dahulu
                    </p>
                </div>

                {{-- Barang --}}
                <div class="group">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-cube text-green-500 mr-2"></i>
                        Barang <span class="text-red-500">*</span>
                        <span id="barangLoadingIndicator" class="ml-2 text-blue-500 text-xs hidden">
                            <i class="fas fa-spinner fa-spin"></i> Loading...
                        </span>
                    </label>
                    <select name="id_barang" id="id_barang"
                        class="w-full p-3 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                               focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200 shadow-sm
                               cursor-pointer hover:border-green-400"
                        required>
                        <option value="">-- Pilih Jenis Barang Dulu --</option>
                    </select>
                    <p class="text-gray-500 text-xs mt-1 flex items-center" id="barangInfo">
                        <i class="fas fa-info-circle mr-1"></i>
                        Daftar barang akan muncul setelah memilih jenis
                    </p>
                </div>

                {{-- Tanggal Pinjam --}}
                <div class="group">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-calendar text-green-500 mr-2"></i>
                        Tanggal Pinjam
                    </label>
                    <input type="date" name="tgl_pinjam"
                        value="{{ old('tgl_pinjam', \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('Y-m-d')) }}"
                        class="w-full p-3 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white
                               cursor-not-allowed dark:[color-scheme:dark] shadow-inner"
                        readonly>
                </div>

                {{-- Tanggal Rencana Kembali --}}
                <div class="group">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-calendar-check text-green-500 mr-2"></i>
                        Tanggal Rencana Kembali <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tgl_rencana_kembali"
                        value="{{ old('tgl_rencana_kembali', \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->format('Y-m-d')) }}"
                        class="w-full p-3 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                               focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200
                               dark:[color-scheme:dark] shadow-sm"
                        required>
                </div>

                {{-- Status --}}
                <div class="group">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-flag text-green-500 mr-2"></i>
                        Status Peminjaman <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="statusSelect" 
                        class="w-full p-3 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                               focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200 shadow-sm
                               cursor-pointer hover:border-green-400" 
                        required>
                        <option value="Dipinjam" {{ old('status', $peminjaman->status) == 'Dipinjam' ? 'selected' : '' }}>
                            🔄 Dipinjam
                        </option>
                        <option value="Dikembalikan" {{ old('status', $peminjaman->status) == 'Dikembalikan' ? 'selected' : '' }}>
                            ✅ Dikembalikan
                        </option>
                    </select>
                </div>

                {{-- Tanggal Kembali Aktual --}}
                <div class="group">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-calendar-times text-green-500 mr-2"></i>
                        Tanggal Kembali Aktual
                    </label>
                    <input type="date" name="tgl_kembali_aktual" id="tglKembaliInput"
                        value="{{ old('tgl_kembali_aktual', $peminjaman->tgl_kembali_aktual ? \Carbon\Carbon::parse($peminjaman->tgl_kembali_aktual)->format('Y-m-d') : '') }}"
                        class="w-full p-3 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                               focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200
                               dark:[color-scheme:dark] shadow-sm">
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400 flex items-center">
                        <i class="fas fa-magic mr-1"></i>
                        Otomatis terisi saat status diubah ke "Dikembalikan"
                    </div>
                </div>
            </div>

            {{-- Keperluan --}}
            <div class="mt-6">
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2 flex items-center">
                    <i class="fas fa-comment-alt text-green-500 mr-2"></i>
                    Keperluan Peminjaman <span class="text-red-500">*</span>
                </label>
                <textarea name="keperluan" rows="4"
                    class="w-full p-4 rounded-xl border-2 border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                           focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200
                           resize-none shadow-sm"
                    placeholder="Jelaskan keperluan peminjaman secara detail..."
                    required>{{ old('keperluan', $peminjaman->keperluan) }}</textarea>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0 sm:space-x-4 pt-6 border-t-2 border-gray-200 dark:border-gray-700">
            <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-clock mr-2"></i>
                Terakhir diubah: <strong class="ml-1">{{ $peminjaman->updated_at ? $peminjaman->updated_at->format('d M Y, H:i') : 'Belum pernah' }}</strong>
            </div>

            <div class="flex space-x-4">
                <a href="{{ route('peminjaman.index') }}"
                    class="group px-6 py-3 rounded-xl bg-gray-200 dark:bg-gray-700
                          text-gray-800 dark:text-gray-200 font-semibold
                          hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-300
                          flex items-center space-x-2 transform hover:scale-105 shadow-md hover:shadow-lg">
                    <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform duration-200"></i>
                    <span>Kembali</span>
                </a>

                <button type="submit" id="submitBtn"
                    class="group px-8 py-3 rounded-xl bg-gradient-to-r from-green-600 to-emerald-600
                           text-white font-bold shadow-lg hover:shadow-xl
                           hover:from-green-700 hover:to-emerald-700 transition-all duration-300
                           flex items-center space-x-2 transform hover:scale-105
                           disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                    <i class="fas fa-save group-hover:rotate-12 transition-transform duration-200"></i>
                    <span>Update Peminjaman</span>
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Loading Overlay --}}
<div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-60 z-50 hidden backdrop-blur-sm">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 flex flex-col items-center space-y-4 shadow-2xl animate-pulse">
            <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-green-600"></div>
            <span class="text-gray-700 dark:text-gray-300 font-semibold text-lg">Menyimpan perubahan...</span>
            <span class="text-gray-500 dark:text-gray-400 text-sm">Mohon tunggu sebentar</span>
        </div>
    </div>
</div>

{{-- ✅ FIXED JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Edit Page Loaded');
    
    const jenisSelect = document.getElementById('id_jenis_barang');
    const barangSelect = document.getElementById('id_barang');
    const barangInfo = document.getElementById('barangInfo');
    const barangLoadingIndicator = document.getElementById('barangLoadingIndicator');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.querySelector('form');

    // ✅ Data dari server untuk edit mode
    const oldJenis = @json(old('id_jenis_barang', $peminjaman->barang->id_jenis ?? ''));
    const oldBarang = @json(old('id_barang', $peminjaman->id_barang ?? ''));

    console.log('📦 Edit Mode Data:', { 
        oldJenis, 
        oldBarang,
        jenisSelected: jenisSelect?.value
    });

    // Form submit handling
    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
            document.getElementById('loadingOverlay')?.classList.remove('hidden');
        });
    }

    /**
     * ========================================
     * ✅ FUNCTION: LOAD BARANG BY JENIS - FIXED
     * ========================================
     */
    function loadBarang(jenisId, selectBarangId = null) {
        console.log('🔄 loadBarang called:', { jenisId, selectBarangId });
        
        // Reset dropdown
        barangSelect.innerHTML = '<option value="">⏳ Memuat data...</option>';
        barangSelect.disabled = true;

        // Show loading indicator
        if (barangLoadingIndicator) {
            barangLoadingIndicator.classList.remove('hidden');
        }

        if (!jenisId) {
            barangSelect.innerHTML = '<option value="">-- Pilih Jenis Barang Dulu --</option>';
            barangSelect.disabled = false;
            if (barangInfo) {
                barangInfo.innerHTML = '<i class="fas fa-info-circle mr-1"></i> Pilih jenis barang terlebih dahulu';
            }
            if (barangLoadingIndicator) {
                barangLoadingIndicator.classList.add('hidden');
            }
            return;
        }

        // ✅ FIXED URL - menggunakan query string
        const url = `/peminjaman/api/barang-by-jenis?jenis_id=${encodeURIComponent(jenisId)}`;
        console.log('📡 Fetching from URL:', url);

        // Update info
        if (barangInfo) {
            barangInfo.innerHTML = '<i class="fas fa-spinner fa-spin mr-1 text-blue-500"></i> Memuat data barang...';
        }

        fetch(url, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
            }
        })
        .then(response => {
            console.log('📥 Response status:', response.status);
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            return response.json();
        })
        .then(data => {
            console.log('✅ Data received:', data);
            console.log('📊 Is Array:', Array.isArray(data), '| Length:', data.length);
            
            // Hide loading indicator
            if (barangLoadingIndicator) {
                barangLoadingIndicator.classList.add('hidden');
            }
            
            // Reset select
            barangSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
            
            if (Array.isArray(data) && data.length > 0) {
                console.log('📦 Processing', data.length, 'items');
                
                data.forEach((item, index) => {
                    console.log(`  Item ${index + 1}:`, item.id_barang, item.display_text);
                    
                    let displayText = item.display_text || item.merk || item.nama_barang || `Barang ID: ${item.id_barang}`;
                    
                    const option = document.createElement('option');
                    option.value = item.id_barang;
                    option.textContent = displayText;
                    barangSelect.appendChild(option);
                });
                
                barangSelect.disabled = false;
                console.log('✅ Dropdown populated with', data.length, 'items');

                // Update info
                if (barangInfo) {
                    barangInfo.innerHTML = `<i class="fas fa-check-circle mr-1 text-green-500"></i> ${data.length} barang tersedia`;
                }

                // ✅ Auto-select barang (PENTING untuk edit mode)
                const barangToSelect = selectBarangId || oldBarang;
                if (barangToSelect) {
                    console.log('🎯 Attempting to select barang:', barangToSelect);
                    
                    // Small delay to ensure options are rendered
                    setTimeout(() => {
                        barangSelect.value = barangToSelect;
                        
                        // Verify selection
                        if (barangSelect.value === barangToSelect) {
                            console.log('✅ Barang successfully selected!');
                            barangSelect.classList.add('border-green-500', 'ring-4', 'ring-green-200');
                            setTimeout(() => {
                                barangSelect.classList.remove('ring-4', 'ring-green-200');
                            }, 2000);
                            showNotification('Barang berhasil dipilih', 'success');
                        } else {
                            console.warn('⚠️ Barang not found in list:', barangToSelect);
                            showNotification('Barang sebelumnya tidak tersedia, silakan pilih barang lain', 'warning');
                        }
                    }, 100);
                }
            } else {
                console.warn('⚠️ No data received or empty array');
                barangSelect.innerHTML = '<option value="">❌ Tidak ada barang untuk jenis ini</option>';
                barangSelect.disabled = true;
                
                if (barangInfo) {
                    barangInfo.innerHTML = '<i class="fas fa-exclamation-triangle mr-1 text-yellow-500"></i> Tidak ada barang tersedia';
                }
                
                showNotification('Tidak ada barang tersedia untuk jenis barang ini', 'info');
            }
        })
        .catch(error => {
            console.error('❌ Fetch error:', error);
            console.error('Error details:', {
                message: error.message,
                stack: error.stack
            });
            
            // Hide loading indicator
            if (barangLoadingIndicator) {
                barangLoadingIndicator.classList.add('hidden');
            }
            
            barangSelect.innerHTML = `<option value="">❌ Error: ${error.message}</option>`;
            barangSelect.disabled = false;
            
            if (barangInfo) {
                barangInfo.innerHTML = '<i class="fas fa-times-circle mr-1 text-red-500"></i> Gagal memuat data';
            }
            
            showNotification('Gagal memuat data barang. Silakan refresh halaman.', 'error');
        });
    }

    /**
     * ========================================
     * EVENT LISTENER: JENIS BARANG CHANGE
     * ========================================
     */
    if (jenisSelect) {
        jenisSelect.addEventListener('change', function() {
            const selectedValue = this.value;
            console.log('🔄 Jenis barang changed to:', selectedValue);
            
            // Visual feedback
            this.classList.add('border-green-500', 'ring-4', 'ring-green-200');
            setTimeout(() => {
                this.classList.remove('ring-4', 'ring-green-200');
            }, 1000);
            
            // Load barang untuk jenis yang dipilih
            loadBarang(selectedValue);
        });
    }

    /**
     * ========================================
     * ✅ AUTO-LOAD ON PAGE LOAD (EDIT MODE)
     * ========================================
     */
    if (oldJenis) {
        console.log('🎬 Auto-loading barang for EDIT mode');
        console.log('   Jenis:', oldJenis);
        console.log('   Barang to select:', oldBarang);
        
        // Set jenis value (sudah di-set dari server via selected, tapi pastikan)
        jenisSelect.value = oldJenis;
        
        // Load barang dengan delay kecil untuk memastikan DOM ready
        setTimeout(() => {
            loadBarang(oldJenis, oldBarang);
        }, 200);
    } else {
        console.log('⚠️ No jenis data found, this might be a problem');
        
        // Coba ambil dari dropdown yang sudah selected
        const currentJenis = jenisSelect?.value;
        if (currentJenis) {
            console.log('🔍 Found jenis from dropdown:', currentJenis);
            setTimeout(() => {
                loadBarang(currentJenis, oldBarang);
            }, 200);
        }
    }

    /**
     * ========================================
     * STATUS CHANGE: AUTO-FILL TANGGAL KEMBALI
     * ========================================
     */
    const statusSelect = document.getElementById('statusSelect');
    const tglKembaliInput = document.getElementById('tglKembaliInput');
    
    if (statusSelect && tglKembaliInput) {
        statusSelect.addEventListener('change', function() {
            if (this.value === 'Dikembalikan' && !tglKembaliInput.value) {
                const today = new Date().toISOString().split('T')[0];
                tglKembaliInput.value = today;
                
                // Visual feedback
                tglKembaliInput.classList.add('border-green-500', 'ring-4', 'ring-green-200');
                setTimeout(() => {
                    tglKembaliInput.classList.remove('ring-4', 'ring-green-200');
                }, 2000);
                
                showNotification('Tanggal kembali otomatis diisi dengan hari ini', 'info');
            }
        });
    }

    /**
     * ========================================
     * HELPER: SHOW NOTIFICATION
     * ========================================
     */
    function showNotification(message, type = 'info') {
        const bgColors = {
            'info': 'bg-blue-500',
            'success': 'bg-green-500',
            'warning': 'bg-yellow-500',
            'error': 'bg-red-500'
        };
        
        const icons = {
            'info': 'info-circle',
            'success': 'check-circle',
            'warning': 'exclamation-triangle',
            'error': 'times-circle'
        };
        
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 ${bgColors[type]} text-white p-4 rounded-xl z-[9999] max-w-sm shadow-2xl animate-slideIn`;
        notification.innerHTML = `
            <div class="flex items-center space-x-3">
                <i class="fas fa-${icons[type]} text-2xl"></i>
                <span class="font-medium">${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-2 hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentNode) {
                notification.classList.add('animate-slideOut');
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }

    /**
     * ========================================
     * VALIDATION FEEDBACK
     * ========================================
     */
    const requiredFields = document.querySelectorAll('input[required], textarea[required], select[required]');
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            if (!this.value || !this.value.trim()) {
                this.classList.add('border-red-500', 'ring-4', 'ring-red-100');
                this.classList.remove('border-green-500', 'ring-green-100');
            } else {
                this.classList.remove('border-red-500', 'ring-red-100');
                this.classList.add('border-green-500', 'ring-4', 'ring-green-100');
                
                setTimeout(() => {
                    this.classList.remove('ring-4', 'ring-green-100');
                }, 2000);
            }
        });

        field.addEventListener('input', function() {
            if (this.value && this.value.trim()) {
                this.classList.remove('border-red-500', 'ring-red-100');
            }
        });
    });

    /**
     * ========================================
     * FORM VALIDATION SEBELUM SUBMIT
     * ========================================
     */
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const errors = [];

            // Validasi Jenis Barang
            if (!jenisSelect.value) {
                isValid = false;
                errors.push('Jenis Barang harus dipilih');
                jenisSelect.classList.add('border-red-500', 'ring-4', 'ring-red-200');
            }

            // Validasi Barang
            if (!barangSelect.value) {
                isValid = false;
                errors.push('Barang harus dipilih');
                barangSelect.classList.add('border-red-500', 'ring-4', 'ring-red-200');
            }

            // Validasi Keperluan
            const keperluanField = document.querySelector('textarea[name="keperluan"]');
            if (keperluanField && !keperluanField.value.trim()) {
                isValid = false;
                errors.push('Keperluan harus diisi');
                keperluanField.classList.add('border-red-500', 'ring-4', 'ring-red-200');
            }

            if (!isValid) {
                e.preventDefault();
                showNotification('Mohon lengkapi semua field yang wajib diisi:\n' + errors.join(', '), 'error');
                
                // Scroll ke field pertama yang error
                const firstError = document.querySelector('.border-red-500');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
                
                return false;
            }
        });
    }

    console.log('✅ All event listeners attached successfully for EDIT mode');
});
</script>

<style>
@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOut {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}

.animate-slideIn {
    animation: slideIn 0.3s ease-out;
}

.animate-slideOut {
    animation: slideOut 0.3s ease-in;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    20%, 40%, 60%, 80% { transform: translateX(5px); }
}

.animate-shake {
    animation: shake 0.5s ease-in-out;
}

/* Loading overlay animation */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Smooth transitions */
* {
    transition-property: color, background-color, border-color, transform, opacity;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}

/* Focus ring improvements */
select:focus,
input:focus,
textarea:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5);
}

/* Dark mode focus ring */
.dark select:focus,
.dark input:focus,
.dark textarea:focus {
    box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.3);
}

/* Loading spinner */
@keyframes spin {
    to { transform: rotate(360deg); }
}

.fa-spinner {
    animation: spin 1s linear infinite;
}
</style>
@endsection