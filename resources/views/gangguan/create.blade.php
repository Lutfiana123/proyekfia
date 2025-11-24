@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-8 mt-8 transition-colors duration-500">
    <h2 class="text-3xl font-bold mb-8 text-gray-700 dark:text-gray-100 border-b pb-4">
        <i class="fas fa-exclamation-triangle mr-3 text-orange-600"></i>
        Form Laporan Gangguan IT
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

    {{-- Alert jika user tidak login --}}
    @if(!session('is_logged_in'))
    <div class="mb-6 p-4 rounded-lg bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 border border-red-300 dark:border-red-700">
        <div class="flex items-center">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <strong class="text-red-900 dark:text-red-100">Perhatian!</strong>
            <span class="ml-1 text-red-700 dark:text-red-300">Anda belum login. Silakan login terlebih dahulu.</span>
        </div>
    </div>
    @endif

    <form action="{{ route('gangguan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="gangguanForm" novalidate>
        @csrf

        {{-- Section: Pilih Jenis Laporan --}}
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-blue-500">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-clipboard-list text-blue-600 mr-2"></i>
                Jenis Laporan
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <label class="flex items-center p-4 border-2 border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-blue-50 dark:hover:bg-gray-700 transition-all duration-200 jenis-laporan-option bg-white dark:bg-gray-800">
                    <input type="radio" name="jenis_laporan" value="gangguan_jaringan" class="mr-3" required>
                    <div>
                        <div class="font-semibold text-gray-800 dark:text-gray-200">Gangguan Jaringan/Internet</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Masalah koneksi, internet lambat, dll</div>
                    </div>
                </label>

                <label class="flex items-center p-4 border-2 border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-green-50 dark:hover:bg-gray-700 transition-all duration-200 jenis-laporan-option bg-white dark:bg-gray-800">
                    <input type="radio" name="jenis_laporan" value="setting_jaringan" class="mr-3" required>
                    <div>
                        <div class="font-semibold text-gray-800 dark:text-gray-200">Permintaan Setting Jaringan</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Setup jaringan, konfigurasi, dll</div>
                    </div>
                </label>

                <label class="flex items-center p-4 border-2 border-gray-200 dark:border-gray-600 rounded-lg cursor-pointer hover:bg-purple-50 dark:hover:bg-gray-700 transition-all duration-200 jenis-laporan-option bg-white dark:bg-gray-800">
                    <input type="radio" name="jenis_laporan" value="gangguan_perangkat" class="mr-3" required>
                    <div>
                        <div class="font-semibold text-gray-800 dark:text-gray-200">Gangguan Perangkat TI</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Masalah PC, printer, hardware lain</div>
                    </div>
                </label>
            </div>
            @error('jenis_laporan')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- Section: Data Pelapor --}}
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-gray-500">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-user-circle text-gray-600 mr-2"></i>
                Data Pelapor
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- NIP --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-id-card mr-2 text-orange-500"></i>NIP <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nip"
                        value="{{ old('nip', $currentUser->nip ?? session('nip') ?? '') }}"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-gray-100 dark:bg-gray-700
                               text-gray-900 dark:text-white cursor-not-allowed font-mono"
                        readonly required>
                    @error('nip')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-user mr-2 text-orange-500"></i>Nama <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama"
                        value="{{ old('nama', $currentUser->nama ?? session('nama') ?? '') }}"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-gray-100 dark:bg-gray-700
                               text-gray-900 dark:text-white cursor-not-allowed"
                        readonly required>
                    @error('nama')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Unit Kerja --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-building mr-2 text-orange-500"></i>Bidang <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="unit_kerja"
                        value="{{ old('unit_kerja', $currentUser->unitkerja ?? session('bidang') ?? session('unit_kerja') ?? '') }}"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-gray-100 dark:bg-gray-700
                               text-gray-900 dark:text-white cursor-not-allowed"
                        readonly required>
                    @error('unit_kerja')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal Lapor --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-calendar-alt mr-2 text-orange-500"></i>Tanggal Lapor
                    </label>
                    <input type="date" name="tanggal_lapor"
                        value="{{ old('tanggal_lapor', now()->format('Y-m-d')) }}"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-gray-100 dark:bg-gray-700
                               text-gray-900 dark:text-white cursor-not-allowed
                               dark:[color-scheme:dark]"
                        readonly>
                </div>
            </div>
        </div>

        {{-- Section: Detail Gangguan/Permintaan (Dynamic) --}}
        <div id="detailSection" class="hidden">
            {{-- ============================================== --}}
            {{-- SECTION 1: GANGGUAN JARINGAN --}}
            {{-- ============================================== --}}
            <div id="gangguanJaringan" class="section-content hidden bg-gradient-to-r from-red-50 to-pink-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-red-500">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                    <i class="fas fa-wifi text-red-600 mr-2"></i>
                    Detail Gangguan Jaringan/Internet
                </h3>

                <div class="space-y-6">
                    {{-- 1. Pilih Ruangan untuk JARINGAN --}}
                    <div>
                        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                            <i class="fas fa-door-open mr-2 text-red-500"></i>Lokasi Ruangan <span class="text-red-500">*</span>
                        </label>
                        <select name="lokasi_ruangan_jaringan" id="lokasi_ruangan_jaringan"
                            class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                   bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach ($daftarRuangan as $ruangan)
                            <option value="{{ $ruangan }}" {{ old('lokasi_ruangan_jaringan') == $ruangan ? 'selected' : '' }}>{{ $ruangan }}</option>
                            @endforeach
                        </select>
                        @error('lokasi_ruangan_jaringan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 3. Jenis Barang (berdasarkan ruangan) --}}
                    <div>
                        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                            <i class="fas fa-tags mr-2 text-gray-500"></i>Jenis  <span class="text-red-500">*</span>
                        </label>
                        <select name="id_jenis_barang_jaringan" id="id_jenis_barang_jaringan"
                            class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                   bg-white dark:bg-gray-800 text-gray-900 dark:text-white" disabled>
                            <option value="">-- Pilih Ruangan Terlebih Dahulu --</option>
                        </select>
                        @error('id_jenis_barang_jaringan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 4. Perangkat Spesifik (berdasarkan ruangan & jenis) --}}
                    <div>
                        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                            <i class="fas fa-cube mr-2 text-red-500"></i>Perangkat yang Bermasalah <span class="text-red-500">*</span>
                        </label>
                        <select name="id_barang_jaringan" id="id_barang_jaringan"
                            class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                   bg-white dark:bg-gray-800 text-gray-900 dark:text-white" disabled>
                            <option value="">-- Pilih Jenis Perangkat Terlebih Dahulu --</option>
                        </select>
                        @error('id_barang_jaringan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 5. Deskripsi --}}
                    <div>
                        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                            <i class="fas fa-edit mr-2 text-red-500"></i>Deskripsi Gangguan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="deskripsi_gangguan" rows="4"
                            class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                   bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                            placeholder="Jelaskan detail gangguan yang dialami...">{{ old('deskripsi_gangguan') }}</textarea>
                        @error('deskripsi_gangguan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ============================================== --}}
            {{-- SECTION 2: SETTING JARINGAN --}}
            {{-- ============================================== --}}
            <div id="settingJaringan" class="section-content hidden bg-gradient-to-r from-green-50 to-emerald-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-green-500">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                    <i class="fas fa-cogs text-green-600 mr-2"></i>
                    Detail Permintaan Setting Jaringan
                </h3>

                <div class="space-y-6">
                    <div>
                        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                            <i class="fas fa-calendar-plus mr-2 text-green-500"></i>Tanggal Permintaan
                        </label>
                        <input type="date" name="tanggal_permintaan"
                            value="{{ old('tanggal_permintaan', now()->format('Y-m-d')) }}"
                            class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                   bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                                   dark:[color-scheme:dark]">
                    </div>

                    <div class="bg-yellow-50 dark:bg-yellow-900 p-4 rounded-lg border-l-4 border-yellow-400">
                        <h4 class="font-semibold text-gray-800 dark:text-gray-200 mb-3">
                            <i class="fas fa-info-circle mr-2"></i>Informasi Kebutuhan Setting Jaringan
                        </h4>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Pilih Lokasi ruangan yang akan di setting</label>
                                <select name="lokasi_setting" class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                           bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                                    <option value="">--Pilih ruangan--</option>
                                    @foreach ($daftarRuangan as $ruangan)
                                    <option value="{{ strtolower(str_replace(' ', '_', $ruangan)) }}" {{ old('lokasi_setting') == strtolower(str_replace(' ', '_', $ruangan)) ? 'selected' : '' }}>{{ $ruangan }}</option>
                                    @endforeach
                                </select>
                                @error('lokasi_setting')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Jumlah PC/Printer yang akan terhubung ke jaringan</label>
                                <input type="number" name="jumlah_perangkat"
                                    value="{{ old('jumlah_perangkat') }}"
                                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                           bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                    min="1" placeholder="Contoh: 5">
                                @error('jumlah_perangkat')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal akan digunakan/dimanfaatkan</label>
                                <input type="date" name="tanggal_penggunaan"
                                    value="{{ old('tanggal_penggunaan') }}"
                                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                           bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                                           dark:[color-scheme:dark]">
                                @error('tanggal_penggunaan')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                                    <i class="fas fa-edit mr-2 text-green-500"></i>Deskripsi/Informasi tambahan <span class="text-red-500">*</span>
                                </label>
                                <textarea name="deskripsi_setting" rows="4"
                                    class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                           bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                    placeholder="Jelaskan kebutuhan setting jaringan secara detail...">{{ old('deskripsi_setting') }}</textarea>
                                @error('deskripsi_setting')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================== --}}
            {{-- SECTION 3: GANGGUAN PERANGKAT --}}
            {{-- ============================================== --}}
            <div id="gangguanPerangkat" class="section-content hidden bg-gradient-to-r from-purple-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-purple-500">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                    <i class="fas fa-desktop text-purple-600 mr-2"></i>
                    Detail Gangguan Perangkat TI
                </h3>

                <div class="space-y-6">
                    {{-- 1. Pilih Ruangan untuk PERANGKAT --}}
                    <div>
                        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                            <i class="fas fa-door-open mr-2 text-purple-500"></i>Lokasi Ruangan <span class="text-red-500">*</span>
                        </label>
                        <select name="lokasi_ruangan_perangkat" id="lokasi_ruangan_perangkat"
                            class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                   bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach ($daftarRuangan as $ruangan)
                            <option value="{{ $ruangan }}" {{ old('lokasi_ruangan_perangkat') == $ruangan ? 'selected' : '' }}>{{ $ruangan }}</option>
                            @endforeach
                        </select>
                        @error('lokasi_ruangan_perangkat')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 2. Jenis Perangkat TI --}}
                    <div>
                        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                            <i class="fas fa-tags mr-2 text-purple-500"></i>Jenis Perangkat TI <span class="text-red-500">*</span>
                        </label>
                        <select name="id_jenis_barang_perangkat" id="id_jenis_barang_perangkat"
                            class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                   bg-white dark:bg-gray-800 text-gray-900 dark:text-white" disabled>
                            <option value="">-- Pilih Ruangan Terlebih Dahulu --</option>
                        </select>
                        @error('id_jenis_barang_perangkat')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 3. Perangkat TI Spesifik --}}
                    <div>
                        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                            <i class="fas fa-cube mr-2 text-purple-500"></i>Perangkat TI yang Bermasalah <span class="text-red-500">*</span>
                        </label>
                        <select name="id_barang_perangkat" id="id_barang_perangkat"
                            class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                   bg-white dark:bg-gray-800 text-gray-900 dark:text-white" disabled>
                            <option value="">-- Pilih Jenis Perangkat Dulu --</option>
                        </select>
                        @error('id_barang_perangkat')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 4. Deskripsi --}}
                    <div class="bg-orange-50 dark:bg-orange-900 p-4 rounded-lg border-l-4 border-orange-400">
                        <h4 class="font-semibold text-gray-800 dark:text-gray-200 mb-3">
                            <i class="fas fa-clipboard-check mr-2"></i>Tuliskan sejelas-jelasnya
                        </h4>

                        <div>
                            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                                <i class="fas fa-edit mr-2 text-purple-500"></i>Deskripsi gangguan Perangkat TI <span class="text-red-500">*</span>
                            </label>
                            <textarea name="deskripsi_perangkat" rows="6"
                                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                       bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                placeholder="Contoh: Printer Canon tidak bisa print, muncul error code E03...">{{ old('deskripsi_perangkat') }}</textarea>
                            @error('deskripsi_perangkat')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section: Upload File --}}
        <div class="bg-gradient-to-r from-indigo-50 to-blue-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-indigo-500">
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
                @error('file_lampiran')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('gangguan.index') }}"
                class="px-6 py-3 rounded-xl bg-gray-300 dark:bg-gray-700
                       text-gray-800 dark:text-gray-200
                       hover:bg-gray-400 dark:hover:bg-gray-600 transition font-semibold
                       flex items-center">
                <i class="fas fa-times mr-2"></i>
                Batal
            </a>
            <button type="submit" id="submitBtn"
                class="px-8 py-3 rounded-xl bg-gradient-to-r from-orange-600 to-orange-700
                       text-white font-semibold shadow-lg hover:shadow-xl
                       hover:from-orange-700 hover:to-orange-800 transition-all duration-200
                       transform hover:scale-105 flex items-center">
                <i class="fas fa-paper-plane mr-2"></i>
                Kirim Laporan
            </button>
        </div>
    </form>
