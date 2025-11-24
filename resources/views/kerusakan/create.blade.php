@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-8 mt-8 transition-colors duration-500">
    <h2 class="text-3xl font-bold mb-8 text-gray-700 dark:text-gray-100 border-b pb-4">
        <i class="fas fa-tools mr-3 text-red-600"></i>
        Form Lapor Kerusakan
    </h2>

    {{-- Error Validasi --}}
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-lg bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 border border-red-300 dark:border-red-700">
            <div class="flex items-center mb-2">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <strong class="text-red-900 dark:text-red-100">Terdapat kesalahan dalam form:</strong>
            </div>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-red-700 dark:text-red-300">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kerusakan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="kerusakanForm">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Nama --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-user mr-2 text-red-500"></i>Nama
                </label>
                <input type="text" name="nama" 
                    value="{{ old('nama', session('nama', '')) }}"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-gray-100 dark:bg-gray-700
                           text-gray-900 dark:text-white cursor-not-allowed"
                    readonly required>
            </div>

            {{-- NIP Pelapor --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-id-card mr-2 text-red-500"></i>NIP Pelapor
                </label>
                <input type="text" name="nip" 
                    value="{{ old('nip', session('nip', '')) }}"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-gray-100 dark:bg-gray-700
                           text-gray-900 dark:text-white cursor-not-allowed"
                    readonly required>
            </div>

            {{-- Bidang --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-building mr-2 text-red-500"></i>Bidang
                </label>
                <input type="text" name="bidang" 
                    value="{{ old('bidang', session('bidang', session('unitkerja', ''))) }}"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-gray-100 dark:bg-gray-700
                           text-gray-900 dark:text-white cursor-not-allowed"
                    readonly>
            </div>

            {{-- Tanggal Lapor --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-calendar-alt mr-2 text-red-500"></i>Tanggal Lapor
                </label>
                <input type="date" name="tanggal_lapor" 
                    value="{{ old('tanggal_lapor', now()->format('Y-m-d')) }}"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-gray-100 dark:bg-gray-700
                           text-gray-900 dark:text-white cursor-not-allowed"
                    readonly required>
            </div>

            {{-- 🏢 LEVEL 1: RUANGAN/LOKASI (PERTAMA) --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-door-open mr-2 text-red-500"></i>Ruangan/Lokasi <span class="text-red-500">*</span>
                </label>
                <select name="ruangan" id="ruangan"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-800
                           text-gray-900 dark:text-white focus:border-red-500 focus:ring-red-500" required>
                    <option value="">-- Pilih Ruangan Terlebih Dahulu --</option>
                    @foreach ($daftarRuangan as $ruangan)
                        <option value="{{ $ruangan }}"
                            {{ old('ruangan') == $ruangan ? 'selected' : '' }}>
                            {{ $ruangan }}
                        </option>
                    @endforeach
                </select>
                @error('ruangan')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- 📦 LEVEL 2: JENIS BARANG (KEDUA) --}}
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-tags mr-2 text-red-500"></i>Jenis Barang <span class="text-red-500">*</span>
                </label>
                <select name="id_jenis" id="id_jenis"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-800
                           text-gray-900 dark:text-white focus:border-red-500 focus:ring-red-500" 
                    disabled required>
                    <option value="">-- Pilih Ruangan Dulu --</option>
                </select>
                @error('id_jenis')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- 🔧 LEVEL 3: BARANG (KETIGA) --}}
            <div class="md:col-span-2">
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    <i class="fas fa-cube mr-2 text-red-500"></i>Barang <span class="text-red-500">*</span>
                </label>
                <select name="id_barang" id="id_barang"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-800
                           text-gray-900 dark:text-white focus:border-red-500 focus:ring-red-500"
                    disabled required>
                    <option value="">-- Pilih Jenis Barang Dulu --</option>
                </select>
                @error('id_barang')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Upload File --}}
        <div>
            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                <i class="fas fa-paperclip mr-2 text-red-500"></i>Upload File (Bukti Kerusakan)
            </label>
            <input type="file" name="gambar" accept=".jpeg,.jpg,.png,.gif"
                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                       bg-white dark:bg-gray-800
                       text-gray-900 dark:text-white file:mr-4 file:py-2 file:px-4
                       file:rounded-full file:border-0 file:text-sm file:font-semibold
                       file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                <i class="fas fa-info-circle mr-1"></i>
                Upload foto bukti kerusakan. Format: JPEG, JPG, PNG, GIF. Maksimal 2MB.
            </p>
        </div>

        {{-- Deskripsi Kerusakan --}}
        <div>
            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>Deskripsi Kerusakan <span class="text-red-500">*</span>
            </label>
            <textarea name="deskripsi_rusak" rows="5"
                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                       bg-white dark:bg-gray-800
                       text-gray-900 dark:text-white focus:border-red-500 focus:ring-red-500"
                placeholder="Jelaskan secara detail kerusakan yang terjadi"
                required>{{ old('deskripsi_rusak') }}</textarea>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end space-x-4">
            <a href="{{ route('kerusakan.index') }}"
                class="px-6 py-3 rounded-xl bg-gray-300 dark:bg-gray-700
                       text-gray-800 dark:text-gray-200
                       hover:bg-gray-400 dark:hover:bg-gray-600 transition font-semibold">
                <i class="fas fa-times mr-2"></i>
                Batal
            </a>
            <button type="submit"
                class="px-6 py-3 rounded-xl bg-red-600 text-white font-semibold
                       hover:bg-red-700 transition transform hover:scale-105">
                <i class="fas fa-paper-plane mr-2"></i>
                Kirim Laporan
            </button>
        </div>
    </form>
</div>

{{-- ✅ JAVASCRIPT LENGKAP TANPA POTONGAN - 3 LEVEL CASCADE --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ruanganSelect = document.getElementById('ruangan');
    const jenisSelect = document.getElementById('id_jenis');
    const barangSelect = document.getElementById('id_barang');

    // Ambil old values untuk restore after validation error
    const oldRuangan = {!! json_encode(old('ruangan', '')) !!};
    const oldJenis = {!! json_encode(old('id_jenis', '')) !!};
    const oldBarang = {!! json_encode(old('id_barang', '')) !!};

    console.log('🚀 Form initialized with old values:', {
        oldRuangan, oldJenis, oldBarang
    });

    /**
     * ========================================
     * EVENT 1: RUANGAN CHANGED
     * ========================================
     */
    ruanganSelect.addEventListener('change', function() {
        const ruangan = this.value;
        
        console.log('🏢 Ruangan selected:', ruangan);
        
        // Reset dependent selects
        jenisSelect.innerHTML = '<option value="">Loading jenis barang...</option>';
        jenisSelect.disabled = true;
        barangSelect.innerHTML = '<option value="">-- Pilih Jenis Barang Dulu --</option>';
        barangSelect.disabled = true;

        if (!ruangan) {
            jenisSelect.innerHTML = '<option value="">-- Pilih Ruangan Dulu --</option>';
            jenisSelect.disabled = true;
            return;
        }

        // ✅ Load jenis barang berdasarkan ruangan
        loadJenisByRuangan(ruangan);
    });

    /**
     * ========================================
     * EVENT 2: JENIS BARANG CHANGED
     * ========================================
     */
    jenisSelect.addEventListener('change', function() {
        const jenisId = this.value;
        const ruangan = ruanganSelect.value;

        console.log('📦 Jenis barang selected:', jenisId);

        barangSelect.innerHTML = '<option value="">Loading barang...</option>';
        barangSelect.disabled = true;

        if (!jenisId || !ruangan) {
            barangSelect.innerHTML = '<option value="">-- Pilih Jenis Barang Dulu --</option>';
            barangSelect.disabled = true;
            return;
        }

        // ✅ Load barang berdasarkan ruangan dan jenis
        loadBarangByRuanganJenis(ruangan, jenisId);
    });

    /**
     * ========================================
     * FUNCTION: Load Jenis Barang by Ruangan
     * ========================================
     */
    function loadJenisByRuangan(ruangan) {
        console.log('🔄 [JENIS] Loading jenis for ruangan:', ruangan);
        
        const url = `{{ url('/kerusakan/api/jenis-by-ruangan') }}/${encodeURIComponent(ruangan)}`;
        console.log('📡 [JENIS] Fetching from:', url);
        
        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => {
            console.log('📥 [JENIS] Response status:', res.status);
            if (!res.ok) {
                throw new Error(`HTTP ${res.status}: ${res.statusText}`);
            }
            return res.json();
        })
        .then(data => {
            console.log('📦 [JENIS] Data received:', data);
            
            let jenisList = [];
            
            if (data.success !== false && data.data) {
                jenisList = data.data;
            } else if (Array.isArray(data)) {
                jenisList = data;
            } else {
                console.error('❌ [JENIS] Invalid data format:', data);
                throw new Error('Format data tidak valid');
            }

            console.log('📍 [JENIS] Jenis list:', jenisList);

            // ✅ Populate jenis select
            jenisSelect.innerHTML = '<option value="">-- Pilih Jenis Barang --</option>';
            
            if (jenisList.length > 0) {
                jenisList.forEach(jenis => {
                    const option = document.createElement('option');
                    option.value = jenis.id_jenis;
                    option.textContent = jenis.nm_jenis;
                    
                    // Set old value jika ada
                    if (oldJenis && oldJenis == jenis.id_jenis) {
                        option.selected = true;
                        console.log('✅ [JENIS] Set old jenis:', jenis.nm_jenis);
                    }
                    
                    jenisSelect.appendChild(option);
                });
                
                jenisSelect.disabled = false;
                console.log('✅ [JENIS] Select ready with', jenisList.length, 'options');
            } else {
                console.warn('⚠️ [JENIS] No jenis found for this ruangan');
                jenisSelect.innerHTML = '<option value="">❌ Tidak ada jenis barang di ruangan ini</option>';
                jenisSelect.disabled = true;
            }

            // ✅ Auto-trigger change jika ada old value
            if (oldJenis && jenisSelect.querySelector(`option[value="${oldJenis}"]`)) {
                console.log('🔄 [JENIS] Auto-triggering jenis change for:', oldJenis);
                jenisSelect.value = oldJenis;
                jenisSelect.dispatchEvent(new Event('change'));
            }
        })
        .catch(err => {
            console.error('❌ [JENIS] Error loading jenis:', err);
            
            jenisSelect.innerHTML = '<option value="">❌ Error loading jenis</option>';
            jenisSelect.disabled = false;
            
            alert('⚠️ Gagal memuat data jenis barang.\n\nError: ' + err.message + '\n\nSilakan refresh halaman atau hubungi admin.');
        });
    }

    /**
     * ========================================
     * FUNCTION: Load Barang by Ruangan + Jenis
     * ========================================
     */
    function loadBarangByRuanganJenis(ruangan, jenisId) {
        const url = `{{ url('/kerusakan/api/barang-by-ruangan-jenis') }}?ruangan=${encodeURIComponent(ruangan)}&jenis_id=${jenisId}`;

        console.log('🔄 [BARANG] Loading barang from:', url);

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => {
            console.log('📥 [BARANG] Response status:', res.status);
            if (!res.ok) {
                throw new Error(`HTTP ${res.status}: ${res.statusText}`);
            }
            return res.json();
        })
        .then(data => {
            console.log('📦 [BARANG] Data received:', data);
            
            barangSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
            
            if (Array.isArray(data) && data.length > 0) {
                data.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id_barang;
                    
                    // ✅ Gunakan display_text yang sudah diformat dengan pemegang
                    option.textContent = item.display_text || 
                                        (item.pemegang ? `👤 ${item.pemegang} | ${item.merk || item.nama_barang}` : 
                                        item.merk || item.nama_barang || `Barang ${item.id_barang}`);
                    
                    // Set old value jika ada
                    if (oldBarang && oldBarang == item.id_barang) {
                        option.selected = true;
                        console.log('✅ [BARANG] Set old barang:', item.id_barang);
                    }
                    
                    barangSelect.appendChild(option);
                });
                
                barangSelect.disabled = false;
                console.log('✅ [BARANG] Select ready with', data.length, 'items');
            } else {
                barangSelect.innerHTML = '<option value="">❌ Tidak ada barang di ruangan dan jenis ini</option>';
                barangSelect.disabled = true;
                console.warn('⚠️ [BARANG] No barang found for ruangan:', ruangan, 'jenis:', jenisId);
            }
        })
        .catch(err => {
            console.error('❌ [BARANG] Error loading barang:', err);
            barangSelect.innerHTML = '<option value="">❌ Error loading barang</option>';
            barangSelect.disabled = false;
            
            alert('⚠️ Gagal memuat data barang.\n\nError: ' + err.message + '\n\nSilakan coba lagi atau hubungi admin.');
        });
    }

    /**
     * ========================================
     * AUTO-LOAD: Restore old values after validation error
     * ========================================
     */
    if (oldRuangan) {
        console.log('🔄 [INIT] Auto-loading with old ruangan:', oldRuangan);
        ruanganSelect.value = oldRuangan;
        ruanganSelect.dispatchEvent(new Event('change'));
    } else {
        console.log('ℹ️ [INIT] No old values, form ready for new input');
    }
});
</script>
@endsection