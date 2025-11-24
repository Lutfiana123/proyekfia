@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-8 mt-8 transition-colors duration-500">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-gray-700 dark:text-gray-100 flex items-center">
            <i class="fas fa-edit text-red-600 mr-3"></i>
            Edit Laporan Gangguan IT
        </h2>
        <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
            <i class="fas fa-calendar-alt"></i>
            <span>{{ now()->format('d M Y, H:i') }}</span>
        </div>
    </div>

    {{-- Alert untuk status edit --}}
    <div class="mb-6 p-4 bg-orange-50 dark:bg-orange-900 border-l-4 border-orange-400 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-info-circle text-orange-400 mr-3"></i>
            <div>
                <h4 class="font-medium text-orange-800 dark:text-orange-200">Mode Edit</h4>
                <p class="text-sm text-orange-600 dark:text-orange-300">
                    Anda sedang mengedit laporan gangguan ID: <strong>{{ $gangguan->id_gangguan }}</strong>
                    - Jenis: <strong>{{ ucfirst(str_replace('_', ' ', $gangguan->jenis_laporan)) }}</strong>
                </p>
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

    <form action="{{ route('gangguan.update', $gangguan->id_gangguan) }}" method="POST" enctype="multipart/form-data" class="space-y-8" novalidate>
        @csrf
        @method('PUT')

        {{-- Section 1: Data Pelapor --}}
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-gray-500">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-user-circle text-gray-600 mr-2"></i>
                Data Pelapor
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-id-card text-gray-400 mr-2 text-sm"></i>
                        ID Laporan Gangguan
                    </label>
                    <input type="text" value="{{ $gangguan->id_gangguan }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white font-mono"
                        readonly>
                    <input type="hidden" name="id_gangguan" value="{{ $gangguan->id_gangguan }}">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-clipboard-list text-gray-400 mr-2 text-sm"></i>
                        Jenis Laporan
                    </label>
                    <input type="text" value="{{ ucfirst(str_replace('_', ' ', $gangguan->jenis_laporan)) }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white"
                        readonly>
                    <input type="hidden" name="jenis_laporan" value="{{ $gangguan->jenis_laporan }}">
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-id-badge text-gray-400 mr-2 text-sm"></i>
                        NIP
                    </label>
                    <input type="text" value="{{ $gangguan->nip }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white"
                        readonly>
                    <input type="hidden" name="nip" value="{{ $gangguan->nip }}">
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-user text-gray-400 mr-2 text-sm"></i>
                        Nama Pelapor
                    </label>
                    <input type="text" value="{{ $gangguan->nama }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white"
                        readonly>
                    <input type="hidden" name="nama" value="{{ $gangguan->nama }}">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-building text-gray-400 mr-2 text-sm"></i>
                        Unit Kerja
                    </label>
                    <input type="text" value="{{ $gangguan->unit_kerja }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white"
                        readonly>
                    <input type="hidden" name="unit_kerja" value="{{ $gangguan->unit_kerja }}">
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2 flex items-center">
                        <i class="fas fa-calendar text-gray-400 mr-2 text-sm"></i>
                        Tanggal Lapor
                    </label>
                    <input type="date" value="{{ \Carbon\Carbon::parse($gangguan->tanggal_lapor)->format('Y-m-d') }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white
                               dark:[color-scheme:dark]"
                        readonly>
                    <input type="hidden" name="tanggal_lapor" value="{{ $gangguan->tanggal_lapor }}">
                </div>
            </div>
        </div>

        {{-- Section 2: Detail Gangguan berdasarkan Jenis --}}
        @if($gangguan->jenis_laporan == 'gangguan_jaringan')
        <div class="bg-gradient-to-r from-red-50 to-pink-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-red-500">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-wifi text-red-600 mr-2"></i>
                Detail Gangguan Jaringan/Internet
            </h3>

            <div class="space-y-6">
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-door-open mr-2 text-red-500"></i>Lokasi Ruangan <span class="text-red-500">*</span>
                    </label>
                    <select name="lokasi_ruangan_jaringan" id="lokasi_ruangan_jaringan"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach ($daftarRuangan as $ruangan)
                        @php
                            $currentLokasi = '';
                            if ($gangguan->data_tambahan) {
                                $dataTambahan = json_decode($gangguan->data_tambahan, true);
                                $currentLokasi = $dataTambahan['lokasi_ruangan'] ?? '';
                            }
                        @endphp
                        <option value="{{ $ruangan }}" {{ old('lokasi_ruangan_jaringan', $currentLokasi) == $ruangan ? 'selected' : '' }}>
                            {{ $ruangan }}
                        </option>
                        @endforeach
                    </select>
                    @error('lokasi_ruangan_jaringan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-laptop mr-2 text-red-500"></i>Pilih Perangkat yang Mengalami Gangguan
                    </label>
                    <select name="pilih_perangkat" class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <option value="">--Pilih--</option>
                        <option value="laptop" {{ old('pilih_perangkat', $gangguan->pilih_perangkat) == 'laptop' ? 'selected' : '' }}>Laptop</option>
                        <option value="pc" {{ old('pilih_perangkat', $gangguan->pilih_perangkat) == 'pc' ? 'selected' : '' }}>PC/Komputer</option>
                        <option value="smartphone" {{ old('pilih_perangkat', $gangguan->pilih_perangkat) == 'smartphone' ? 'selected' : '' }}>Smartphone</option>
                        <option value="tablet" {{ old('pilih_perangkat', $gangguan->pilih_perangkat) == 'tablet' ? 'selected' : '' }}>Tablet</option>
                        <option value="semua" {{ old('pilih_perangkat', $gangguan->pilih_perangkat) == 'semua' ? 'selected' : '' }}>Semua Perangkat</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-tags mr-2 text-gray-500"></i>Jenis Perangkat
                    </label>
                    <select name="id_jenis_barang_jaringan" id="id_jenis_barang_jaringan"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <option value="">-- Loading... --</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-cube mr-2 text-red-500"></i>Perangkat yang Bermasalah
                    </label>
                    <select name="id_barang_jaringan" id="id_barang_jaringan"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white" disabled>
                        <option value="">-- Loading... --</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-edit mr-2 text-red-500"></i>Deskripsi Gangguan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="deskripsi_gangguan" rows="4"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                        placeholder="Jelaskan detail gangguan yang dialami..." required>{{ old('deskripsi_gangguan', $gangguan->deskripsi_gangguan) }}</textarea>
                    @error('deskripsi_gangguan')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        @elseif($gangguan->jenis_laporan == 'setting_jaringan')
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-green-500">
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
                        value="{{ old('tanggal_permintaan', $gangguan->tanggal_permintaan ? \Carbon\Carbon::parse($gangguan->tanggal_permintaan)->format('Y-m-d') : '') }}"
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
                                <option value="{{ strtolower(str_replace(' ', '_', $ruangan)) }}" {{ old('lokasi_setting', $gangguan->lokasi_setting) == strtolower(str_replace(' ', '_', $ruangan)) ? 'selected' : '' }}>
                                    {{ $ruangan }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Jumlah PC/Printer yang akan terhubung ke jaringan</label>
                            <input type="number" name="jumlah_perangkat" value="{{ old('jumlah_perangkat', $gangguan->jumlah_perangkat) }}"
                                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                       bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                min="1" placeholder="Contoh: 5">
                        </div>

                        <div>
                            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal akan digunakan/dimanfaatkan</label>
                            <input type="date" name="tanggal_penggunaan"
                                value="{{ old('tanggal_penggunaan', $gangguan->tanggal_penggunaan ? \Carbon\Carbon::parse($gangguan->tanggal_penggunaan)->format('Y-m-d') : '') }}"
                                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                       bg-white dark:bg-gray-800 text-gray-900 dark:text-white
                                       dark:[color-scheme:dark]">
                        </div>

                        <div>
                            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                                <i class="fas fa-edit mr-2 text-green-500"></i>Deskripsi/Informasi tambahan <span class="text-red-500">*</span>
                            </label>
                            <textarea name="deskripsi_setting" rows="4"
                                class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                                       bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                                placeholder="Jelaskan kebutuhan setting jaringan secara detail..." required>{{ old('deskripsi_setting', $gangguan->deskripsi_setting) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @elseif($gangguan->jenis_laporan == 'gangguan_perangkat')
        <div class="bg-gradient-to-r from-purple-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-purple-500">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-desktop text-purple-600 mr-2"></i>
                Detail Gangguan Perangkat TI
            </h3>

            <div class="space-y-6">
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-door-open mr-2 text-purple-500"></i>Lokasi Ruangan <span class="text-red-500">*</span>
                    </label>
                    <select name="lokasi_ruangan_perangkat" id="lokasi_ruangan_perangkat"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach ($daftarRuangan as $ruangan)
                        @php
                            $currentLokasi = '';
                            if ($gangguan->data_tambahan) {
                                $dataTambahan = json_decode($gangguan->data_tambahan, true);
                                $currentLokasi = $dataTambahan['lokasi_ruangan'] ?? '';
                            }
                        @endphp
                        <option value="{{ $ruangan }}" {{ old('lokasi_ruangan_perangkat', $currentLokasi) == $ruangan ? 'selected' : '' }}>
                            {{ $ruangan }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-tags mr-2 text-purple-500"></i>Jenis Perangkat TI
                    </label>
                    <select name="id_jenis_barang_perangkat" id="id_jenis_barang_perangkat"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <option value="">-- Loading... --</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        <i class="fas fa-cube mr-2 text-purple-500"></i>Perangkat TI yang Bermasalah
                    </label>
                    <select name="id_barang_perangkat" id="id_barang_perangkat"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white" disabled>
                        <option value="">-- Loading... --</option>
                    </select>
                </div>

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
                            placeholder="Contoh: Printer Canon tidak bisa print, muncul error code E03..." required>{{ old('deskripsi_perangkat', $gangguan->deskripsi_perangkat) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Section 3: Upload File --}}
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 border-l-4 border-indigo-500">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-paperclip text-indigo-600 mr-2"></i>
                Lampiran File
            </h3>

            <div class="space-y-4">
                @if($gangguan->file_lampiran)
                <div class="bg-blue-50 dark:bg-blue-900 p-3 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-file text-blue-600 mr-2"></i>
                            <span class="text-sm text-blue-800 dark:text-blue-200">File saat ini: {{ basename($gangguan->file_lampiran) }}</span>
                        </div>
                        <a href="{{ asset('storage/'.$gangguan->file_lampiran) }}" target="_blank"
                            class="text-blue-600 hover:text-blue-800 text-sm underline">
                            Lihat File
                        </a>
                    </div>
                </div>
                @endif

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Upload File Baru (Opsional)</label>
                    <input type="file" name="file_lampiran" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                        class="w-full p-3 rounded-xl border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white file:mr-4 file:py-2 file:px-4
                               file:rounded-full file:border-0 file:text-sm file:font-semibold
                               file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        <i class="fas fa-info-circle mr-1"></i>
                        Format: JPG, PNG, PDF, DOC, DOCX (Max: 5MB). File lama akan diganti jika upload file baru.
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-clock mr-2"></i>
                Terakhir diubah: {{ $gangguan->updated_at ? $gangguan->updated_at->format('d M Y, H:i') : 'Belum pernah' }}
            </div>

            <div class="flex space-x-4">
                <a href="{{ route('gangguan.index') }}"
                    class="group px-6 py-3 rounded-xl bg-gray-200 dark:bg-gray-700
                          text-gray-800 dark:text-gray-200 font-semibold
                          hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-200
                          flex items-center space-x-2 transform hover:scale-105">
                    <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform duration-200"></i>
                    <span>Kembali</span>
                </a>

                <button type="submit" id="updateBtn"
                    class="group px-8 py-3 rounded-xl bg-gradient-to-r from-red-600 to-red-700
                           text-white font-semibold shadow-lg hover:shadow-xl
                           hover:from-red-700 hover:to-red-800 transition-all duration-200
                           flex items-center space-x-2 transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-save group-hover:rotate-12 transition-transform duration-200"></i>
                    <span>Update Laporan</span>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('✅ Gangguan EDIT mode - Jenis dari id_jenis tabel barang');

        const form = document.querySelector('form');
        const jenisLaporan = '{{ $gangguan->jenis_laporan }}';
        
        // Setup cascading selects untuk edit mode
        if (jenisLaporan === 'gangguan_jaringan') {
            setupEditMode(
                'lokasi_ruangan_jaringan',
                'id_jenis_barang_jaringan', 
                'id_barang_jaringan',
                '{{ $gangguan->id_jenis_barang }}',
                '{{ $gangguan->id_barang }}'
            );
        } else if (jenisLaporan === 'gangguan_perangkat') {
            setupEditMode(
                'lokasi_ruangan_perangkat',
                'id_jenis_barang_perangkat',
                'id_barang_perangkat',
                '{{ $gangguan->id_jenis_barang }}',
                '{{ $gangguan->id_barang }}'
            );
        }

        function setupEditMode(ruanganId, jenisId, barangId, selectedJenis, selectedBarang) {
            const ruanganSelect = document.getElementById(ruanganId);
            const jenisSelect = document.getElementById(jenisId);
            const barangSelect = document.getElementById(barangId);

            if (!ruanganSelect || !jenisSelect || !barangSelect) {
                console.error('❌ Elements not found for edit mode');
                return;
            }

            console.log('🔧 Setting up edit mode for:', ruanganId, jenisId, barangId);

            // Event: Pilih Ruangan -> Load Jenis Barang
            ruanganSelect.addEventListener('change', function() {
                const ruangan = this.value;
                console.log('🏢 Ruangan changed:', ruangan);
                
                if (!ruangan) {
                    jenisSelect.innerHTML = '<option value="">-- Pilih Ruangan Dulu --</option>';
                    jenisSelect.disabled = true;
                    barangSelect.innerHTML = '<option value="">-- Pilih Jenis Barang Dulu --</option>';
                    barangSelect.disabled = true;
                    return;
                }

                loadJenisByRuangan(ruangan, jenisSelect, barangSelect, selectedJenis, selectedBarang);
            });

            // Event: Pilih Jenis -> Load Barang
            jenisSelect.addEventListener('change', function() {
                const jenisIdVal = this.value;
                const ruangan = ruanganSelect.value;
                
                console.log('🔍 Jenis changed:', jenisIdVal);

                if (!jenisIdVal || !ruangan) {
                    barangSelect.innerHTML = '<option value="">-- Pilih Jenis Barang Dulu --</option>';
                    barangSelect.disabled = true;
                    return;
                }

                loadBarangByRuanganJenis(ruangan, jenisIdVal, barangSelect, selectedBarang);
            });

            // Trigger initial load
            if (ruanganSelect.value) {
                console.log('🔄 Triggering initial load for ruangan:', ruanganSelect.value);
                ruanganSelect.dispatchEvent(new Event('change'));
            }
        }

        function loadJenisByRuangan(ruangan, jenisSelect, barangSelect, selectedJenis, selectedBarang) {
            jenisSelect.innerHTML = '<option value="">Loading jenis barang...</option>';
            jenisSelect.disabled = true;
            barangSelect.innerHTML = '<option value="">-- Pilih Jenis Barang Dulu --</option>';
            barangSelect.disabled = true;

            const encodedRuangan = encodeURIComponent(ruangan);
            const url = `/gangguan/jenis-by-ruangan/${encodedRuangan}`;

            console.log('📡 Fetching jenis from:', url);

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error(`HTTP ${response.status}`);
                    return response.json();
                })
                .then(data => {
                    console.log('📦 Jenis data received:', data);
                    
                    jenisSelect.innerHTML = '<option value="">-- Pilih Jenis Barang --</option>';
                    
                    if (data && Array.isArray(data) && data.length > 0) {
                        data.forEach(item => {
                            const opt = document.createElement('option');
                            opt.value = item.id_jenis;
                            opt.textContent = item.nm_jenis;
                            
                            if (selectedJenis && item.id_jenis === selectedJenis) {
                                opt.selected = true;
                                console.log('✅ Pre-selected jenis:', item.id_jenis);
                            }
                            
                            jenisSelect.appendChild(opt);
                        });
                        
                        jenisSelect.disabled = false;
                        
                        // Trigger change event untuk load barang jika ada yang selected
                        if (jenisSelect.value) {
                            setTimeout(() => {
                                jenisSelect.dispatchEvent(new Event('change'));
                            }, 100);
                        }
                    } else {
                        jenisSelect.innerHTML = '<option value="">Tidak ada jenis barang di ruangan ini</option>';
                        jenisSelect.disabled = false;
                    }
                })
                .catch(err => {
                    console.error('❌ Error loading jenis:', err);
                    jenisSelect.innerHTML = '<option value="">Error loading data</option>';
                    jenisSelect.disabled = false;
                });
        }

        function loadBarangByRuanganJenis(ruangan, jenisId, barangSelect, selectedBarang) {
            barangSelect.innerHTML = '<option value="">Loading barang...</option>';
            barangSelect.disabled = true;

            const encodedRuangan = encodeURIComponent(ruangan);
            const encodedJenisId = encodeURIComponent(jenisId);
            const url = `/gangguan/barang-by-ruangan-jenis?ruangan=${encodedRuangan}&jenis_id=${encodedJenisId}`;

            console.log('📡 Fetching barang from:', url);

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error(`HTTP ${response.status}`);
                    return response.json();
                })
                .then(data => {
                    console.log('📦 Barang data received:', data);
                    
                    barangSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
                    
                    if (data && Array.isArray(data) && data.length > 0) {
                        data.forEach(item => {
                            const opt = document.createElement('option');
                            const barangId = item.id_barang || item.id;

                            if (barangId) {
                                opt.value = barangId;
                                opt.textContent = item.display_text || item.merk || item.nama_barang || `Barang ${barangId}`;
                                
                                if (selectedBarang && barangId === selectedBarang) {
                                    opt.selected = true;
                                    console.log('✅ Pre-selected barang:', barangId);
                                }
                                
                                barangSelect.appendChild(opt);
                            }
                        });
                        
                        barangSelect.disabled = false;
                    } else {
                        barangSelect.innerHTML = '<option value="">Tidak ada barang tersedia</option>';
                        barangSelect.disabled = false;
                    }
                })
                .catch(err => {
                    console.error('❌ Error loading barang:', err);
                    barangSelect.innerHTML = '<option value="">Error loading data</option>';
                    barangSelect.disabled = false;
                });
        }

        // Form validation
        if (form) {
            form.addEventListener('submit', function(e) {
                console.log('🔄 Form submitting...');

                let isValid = true;
                let errorMsg = '';
                let errorField = null;

                // Clear previous errors
                document.querySelectorAll('.field-error').forEach(field => {
                    field.classList.remove('field-error');
                });

                if (jenisLaporan === 'gangguan_jaringan') {
                    const desc = document.querySelector('textarea[name="deskripsi_gangguan"]');
                    
                    if (!desc || desc.value.trim().length < 10) {
                        isValid = false;
                        errorMsg = 'Deskripsi gangguan minimal 10 karakter!';
                        errorField = desc;
                    }

                } else if (jenisLaporan === 'setting_jaringan') {
                    const desc = document.querySelector('textarea[name="deskripsi_setting"]');
                    
                    if (!desc || desc.value.trim().length < 10) {
                        isValid = false;
                        errorMsg = 'Deskripsi setting jaringan minimal 10 karakter!';
                        errorField = desc;
                    }

                } else if (jenisLaporan === 'gangguan_perangkat') {
                    const desc = document.querySelector('textarea[name="deskripsi_perangkat"]');
                    
                    if (!desc || desc.value.trim().length < 10) {
                        isValid = false;
                        errorMsg = 'Deskripsi gangguan perangkat minimal 10 karakter!';
                        errorField = desc;
                    }
                }

                if (!isValid) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    if (errorField) {
                        errorField.classList.add('field-error');
                        errorField.scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'center' 
                        });
                        errorField.focus();
                    }
                    
                    showNotification(errorMsg, 'error');
                    return false;
                }

                // Valid! Show loading
                console.log('✅ Valid! Updating...');
                const updateBtn = document.getElementById('updateBtn');
                if (updateBtn) {
                    updateBtn.disabled = true;
                    updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
                }

                return true;
            });
        }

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

        console.log('✅ Edit mode setup complete - Jenis dari id_jenis tabel barang');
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

    @media (max-width: 768px) {
        .max-w-6xl {
            max-width: 100%;
            margin: 1rem;
            padding: 1rem;
        }
    }
</style>
@endsection