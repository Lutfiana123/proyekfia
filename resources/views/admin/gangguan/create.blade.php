@extends('layouts.admin')

@section('title', 'Tambah Laporan Gangguan - Admin')
@section('subtitle', 'Buat laporan gangguan baru untuk pegawai')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-8 mt-8 transition-colors duration-500">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-gray-700 dark:text-gray-100 flex items-center">
            <i class="fas fa-plus-circle text-red-600 mr-3"></i>
            Form Tambah Laporan Gangguan
        </h2>
        <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
            <i class="fas fa-calendar-alt"></i>
            <span>{{ now()->format('d M Y, H:i') }}</span>
        </div>
    </div>

    {{-- Progress Indicator --}}
    <div class="mb-8">
        <div class="flex items-center justify-center space-x-4">
            <div class="flex items-center text-red-600">
                <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white text-sm font-bold">1</div>
                <span class="ml-2 font-medium">Data Pelapor</span>
            </div>
            <div class="w-16 h-1 bg-red-600"></div>
            <div class="flex items-center text-red-600">
                <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white text-sm font-bold">2</div>
                <span class="ml-2 font-medium">Detail Gangguan</span>
            </div>
            <div class="w-16 h-1 bg-red-600"></div>
            <div class="flex items-center text-red-600">
                <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white text-sm font-bold">3</div>
                <span class="ml-2 font-medium">Konfirmasi</span>
            </div>
        </div>
    </div>

    {{-- Error Validasi --}}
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

    <form action="{{ route('admin.gangguan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        {{-- Section 1: Data Pelapor --}}
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-gray-500">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-user-circle text-gray-600 mr-2"></i>
                Data Pelapor
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Pilih Pegawai --}}
                <div class="md:col-span-2">
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-user-tie text-gray-400 mr-2 text-sm"></i>
                        Pilih Pegawai <span class="text-red-500">*</span>
                    </label>
                    <select name="id_pegawai" required
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-300">
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($pegawaiList as $pegawai)
                        <option value="{{ $pegawai->id }}" {{ old('id_pegawai') == $pegawai->id ? 'selected' : '' }}>
                            {{ $pegawai->nama }} - {{ $pegawai->nip }} ({{ $pegawai->unitKerja->nama_unit ?? 'N/A' }})
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal Lapor --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-calendar text-gray-400 mr-2 text-sm"></i>
                        Tanggal Lapor <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_lapor" value="{{ old('tanggal_lapor', now()->format('Y-m-d')) }}" required
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-300 dark:[color-scheme:dark]">
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-tasks text-gray-400 mr-2 text-sm"></i>
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" required
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-300">
                        <option value="diajukan" {{ old('status') == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                        <option value="proses_perbaikan" {{ old('status') == 'proses_perbaikan' ? 'selected' : '' }}>Proses Perbaikan</option>
                        <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                {{-- Prioritas --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-exclamation-circle text-gray-400 mr-2 text-sm"></i>
                        Prioritas <span class="text-red-500">*</span>
                    </label>
                    <select name="prioritas" required
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-300">
                        <option value="rendah" {{ old('prioritas') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="sedang" {{ old('prioritas') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="tinggi" {{ old('prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                        <option value="kritis" {{ old('prioritas') == 'kritis' ? 'selected' : '' }}>Kritis</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Section 2: Jenis Laporan --}}
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-blue-500">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-clipboard-list text-blue-600 mr-2"></i>
                Jenis Laporan
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <label class="flex items-center p-4 border-2 border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-blue-50 dark:hover:bg-gray-700 transition-all duration-200 jenis-laporan-option bg-white dark:bg-gray-800">
                    <input type="radio" name="jenis_laporan" value="gangguan_jaringan" class="mr-3" required 
                           {{ old('jenis_laporan') == 'gangguan_jaringan' ? 'checked' : '' }}>
                    <div>
                        <div class="font-semibold text-gray-800 dark:text-gray-200">Gangguan Jaringan/Internet</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Masalah koneksi, internet lambat, dll</div>
                    </div>
                </label>

                <label class="flex items-center p-4 border-2 border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-green-50 dark:hover:bg-gray-700 transition-all duration-200 jenis-laporan-option bg-white dark:bg-gray-800">
                    <input type="radio" name="jenis_laporan" value="setting_jaringan" class="mr-3" required
                           {{ old('jenis_laporan') == 'setting_jaringan' ? 'checked' : '' }}>
                    <div>
                        <div class="font-semibold text-gray-800 dark:text-gray-200">Permintaan Setting Jaringan</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Setup jaringan, konfigurasi, dll</div>
                    </div>
                </label>

                <label class="flex items-center p-4 border-2 border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-purple-50 dark:hover:bg-gray-700 transition-all duration-200 jenis-laporan-option bg-white dark:bg-gray-800">
                    <input type="radio" name="jenis_laporan" value="gangguan_perangkat" class="mr-3" required
                           {{ old('jenis_laporan') == 'gangguan_perangkat' ? 'checked' : '' }}>
                    <div>
                        <div class="font-semibold text-gray-800 dark:text-gray-200">Gangguan Perangkat TI</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Masalah PC, printer, hardware lain</div>
                    </div>
                </label>
            </div>
        </div>

        {{-- Section 3: Detail Gangguan --}}
        <div class="bg-gradient-to-r from-red-50 to-pink-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-red-500">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-info-circle text-red-600 mr-2"></i>
                Detail Gangguan
            </h3>

            <div class="space-y-6">
                {{-- Judul --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-heading text-red-500 mr-2"></i>
                        Judul Gangguan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-300"
                        placeholder="Contoh: Gangguan Internet di Ruang Kerja...">
                </div>

                {{-- Keterangan --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-edit text-red-500 mr-2"></i>
                        Keterangan Detail <span class="text-red-500">*</span>
                    </label>
                    <textarea name="keterangan" rows="6" required
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-300 resize-none"
                        placeholder="Jelaskan detail gangguan secara lengkap...">{{ old('keterangan') }}</textarea>
                </div>

                {{-- Perangkat Terkait --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Jenis Barang --}}
                    <div>
                        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 optional-field">
                            <i class="fas fa-tags mr-2 text-gray-500"></i>Jenis Perangkat
                        </label>
                        <select name="id_jenis_barang" id="id_jenis_barang"
                            class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                                   bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-300">
                            <option value="">-- Pilih Jenis Perangkat (Opsional) --</option>
                            @foreach ($jenisBarangList as $jenis)
                            <option value="{{ $jenis->id_jenis }}" {{ old('id_jenis_barang') == $jenis->id_jenis ? 'selected' : '' }}>
                                {{ $jenis->nm_jenis }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Barang Spesifik --}}
                    <div>
                        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 optional-field">
                            <i class="fas fa-cube mr-2 text-gray-500"></i>Perangkat Spesifik
                        </label>
                        <select name="id_barang" id="id_barang"
                            class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                                   bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-300">
                            <option value="">-- Pilih Perangkat (Opsional) --</option>
                        </select>
                    </div>
                </div>

                {{-- Setting Jaringan Fields (Hidden by Default) --}}
                <div id="settingJaringanFields" class="hidden space-y-4 bg-yellow-50 dark:bg-yellow-900 p-4 rounded-lg border-l-4 border-yellow-400">
                    <h4 class="font-semibold text-gray-800 dark:text-gray-200 mb-3">
                        <i class="fas fa-info-circle mr-2"></i>Informasi Setting Jaringan
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Lokasi Setting</label>
                            <input type="text" name="lokasi_setting" value="{{ old('lokasi_setting') }}"
                                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                       bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                placeholder="Contoh: Ruang Meeting Lantai 3">
                        </div>

                        <div>
                            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Jumlah Perangkat</label>
                            <input type="number" name="jumlah_perangkat" value="{{ old('jumlah_perangkat') }}" min="1"
                                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                       bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                placeholder="Contoh: 5">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal Penggunaan</label>
                            <input type="date" name="tanggal_penggunaan" value="{{ old('tanggal_penggunaan') }}"
                                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                       bg-white dark:bg-gray-800 text-gray-900 dark:text-white dark:[color-scheme:dark]">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 4: Lampiran --}}
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-indigo-500">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-paperclip text-indigo-600 mr-2"></i>
                Lampiran (Opsional)
            </h3>

            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Upload File Pendukung</label>
                <input type="file" name="file_lampiran" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-800 text-gray-900 dark:text-white file:mr-4 file:py-2 file:px-4
                           file:rounded-full file:border-0 file:text-sm file:font-semibold
                           file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100
                           dark:file:bg-indigo-900 dark:file:text-indigo-300 dark:hover:file:bg-indigo-800">
                <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                    <i class="fas fa-info-circle mr-1"></i>
                    Format: JPG, PNG, PDF, DOC, DOCX (Max: 5MB)
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('admin.gangguan.index') }}"
                class="group px-6 py-3 rounded-xl bg-gray-200 dark:bg-gray-700
                      text-gray-800 dark:text-gray-200 font-semibold
                      hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-200
                      flex items-center space-x-2 transform hover:scale-105 w-full sm:w-auto justify-center">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform duration-200"></i>
                <span>Kembali ke Daftar</span>
            </a>

            <button type="submit" id="submitBtn"
                class="group px-8 py-3 rounded-xl bg-gradient-to-r from-red-600 to-red-700
                       text-white font-semibold shadow-lg hover:shadow-xl
                       hover:from-red-700 hover:to-red-800 transition-all duration-200
                       flex items-center space-x-2 transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed w-full sm:w-auto justify-center">
                <i class="fas fa-save group-hover:rotate-12 transition-transform duration-200"></i>
                <span>Simpan Laporan Gangguan</span>
            </button>
        </div>
    </form>
</div>

{{-- Loading Overlay --}}
<div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 flex items-center space-x-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
            <span class="text-gray-700 dark:text-gray-300 font-medium">Menyimpan data...</span>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const submitBtn = document.getElementById('submitBtn');
        const jenisLaporanRadios = document.querySelectorAll('input[name="jenis_laporan"]');
        const settingJaringanFields = document.getElementById('settingJaringanFields');

        // Toggle setting jaringan fields
        jenisLaporanRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'setting_jaringan') {
                    settingJaringanFields.classList.remove('hidden');
                } else {
                    settingJaringanFields.classList.add('hidden');
                }
            });
        });

        // Show setting fields if already selected
        const selectedJenis = document.querySelector('input[name="jenis_laporan"]:checked');
        if (selectedJenis && selectedJenis.value === 'setting_jaringan') {
            settingJaringanFields.classList.remove('hidden');
        }

        // Setup dropdown barang
        setupDropdownBarang('id_jenis_barang', 'id_barang');

        function setupDropdownBarang(jenisSelectId, barangSelectId) {
            const jenisSelect = document.getElementById(jenisSelectId);
            const barangSelect = document.getElementById(barangSelectId);

            if (!jenisSelect || !barangSelect) return;

            function loadBarang(jenisId) {
                // Reset barang select dengan loading state
                barangSelect.innerHTML = '<option value="">Loading barang...</option>';
                barangSelect.disabled = true;

                if (!jenisId || jenisId === '') {
                    barangSelect.innerHTML = '<option value="">-- Pilih Jenis Perangkat Dulu --</option>';
                    barangSelect.disabled = false;
                    return;
                }

                // Gunakan route yang sesuai untuk admin gangguan
                const url = `/admin/gangguan/barang-by-jenis?jenis_id=${jenisId}`;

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
                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Reset select
                        barangSelect.innerHTML = '<option value="">-- Pilih Perangkat (Opsional) --</option>';

                        if (data.success && Array.isArray(data.data) && data.data.length > 0) {
                            data.data.forEach((item) => {
                                // Buat text untuk option
                                let text = item.nama_barang || item.merk || 'Perangkat';
                                if (item.kode_barang) text += ' (' + item.kode_barang + ')';
                                if (item.lokasi) text += ' - ' + item.lokasi;

                                // Buat option
                                const option = document.createElement('option');
                                const barangId = item.id;

                                if (barangId) {
                                    option.value = barangId;
                                    option.textContent = text;
                                    barangSelect.appendChild(option);
                                }
                            });

                            barangSelect.disabled = false;
                        } else {
                            barangSelect.innerHTML = '<option value="">Tidak ada perangkat untuk jenis ini</option>';
                            barangSelect.disabled = false;
                        }
                    })
                    .catch(err => {
                        console.error('Error loading barang:', err);
                        barangSelect.innerHTML = '<option value="">Error loading data</option>';
                        barangSelect.disabled = false;
                    });
            }

            // Event listener untuk perubahan jenis barang
            jenisSelect.addEventListener('change', function() {
                const selectedValue = this.value;
                loadBarang(selectedValue);
            });

            // Load barang saat halaman dimuat jika sudah ada jenis yang dipilih
            if (jenisSelect.value) {
                loadBarang(jenisSelect.value);
            }
        }

        // Form validation and submission
        form.addEventListener('submit', function(e) {
            let isValid = true;

            // Clear previous errors
            document.querySelectorAll('.field-error').forEach(field => {
                field.classList.remove('field-error');
            });

            // Validate required fields
            const requiredFields = [
                'id_pegawai', 'jenis_laporan', 'judul', 'keterangan', 
                'tanggal_lapor', 'status', 'prioritas'
            ];

            requiredFields.forEach(fieldName => {
                const field = document.querySelector(`[name="${fieldName}"]`);
                if (field && (!field.value || !field.value.trim())) {
                    field.classList.add('field-error');
                    isValid = false;
                }
            });

            // Validate radio buttons
            const jenisLaporanSelected = document.querySelector('input[name="jenis_laporan"]:checked');
            if (!jenisLaporanSelected) {
                isValid = false;
                // Highlight all jenis laporan options
                document.querySelectorAll('.jenis-laporan-option').forEach(option => {
                    option.classList.add('border-red-500');
                });
            }

            if (!isValid) {
                e.preventDefault();
                
                // Show notification
                showNotification('Mohon lengkapi semua field yang wajib diisi', 'error');

                // Scroll to first error
                const firstError = document.querySelector('.field-error');
                if (firstError) {
                    firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    firstError.focus();
                }

                return false;
            }

            // Show loading
            loadingOverlay.classList.remove('hidden');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
        });

        // Remove error classes on input
        document.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('input', function() {
                this.classList.remove('field-error');
            });

            field.addEventListener('change', function() {
                this.classList.remove('field-error');
                if (this.name === 'jenis_laporan') {
                    document.querySelectorAll('.jenis-laporan-option').forEach(option => {
                        option.classList.remove('border-red-500');
                    });
                }
            });
        });

        // Auto-restore button if page comes back
        window.addEventListener('pageshow', function() {
            if (submitBtn && submitBtn.disabled) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Simpan Laporan Gangguan';
            }
            loadingOverlay.classList.add('hidden');
        });

        // Simple notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            const colors = {
                'info': 'bg-blue-500',
                'error': 'bg-red-500',
                'warning': 'bg-yellow-500',
                'success': 'bg-green-500'
            };

            notification.className = `fixed top-4 right-4 p-4 rounded-lg text-white z-50 max-w-sm ${colors[type] || colors.info}`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 
                        type === 'warning' ? 'exclamation-triangle' :
                        type === 'success' ? 'check-circle' : 'info-circle'} mr-2"></i>
                    <span>${message}</span>
                </div>
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 5000);
        }
    });
</script>

<style>
    @media (prefers-color-scheme: dark) {
        input[type="date"],
        select {
            background-color: #1f2937 !important;
            color: #fff !important;
            border-color: #4b5563 !important;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }

        input[type="file"]::file-selector-button {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            margin-right: 16px;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button:hover {
            background: #4338ca;
        }
    }

    .field-error {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
        background-color: #fef2f2 !important;
    }

    .field-error:focus {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.2) !important;
    }

    button[type="submit"]:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none !important;
    }

    /* Optional field styling */
    .optional-field::after {
        content: " (opsional)";
        color: #6b7280;
        font-size: 0.875rem;
        font-weight: normal;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .max-w-6xl {
            max-width: 100%;
            margin: 1rem;
            padding: 1rem;
        }
    }

    /* Custom radio button styling */
    .jenis-laporan-option input[type="radio"]:checked + div {
        font-weight: 600;
    }

    .jenis-laporan-option.border-red-500 {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.2);
    }
</style>
@endsection