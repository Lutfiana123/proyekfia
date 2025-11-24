@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-8 mt-8">
    <h2 class="text-3xl font-bold mb-8 text-gray-700 dark:text-gray-100">
        <i class="fas fa-edit text-blue-600 mr-3"></i>
        Edit Laporan Kerusakan
    </h2>

    @if ($errors->any())
    <div class="mb-6 p-4 rounded-lg bg-red-50 dark:bg-red-900 border-l-4 border-red-400">
        <div class="flex items-center mb-2">
            <i class="fas fa-exclamation-triangle text-red-400 mr-2"></i>
            <h4 class="font-medium text-red-800 dark:text-red-200">Terjadi kesalahan validasi:</h4>
        </div>
        <ul class="list-disc list-inside text-red-700 dark:text-red-300 space-y-1">
            @foreach ($errors->all() as $error)
            <li class="text-sm">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('kerusakan.update', $kerusakan->id_rusak) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- Data Pelapor --}}
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                <i class="fas fa-user-circle text-blue-600 mr-2"></i>
                Data Pelapor
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Nama Pegawai</label>
                    <input type="text" name="nama" value="{{ old('nama', $kerusakan->nama) }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white" readonly>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">NIP Pelapor</label>
                    <input type="text" name="nip" value="{{ old('nip', $kerusakan->nip) }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white" readonly>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Bidang</label>
                    <input type="text" name="bidang" value="{{ old('bidang', $kerusakan->bidang) }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white" readonly>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal Lapor</label>
                    <input type="date" name="tanggal_lapor"
                        value="{{ old('tanggal_lapor', \Carbon\Carbon::parse($kerusakan->tgl_lapor)->format('Y-m-d')) }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                </div>
            </div>
        </div>

        {{-- Detail Kerusakan --}}
        <div class="bg-gradient-to-r from-orange-50 to-red-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                <i class="fas fa-tools text-orange-600 mr-2"></i>
                Detail Kerusakan
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- 🏢 LEVEL 1: Ruangan --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        Ruangan/Lokasi <span class="text-red-500">*</span>
                    </label>
                    <select name="ruangan" id="ruangan"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
                        <option value="">-- Loading... --</option>
                    </select>
                </div>

                {{-- 📦 LEVEL 2: Jenis Barang --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        Jenis Barang <span class="text-red-500">*</span>
                    </label>
                    <select name="id_jenis" id="id_jenis"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
                        <option value="">-- Loading... --</option>
                    </select>
                </div>

                {{-- 🔧 LEVEL 3: Barang --}}
                <div class="md:col-span-2">
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        Barang <span class="text-red-500">*</span>
                    </label>
                    <select name="id_barang" id="id_barang"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white" required>
                        <option value="">-- Loading... --</option>
                    </select>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="mt-6">
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    Deskripsi Kerusakan <span class="text-red-500">*</span>
                </label>
                <textarea name="deskripsi_rusak" rows="4"
                    class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                           bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                    required>{{ old('deskripsi_rusak', $kerusakan->deskripsi_rusak) }}</textarea>
            </div>

            {{-- Upload File --}}
            <div class="mt-6">
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                    Upload File/Gambar Baru
                </label>
                
                @if($kerusakan->gambar)
                <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">File saat ini: {{ $kerusakan->gambar }}</span>
                </div>
                @endif

                <input type="file" name="gambar" accept="image/*"
                    class="w-full p-4 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                           file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                           file:bg-orange-50 file:text-orange-700">
                <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                    Format: JPG, PNG. Maks 5MB. Kosongkan jika tidak ingin mengubah.
                </div>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end space-x-4">
            <a href="{{ route('kerusakan.index') }}"
                class="px-6 py-3 rounded-xl bg-gray-200 dark:bg-gray-700
                      text-gray-800 dark:text-gray-200 font-semibold
                      hover:bg-gray-300 dark:hover:bg-gray-600 transition-all">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>

            <button type="submit"
                class="px-8 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700
                       text-white font-semibold shadow-lg
                       hover:from-blue-700 hover:to-blue-800 transition-all">
                <i class="fas fa-save mr-2"></i>
                Update Laporan
            </button>
        </div>
    </form>
</div>

{{-- ✅ JAVASCRIPT LENGKAP TANPA POTONGAN - EDIT MODE --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ruanganSelect = document.getElementById('ruangan');
    const jenisSelect = document.getElementById('id_jenis');
    const barangSelect = document.getElementById('id_barang');

    // ✅ Data dari PHP (current values dari database)
    const currentRuangan = {!! json_encode(old('ruangan', $kerusakan->barang->lokasi ?? 'Lainnya')) !!};
    const initialJenisId = {!! json_encode(old('id_jenis', $kerusakan->barang->id_jenis ?? '')) !!};
    const selectedBarangId = {!! json_encode(old('id_barang', $kerusakan->id_barang)) !!};
    const daftarRuangan = {!! json_encode($daftarRuangan) !!};

    console.log('🔄 [EDIT] Form initialization:', {
        currentRuangan,
        initialJenisId,
        selectedBarangId,
        totalRuangan: daftarRuangan.length
    });

    /**
     * ========================================
     * EVENT 1: RUANGAN CHANGED
     * ========================================
     */
    ruanganSelect.addEventListener('change', function() {
        loadJenisByRuangan(this.value);
    });

    /**
     * ========================================
     * EVENT 2: JENIS CHANGED
     * ========================================
     */
    jenisSelect.addEventListener('change', function() {
        const ruangan = ruanganSelect.value;
        const jenisId = this.value;
        if (ruangan && jenisId) {
            loadBarangByRuanganJenis(ruangan, jenisId, selectedBarangId);
        }
    });

    /**
     * ========================================
     * FUNCTION: Load Jenis by Ruangan
     * ========================================
     */
    function loadJenisByRuangan(ruangan) {
        console.log('🔄 [JENIS] Loading jenis for ruangan:', ruangan);
        
        jenisSelect.innerHTML = '<option value="">Loading jenis barang...</option>';
        barangSelect.innerHTML = '<option value="">-- Pilih Jenis Barang Dulu --</option>';

        if (!ruangan) return;

        const url = `{{ url('/kerusakan/api/jenis-by-ruangan') }}/${encodeURIComponent(ruangan)}`;
        
        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => {
            if (!res.ok) {
                throw new Error(`HTTP ${res.status}: ${res.statusText}`);
            }
            return res.json();
        })
        .then(data => {
            console.log('📦 [JENIS] Data received:', data);
            
            const jenisList = data.data || data;
            
            jenisSelect.innerHTML = '<option value="">-- Pilih Jenis Barang --</option>';
            
            if (jenisList && jenisList.length > 0) {
                jenisList.forEach(jenis => {
                    const option = document.createElement('option');
                    option.value = jenis.id_jenis;
                    option.textContent = jenis.nm_jenis;
                    if (initialJenisId == jenis.id_jenis) {
                        option.selected = true;
                        console.log('✅ [JENIS] Set current jenis:', jenis.nm_jenis);
                    }
                    jenisSelect.appendChild(option);
                });
                
                jenisSelect.disabled = false;
                
                // ✅ Auto-trigger change jika ada initial value
                if (initialJenisId) {
                    console.log('🔄 [JENIS] Auto-triggering jenis change for:', initialJenisId);
                    setTimeout(() => {
                        jenisSelect.dispatchEvent(new Event('change'));
                    }, 100);
                }
            } else {
                console.warn('⚠️ [JENIS] No jenis found for this ruangan');
                jenisSelect.innerHTML = '<option value="">❌ Tidak ada jenis barang di ruangan ini</option>';
                jenisSelect.disabled = true;
            }
        })
        .catch(err => {
            console.error('❌ [JENIS] Error loading jenis:', err);
            jenisSelect.innerHTML = '<option value="">❌ Error loading jenis barang</option>';
            jenisSelect.disabled = false;
        });
    }

    /**
     * ========================================
     * FUNCTION: Load Barang by Ruangan + Jenis
     * ========================================
     */
    function loadBarangByRuanganJenis(ruangan, jenisId, selectedId = null) {
        console.log('🔍 [BARANG] Loading barang for ruangan:', ruangan, 'jenis:', jenisId);
        
        barangSelect.innerHTML = '<option value="">Loading barang...</option>';

        const url = `{{ url('/kerusakan/api/barang-by-ruangan-jenis') }}?ruangan=${encodeURIComponent(ruangan)}&jenis_id=${jenisId}`;

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => {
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
                    const displayText = item.display_text || 
                                      (item.pemegang ? `👤 ${item.pemegang} | ${item.merk || item.nama_barang}` : 
                                      item.merk || item.nama_barang || `Barang ${item.id_barang}`);
                    
                    const option = document.createElement('option');
                    option.value = item.id_barang;
                    option.textContent = displayText;
                    
                    if (selectedId && selectedId == item.id_barang) {
                        option.selected = true;
                        console.log('✅ [BARANG] Set current barang:', item.id_barang);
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
        });
    }

    /**
     * ========================================
     * INIT: Load ruangan list
     * ========================================
     */
    console.log('🏢 [INIT] Initializing ruangan dropdown with:', daftarRuangan.length, 'items');
    
    ruanganSelect.innerHTML = '<option value="">-- Pilih Ruangan --</option>';
    
    if (daftarRuangan && daftarRuangan.length > 0) {
        daftarRuangan.forEach((ruangan, index) => {
            const option = document.createElement('option');
            option.value = ruangan;
            option.textContent = ruangan;
            if (currentRuangan === ruangan) {
                option.selected = true;
                console.log('✅ [INIT] Set current ruangan:', ruangan);
            }
            ruanganSelect.appendChild(option);
        });

        // ✅ Auto-load jika ada currentRuangan
        if (currentRuangan) {
            console.log('🔄 [INIT] Auto-loading jenis for current ruangan:', currentRuangan);
            setTimeout(() => {
                loadJenisByRuangan(currentRuangan);
            }, 500);
        }
    } else {
        console.error('❌ [INIT] No ruangan data available');
        ruanganSelect.innerHTML = '<option value="">❌ Error loading ruangan</option>';
    }
});
</script>
@endsection