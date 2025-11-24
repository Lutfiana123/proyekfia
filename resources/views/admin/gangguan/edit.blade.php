@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-8 mt-8">
    <h2 class="text-3xl font-bold mb-8 text-gray-700 dark:text-gray-100">
        <i class="fas fa-network-wired text-blue-600 mr-3"></i>
        Verifikasi & Tindak Lanjut Laporan Gangguan
    </h2>

    {{-- Error Validation --}}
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

    <form action="{{ route('admin.gangguan.update', $gangguan->id_gangguan) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- =========================
             Hidden/inputs untuk validasi (pastikan selalu terkirim)
             ========================= --}}
        {{-- Nama pelapor (dari relasi pegawai atau fallback ke kolom gangguan) --}}
        <input type="hidden" name="nama" value="{{ old('nama', $gangguan->pegawai->nama ?? $gangguan->nama ?? '') }}">
        {{-- NIP pelapor --}}
        <input type="hidden" name="nip" value="{{ old('nip', $gangguan->pegawai->nip ?? $gangguan->nip ?? '') }}">
        {{-- Unit kerja --}}
        <input type="hidden" name="unit_kerja" value="{{ old('unit_kerja', $gangguan->pegawai->unit_kerja ?? $gangguan->unit_kerja ?? '') }}">
        {{-- jenis_laporan --}}
        <input type="hidden" name="jenis_laporan" value="{{ old('jenis_laporan', $gangguan->jenis_laporan ?? '') }}">
        {{-- deskripsi_gangguan (also present as textarea with name below) --}}
        {{-- we still include hidden fallback in case JS or browser strips readonly textarea in some edge cases --}}
        <input type="hidden" name="deskripsi_gangguan" id="hidden_deskripsi_gangguan" value="{{ old('deskripsi_gangguan', $gangguan->deskripsi_gangguan ?? '') }}">
        {{-- lokasi_perangkat --}}
        <input type="hidden" name="lokasi_perangkat" value="{{ old('lokasi_perangkat', $gangguan->lokasi_perangkat ?? '') }}">
        {{-- barang --}}
        <input type="hidden" name="id_barang" value="{{ old('id_barang', $gangguan->id_barang ?? '') }}">
        <input type="hidden" name="jenis_barang" value="{{ old('jenis_barang', $gangguan->jenis_barang ?? '') }}">

        {{-- =========================
             Data Pelapor (readonly UI)
             ========================= --}}
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                <i class="fas fa-user-circle text-blue-600 mr-2"></i>
                Data Pelapor
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Nama Pelapor</label>
                    <input type="text" value="{{ old('nama', $gangguan->pegawai->nama ?? $gangguan->nama ?? '-') }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" readonly>
                </div>

                {{-- NIP --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">NIP</label>
                    <input type="text" value="{{ old('nip', $gangguan->pegawai->nip ?? $gangguan->nip ?? '-') }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" readonly>
                </div>

                {{-- Unit Kerja --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Unit Kerja</label>
                    <input type="text" value="{{ old('unit_kerja', $gangguan->pegawai->unit_kerja ?? $gangguan->unit_kerja ?? '-') }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" readonly>
                </div>

                {{-- Tanggal Lapor --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal Lapor</label>
                    <input type="text" value="{{ \Carbon\Carbon::parse($gangguan->tanggal_lapor)->format('d/m/Y H:i') }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" readonly>
                </div>
            </div>
        </div>

        {{-- =========================
             Detail Gangguan
             ========================= --}}
        <div class="bg-gradient-to-r from-orange-50 to-red-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                <i class="fas fa-exclamation-circle text-orange-600 mr-2"></i>
                Detail Gangguan
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Jenis Laporan (readonly UI, value already in hidden jenis_laporan) --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Jenis Laporan</label>
                    <input type="text" value="{{ old('jenis_laporan', $gangguan->jenis_laporan ?? '-') }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" readonly>
                </div>

                {{-- Lokasi Perangkat --}}
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Lokasi Perangkat</label>
                    <input type="text" value="{{ old('lokasi_perangkat', $gangguan->lokasi_perangkat ?? '-') }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" readonly>
                </div>

                {{-- Deskripsi Gangguan (name present so it will be submitted) --}}
                <div class="md:col-span-2">
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Deskripsi Gangguan</label>
                    <textarea name="deskripsi_gangguan" id="deskripsi_gangguan" rows="4"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                               bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white"
                        readonly>{{ old('deskripsi_gangguan', $gangguan->deskripsi_gangguan ?? '') }}</textarea>
                </div>

            </div>
        </div>

        {{-- =========================
             Status & Catatan Admin (editable)
             ========================= --}}
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                <i class="fas fa-tools text-purple-600 mr-2"></i>
                Status & Tindak Lanjut
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Status</label>
                    <select name="status"
                        class="w-full p-4 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <option value="Diajukan" {{ old('status', $gangguan->status) == 'Diajukan' ? 'selected' : '' }}>Diajukan</option>
                        <option value="Proses Perbaikan" {{ old('status', $gangguan->status) == 'Proses Perbaikan' ? 'selected' : '' }}>Proses Perbaikan</option>
                        <option value="Selesai" {{ old('status', $gangguan->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal Selesai</label>
                    <input type="datetime-local" name="tanggal_selesai"
                        value="{{ old('tanggal_selesai', $gangguan->tanggal_selesai ? \Carbon\Carbon::parse($gangguan->tanggal_selesai)->format('Y-m-d\TH:i') : '') }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Catatan Admin</label>
                    <textarea name="catatan_admin" rows="4"
                        class="w-full p-4 rounded-xl border-2 border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                        placeholder="Tambahkan catatan admin...">{{ old('catatan_admin', $gangguan->catatan_admin ?? '') }}</textarea>
                </div>

            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end space-x-4">
            <a href="{{ route('admin.gangguan.index') }}"
                class="px-6 py-3 rounded-xl bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition-all">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>

            <button type="submit"
                class="px-8 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold shadow-lg hover:from-blue-700 hover:to-blue-800 transition-all">
                <i class="fas fa-save mr-2"></i> Simpan Perubahan
            </button>
        </div>

    </form>
</div>

{{-- Sync hidden deskripsi just in case (keeps hidden & textarea consistent) --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ta = document.getElementById('deskripsi_gangguan') || document.getElementById('deskripsi_gangguan') ;
    const hidden = document.getElementById('hidden_deskripsi_gangguan');
    // keep hidden input value updated from textarea (even though textarea is readonly)
    if (hidden && document.getElementById('deskripsi_gangguan')) {
        hidden.value = document.getElementById('deskripsi_gangguan').value;
    }
});
</script>
@endsection
