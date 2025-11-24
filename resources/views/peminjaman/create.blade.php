@extends('layouts.app') 

@section('content')
{{-- Header Form Peminjaman - COMPACT VERSION --}}
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-6 mt-6 transition-colors duration-500">
    <h2 class="text-2xl font-bold mb-6 text-gray-700 dark:text-gray-100 border-b pb-4">
        <i class="fas fa-handshake mr-3 text-blue-600"></i>
        Form Lapor Peminjaman Barang 
    </h2>

    {{-- Alert jika user tidak login - DIPERBAIKI untuk Dark Mode --}}
    @if(!session('is_logged_in'))
        <div class="mb-6 p-4 rounded-lg bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 border border-red-300 dark:border-red-700">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <strong class="text-red-900 dark:text-red-100">Perhatian!</strong> 
                <span class="ml-1 text-red-700 dark:text-red-300">Anda belum login. Silakan login terlebih dahulu.</span>
            </div>
        </div>
    @endif

    <form action="{{ route('peminjaman.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Nama - AUTO-FILL dari session --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-user mr-2 text-blue-500"></i>Nama
                </label>
                <input type="text" name="nama" 
                    value="{{ old('nama', session('nama', '')) }}"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-gray-100 dark:bg-gray-700
                           text-gray-900 dark:text-white cursor-not-allowed"
                    readonly>
            </div>

            {{-- NIP - AUTO-FILL dari session --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-id-card mr-2 text-blue-500"></i>NIP Pelapor
                </label>
                <input type="text" name="nip" 
                    value="{{ old('nip', session('nip', '')) }}"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-gray-100 dark:bg-gray-700
                           text-gray-900 dark:text-white cursor-not-allowed"
                    readonly>
            </div>

            {{-- Bidang - AUTO-FILL dari session --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-building mr-2 text-blue-500"></i>Bidang / Unit Kerja
                </label>
                <input type="text" name="bidang" 
                    value="{{ old('bidang', session('bidang', session('unitkerja', ''))) }}"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-gray-100 dark:bg-gray-700
                           text-gray-900 dark:text-white cursor-not-allowed"
                    readonly>
            </div>

            {{-- Jenis Barang --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-tags mr-2 text-blue-500"></i>Jenis Barang <span class="text-red-500">*</span>
                </label>
                <select name="id_jenis_barang" id="id_jenis_barang"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-800
                           text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">-- Pilih Jenis Barang --</option>
                    @foreach ($jenisBarangList as $jenis)
                        <option value="{{ $jenis->id_jenis }}"
                            {{ old('id_jenis_barang') == $jenis->id_jenis ? 'selected' : '' }}>
                            {{ $jenis->nm_jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Barang --}}
            <div class="md:col-span-2">
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-cube mr-2 text-blue-500"></i>Barang <span class="text-red-500">*</span>
                    <span id="barangLoading" class="hidden ml-2 text-blue-500 text-sm">
                        <i class="fas fa-spinner fa-spin"></i> Memuat...
                    </span>
                </label>
                <select name="id_barang" id="id_barang"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-800
                           text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500" 
                    required disabled>
                    <option value="">-- Pilih Jenis Barang Terlebih Dahulu --</option>
                </select>
                <div id="barangInfo" class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    <i class="fas fa-info-circle mr-1"></i>
                    Pilih jenis barang terlebih dahulu untuk melihat daftar barang
                </div>
            </div>

            {{-- Tanggal Pinjam --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-calendar-alt mr-2 text-blue-500"></i>Tanggal Lapor
                </label>
                <input type="date" name="tgl_pinjam" 
                    value="{{ old('tgl_pinjam', now()->format('Y-m-d')) }}"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-gray-100 dark:bg-gray-700
                           text-gray-900 dark:text-white cursor-not-allowed"
                    readonly>
            </div>

            {{-- Tanggal Rencana Kembali --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-calendar-check mr-2 text-blue-500"></i>Tanggal Rencana Kembali <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tgl_rencana_kembali" 
                    value="{{ old('tgl_rencana_kembali') }}"
                    min="{{ now()->format('Y-m-d') }}"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-800
                           text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500"
                    required>
            </div>
        </div>

        {{-- Keperluan --}}
        <div>
            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                <i class="fas fa-edit mr-2 text-blue-500"></i>Keperluan <span class="text-red-500">*</span>
            </label>
            <textarea name="keperluan" rows="4"
                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                       bg-white dark:bg-gray-800
                       text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500"
                placeholder="Tuliskan keperluan peminjaman secara detail..."
                required>{{ old('keperluan') }}</textarea>
        </div>

        {{-- Tombol --}}
        <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('peminjaman.index') }}"
                class="px-6 py-3 rounded-xl bg-gray-300 dark:bg-gray-700
                       text-gray-800 dark:text-gray-200 text-center
                       hover:bg-gray-400 dark:hover:bg-gray-600 transition font-semibold
                       flex items-center justify-center">
                <i class="fas fa-times mr-2"></i>
                Batal
            </a>
            <button type="submit" id="submitButton"
                class="px-8 py-3 rounded-xl bg-blue-600 text-white font-semibold
                       hover:bg-blue-700 transition transform hover:scale-105
                       flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
                {{ !session('is_logged_in') ? 'disabled' : '' }}>
                <i class="fas fa-save mr-2"></i>
                Kirim Laporan
            </button>
        </div>
    </form>
</div>

{{-- Script Dinamis Barang berdasarkan Jenis - IMPROVED --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Page loaded');
    
    const jenisSelect = document.getElementById('id_jenis_barang');
    const barangSelect = document.getElementById('id_barang');
    const barangInfo = document.getElementById('barangInfo');
    const submitButton = document.getElementById('submitButton');
    const form = document.querySelector('form');

    // Data dari server (untuk edit mode)
    const oldJenis = @json(old('id_jenis_barang', ''));
    const oldBarang = @json(old('id_barang', ''));

    console.log('📦 Initial data:', { oldJenis, oldBarang });

    // Form submit handling
    if (form && submitButton) {
        form.addEventListener('submit', function() {
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...';
        });
    }

    /**
     * ========================================
     * FUNCTION: LOAD BARANG BY JENIS - FIXED
     * ========================================
     */
    function loadBarang(jenisId, selectBarangId = null) {
        console.log('🔄 loadBarang called:', { jenisId, selectBarangId });
        
        // Reset dropdown
        barangSelect.innerHTML = '<option value="">⏳ Memuat data...</option>';
        barangSelect.disabled = true;

        if (!jenisId) {
            barangSelect.innerHTML = '<option value="">-- Pilih Jenis Barang Dulu --</option>';
            barangSelect.disabled = false;
            barangInfo.innerHTML = '<i class="fas fa-info-circle mr-1"></i> Pilih jenis barang terlebih dahulu';
            return;
        }

        // ✅ FIXED URL - menggunakan query string
        const url = `/peminjaman/api/barang-by-jenis?jenis_id=${jenisId}`;
        console.log('📡 Fetching from URL:', url);

        // Show loading indicator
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
            console.log('📥 Response headers:', Object.fromEntries(response.headers.entries()));
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            return response.json();
        })
        .then(data => {
            console.log('✅ Data received:', data);
            console.log('📊 Type:', typeof data, '| Is Array:', Array.isArray(data), '| Length:', data.length);
            
            // Reset select
            barangSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
            
            if (Array.isArray(data) && data.length > 0) {
                console.log('📦 Processing', data.length, 'items');
                
                data.forEach((item, index) => {
                    console.log(`  Item ${index + 1}:`, item);
                    
                    // Gunakan display_text dari server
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

                // Auto-select jika ada nilai yang harus dipilih
                const barangToSelect = selectBarangId || oldBarang;
                if (barangToSelect) {
                    console.log('🎯 Attempting to select:', barangToSelect);
                    barangSelect.value = barangToSelect;
                    
                    // Verify selection
                    if (barangSelect.value === barangToSelect) {
                        console.log('✅ Barang successfully selected!');
                        showNotification('Barang berhasil dipilih', 'success');
                    } else {
                        console.warn('⚠️ Barang not found in list:', barangToSelect);
                        showNotification('Barang sebelumnya tidak tersedia, silakan pilih barang lain', 'warning');
                    }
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
            
            // Highlight selected
            this.classList.add('border-blue-500', 'ring-4', 'ring-blue-200');
            setTimeout(() => {
                this.classList.remove('ring-4', 'ring-blue-200');
            }, 1000);
            
            loadBarang(selectedValue);
        });
    }

    /**
     * ========================================
     * AUTO-LOAD ON PAGE LOAD (EDIT MODE)
     * ========================================
     */
    if (oldJenis) {
        console.log('🎬 Auto-loading barang for edit mode');
        console.log('   Jenis ID:', oldJenis);
        console.log('   Barang ID to select:', oldBarang);
        
        // Set jenis value
        jenisSelect.value = oldJenis;
        
        // Load barang dengan delay kecil
        setTimeout(() => {
            loadBarang(oldJenis, oldBarang);
        }, 100);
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
        notification.className = `fixed top-4 right-4 ${bgColors[type]} text-white p-4 rounded-xl z-50 max-w-sm shadow-2xl animate-slideIn`;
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
            if (!this.value.trim()) {
                this.classList.add('border-red-500', 'ring-4', 'ring-red-100');
                this.classList.remove('border-green-500', 'ring-green-100');
            } else {
                this.classList.remove('border-red-500', 'ring-red-100');
                this.classList.add('border-green-500', 'ring-4', 'ring-green-100');
            }
        });

        field.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('border-red-500', 'ring-red-100');
                this.classList.add('border-green-500', 'ring-4', 'ring-green-100');
            }
        });
    });

    console.log('✅ All event listeners attached successfully');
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
</style>


@endsection