</div>

{{-- JAVASCRIPT LENGKAP --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ Gangguan form loaded - COMPLETE VERSION');

        const jenisLaporanRadios = document.querySelectorAll('input[name="jenis_laporan"]');
        const detailSection = document.getElementById('detailSection');
        const form = document.getElementById('gangguanForm');

        // ========== 1. SHOW/HIDE SECTIONS ==========
        function showSection(sectionId) {
            // Sembunyikan semua section
            document.querySelectorAll('.section-content').forEach(section => {
                section.classList.add('hidden');
            });
            
            // Tampilkan section yang dipilih
            const targetSection = document.getElementById(sectionId);
            if (targetSection) {
                targetSection.classList.remove('hidden');
            }
            
            // Tampilkan container section
            detailSection.classList.remove('hidden');
        }

        jenisLaporanRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                console.log('Jenis dipilih:', this.value);

                const sectionMap = {
                    'gangguan_jaringan': 'gangguanJaringan',
                    'setting_jaringan': 'settingJaringan',
                    'gangguan_perangkat': 'gangguanPerangkat'
                };

                const sectionId = sectionMap[this.value];
                if (sectionId) {
                    showSection(sectionId);
                }
            });
        });

        // ========== 2. SETUP CASCADING SELECTS ==========
        
        // Setup untuk Gangguan Jaringan
        setupCascadingSelect(
            'lokasi_ruangan_jaringan',
            'id_jenis_barang_jaringan',
            'id_barang_jaringan'
        );

        // Setup untuk Gangguan Perangkat
        setupCascadingSelect(
            'lokasi_ruangan_perangkat',
            'id_jenis_barang_perangkat',
            'id_barang_perangkat'
        );

        function setupCascadingSelect(ruanganId, jenisId, barangId) {
            const ruanganSelect = document.getElementById(ruanganId);
            const jenisSelect = document.getElementById(jenisId);
            const barangSelect = document.getElementById(barangId);

            console.log('🔧 Setup cascading for:', ruanganId, jenisId, barangId);

            if (!ruanganSelect || !jenisSelect || !barangSelect) {
                console.error('❌ Element tidak ditemukan!');
                return;
            }

            // Initialize state
            jenisSelect.disabled = true;
            barangSelect.disabled = true;

            // Event: Pilih Ruangan -> Load Jenis Barang
            ruanganSelect.addEventListener('change', function() {
                const ruangan = this.value;
                console.log('🏢 Ruangan dipilih:', ruangan);

                // Reset jenis dan barang
                jenisSelect.innerHTML = '<option value="">Loading jenis barang...</option>';
                jenisSelect.disabled = true;
                barangSelect.innerHTML = '<option value="">-- Pilih Jenis Barang Dulu --</option>';
                barangSelect.disabled = true;

                if (!ruangan || ruangan === '') {
                    jenisSelect.innerHTML = '<option value="">-- Pilih Ruangan Dulu --</option>';
                    jenisSelect.disabled = true;
                    console.log('⚠️ Ruangan kosong, skip fetch');
                    return;
                }

                const encodedRuangan = encodeURIComponent(ruangan);
                const url = `/gangguan/jenis-by-ruangan/${encodedRuangan}`;
                console.log('📡 Fetching jenis dari:', url);

                fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    console.log('📡 Response status:', response.status);
                    
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('📦 Data jenis diterima:', data);
                    
                    jenisSelect.innerHTML = '<option value="">-- Pilih Jenis Barang --</option>';
                    
                    if (data && data.success && Array.isArray(data.data) && data.data.length > 0) {
                        console.log('✅ Processing', data.data.length, 'jenis barang');
                        
                        data.data.forEach((item, index) => {
                            console.log(`  ${index + 1}. ID: ${item.id_jenis}, Nama: ${item.nm_jenis}`);
                            
                            const opt = document.createElement('option');
                            opt.value = item.id_jenis;
                            opt.textContent = item.nm_jenis || `Jenis ${item.id_jenis}`;
                            jenisSelect.appendChild(opt);
                        });
                        
                        jenisSelect.disabled = false;
                        console.log('✅ Jenis select enabled dengan', jenisSelect.options.length - 1, 'options');
                    } else {
                        console.warn('⚠️ Tidak ada jenis barang di ruangan ini:', ruangan);
                        jenisSelect.innerHTML = '<option value="">Tidak ada jenis barang di ruangan ini</option>';
                        jenisSelect.disabled = false;
                    }
                })
                .catch(err => {
                    console.error('❌ Fetch Error:', err);
                    
                    jenisSelect.innerHTML = '<option value="">Error: ' + err.message + '</option>';
                    jenisSelect.disabled = false;
                    
                    showErrorToast('Error memuat jenis barang: ' + err.message);
                });
            });

            // Event: Pilih Jenis Barang -> Load Barang
            jenisSelect.addEventListener('change', function() {
                const jenisIdVal = this.value;
                const ruangan = ruanganSelect.value;
                
                console.log('🔍 Jenis barang dipilih:', jenisIdVal);
                console.log('🔍 Ruangan saat ini:', ruangan);

                barangSelect.innerHTML = '<option value="">Loading barang...</option>';
                barangSelect.disabled = true;

                if (!jenisIdVal || jenisIdVal === '' || !ruangan || ruangan === '') {
                    barangSelect.innerHTML = '<option value="">-- Pilih Jenis Barang Dulu --</option>';
                    barangSelect.disabled = true;
                    console.log('⚠️ Jenis atau ruangan kosong');
                    return;
                }

                const encodedRuangan = encodeURIComponent(ruangan);
                const encodedJenisId = encodeURIComponent(jenisIdVal);
                const url = `/gangguan/barang-by-ruangan-jenis?ruangan=${encodedRuangan}&jenis_id=${encodedJenisId}`;
                console.log('📡 Fetching barang dari:', url);
                
                fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    console.log('📡 Barang response status:', response.status);
                    
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('📦 Data barang diterima:', data);
                    
                    barangSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
                    
                    if (data && Array.isArray(data) && data.length > 0) {
                        console.log('✅ Processing', data.length, 'barang');
                        
                        data.forEach((item, index) => {
                            console.log(`  ${index + 1}.`, item);
                            
                            const opt = document.createElement('option');
                            const barangId = item.id_barang || item.id;

                            if (barangId) {
                                opt.value = barangId;
                                
                                // Format display dengan pemegang
                                let displayText = item.display_text || item.merk || item.nama_barang || `Barang ${barangId}`;
                                opt.textContent = displayText;
                                
                                barangSelect.appendChild(opt);
                            }
                        });
                        
                        barangSelect.disabled = false;
                        console.log('✅ Barang select enabled dengan', barangSelect.options.length - 1, 'options');
                    } else {
                        console.warn('⚠️ Tidak ada barang tersedia untuk ruangan:', ruangan, 'dan jenis:', jenisIdVal);
                        barangSelect.innerHTML = '<option value="">Tidak ada barang tersedia</option>';
                        barangSelect.disabled = false;
                    }
                })
                .catch(err => {
                    console.error('❌ Fetch Barang Error:', err);
                    
                    barangSelect.innerHTML = '<option value="">Error: ' + err.message + '</option>';
                    barangSelect.disabled = false;
                    
                    showErrorToast('Error memuat barang: ' + err.message);
                });
            });
        }

        // ========== 3. FORM SUBMIT VALIDATION ==========
        if (form) {
            form.addEventListener('submit', function(e) {
                console.log('🔄 Form submitting...');

                const jenisChecked = document.querySelector('input[name="jenis_laporan"]:checked');

                if (!jenisChecked) {
                    e.preventDefault();
                    e.stopPropagation();
                    showErrorToast('Pilih jenis laporan terlebih dahulu!');
                    return false;
                }

                console.log('✅ Jenis:', jenisChecked.value);

                let isValid = true;
                let errorMsg = '';
                let errorField = null;

                // Clear previous visual errors
                document.querySelectorAll('.field-error').forEach(field => {
                    field.classList.remove('field-error');
                });

                if (jenisChecked.value === 'gangguan_jaringan') {
                    const desc = document.querySelector('textarea[name="deskripsi_gangguan"]');
                    const ruangan = document.getElementById('lokasi_ruangan_jaringan');
                    const jenis = document.getElementById('id_jenis_barang_jaringan');
                    const barang = document.getElementById('id_barang_jaringan');

                    if (!ruangan || !ruangan.value) {
                        isValid = false;
                        errorMsg = 'Pilih lokasi ruangan terlebih dahulu!';
                        errorField = ruangan;
                    } else if (!jenis || !jenis.value) {
                        isValid = false;
                        errorMsg = 'Pilih jenis perangkat!';
                        errorField = jenis;
                    } else if (!barang || !barang.value) {
                        isValid = false;
                        errorMsg = 'Pilih perangkat yang bermasalah!';
                        errorField = barang;
                    } else if (!desc || desc.value.trim().length < 10) {
                        isValid = false;
                        errorMsg = 'Deskripsi gangguan minimal 10 karakter!';
                        errorField = desc;
                    }

                } else if (jenisChecked.value === 'setting_jaringan') {
                    const desc = document.querySelector('textarea[name="deskripsi_setting"]');
                    if (!desc || desc.value.trim().length < 10) {
                        isValid = false;
                        errorMsg = 'Deskripsi setting jaringan minimal 10 karakter!';
                        errorField = desc;
                    }

                } else if (jenisChecked.value === 'gangguan_perangkat') {
                    const desc = document.querySelector('textarea[name="deskripsi_perangkat"]');
                    const ruangan = document.getElementById('lokasi_ruangan_perangkat');
                    const jenis = document.getElementById('id_jenis_barang_perangkat');
                    const barang = document.getElementById('id_barang_perangkat');

                    if (!ruangan || !ruangan.value) {
                        isValid = false;
                        errorMsg = 'Pilih lokasi ruangan terlebih dahulu!';
                        errorField = ruangan;
                    } else if (!jenis || !jenis.value) {
                        isValid = false;
                        errorMsg = 'Pilih jenis perangkat!';
                        errorField = jenis;
                    } else if (!barang || !barang.value) {
                        isValid = false;
                        errorMsg = 'Pilih perangkat yang bermasalah!';
                        errorField = barang;
                    } else if (!desc || desc.value.trim().length < 10) {
                        isValid = false;
                        errorMsg = 'Deskripsi gangguan perangkat minimal 10 karakter!';
                        errorField = desc;
                    }
                }

                if (!isValid) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Add visual error to field
                    if (errorField) {
                        errorField.classList.add('field-error');
                        errorField.scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'center' 
                        });
                        errorField.focus();
                    }
                    
                    showErrorToast(errorMsg);
                    return false;
                }

                // Valid! Show loading
                console.log('✅ Valid! Submitting...');
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...';
                }

                return true;
            });
        }

        // ========== 4. HELPER FUNCTIONS ==========
        function showErrorToast(message) {
            // Simple toast notification
            const toast = document.createElement('div');
            toast.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-4 rounded-xl shadow-2xl z-50 animate-bounce';
            toast.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                    <span class="font-semibold">${message}</span>
                </div>
            `;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.style.animation = 'fadeOut 0.5s ease-out';
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }

        console.log('✅ All listeners ready - FORM READY');
    });
</script>

<style>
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

    .hidden {
        display: none !important;
    }

    /* Loading animation untuk select */
    select:disabled {
        opacity: 0.7;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M21 12a9 9 0 11-6.219-8.56'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1rem;
    }

    /* Animation untuk section content */
    .section-content {
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }

    /* Radio button styling */
    .jenis-laporan-option:has(input:checked) {
        border-color: #3b82f6;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    }

    .dark .jenis-laporan-option:has(input:checked) {
        border-color: #60a5fa;
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .max-w-6xl {
            max-width: 100%;
            margin: 1rem;
            padding: 1rem;
        }
    }
</style>
@endsection