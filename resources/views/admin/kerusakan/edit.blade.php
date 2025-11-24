@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-8 mt-8">
    <h2 class="text-3xl font-bold mb-8 text-gray-700 dark:text-gray-100">
        <i class="fas fa-user-shield text-blue-600 mr-3"></i>
        Verifikasi & Tindak Lanjut Laporan Kerusakan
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

    <form action="{{ route('admin.kerusakan.update', $kerusakan->id_rusak) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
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
                    <input type="text" value="{{ $kerusakan->nama ?? '-' }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" 
                        readonly>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">NIP Pelapor</label>
                    <input type="text" value="{{ $kerusakan->nip ?? '-' }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" 
                        readonly>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Bidang</label>
                    <input type="text" value="{{ $kerusakan->bidang ?? '-' }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" 
                        readonly>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal Lapor</label>
                    <input type="date" value="{{ $kerusakan->tgl_lapor ? \Carbon\Carbon::parse($kerusakan->tgl_lapor)->format('Y-m-d') : '' }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" 
                        readonly>
                </div>
            </div>
        </div>

        {{-- Data Petugas --}}
       <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Nama Petugas</label>
        <input type="text" value="{{ $petugas->nama ?? '-' }}"
            class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                   bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" 
            readonly>
        <input type="hidden" name="petugas_perbaikan" value="{{ $petugas->nip ?? '-' }}">
    </div>

    <div>
        <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">NIP Petugas</label>
        <input type="text" value="{{ $petugas->nipbaru ?? '-' }}"
            class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600
                   bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" 
            readonly>
    </div>
</div>


        {{-- Detail Kerusakan --}}
<div class="bg-gradient-to-r from-orange-50 to-red-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6">
    <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
        <i class="fas fa-tools text-orange-600 mr-2"></i>
        Detail Kerusakan
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Ruangan/Lokasi</label>
            <input type="text" value="{{ $kerusakan->barang->lokasi ?? '-' }}"
                class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" 
                readonly>
        </div>

        <div>
            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Jenis Barang</label>
            <input type="text" value="{{ $kerusakan->barang->id_jenis ?? '-' }}"
                class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" 
                readonly>
        </div>

        <div class="md:col-span-2">
            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Barang</label>
            <input type="text" value="{{ $kerusakan->barang->merk ?? '-' }}"
                class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed" 
                readonly>
            <!-- hidden input supaya dikirim -->
            <input type="hidden" name="id_barang" value="{{ $kerusakan->id_barang }}">
        </div>

        <div class="md:col-span-2">
            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Deskripsi Kerusakan</label>
            <textarea rows="4" readonly
                class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">{{ $kerusakan->deskripsi_rusak ?? '-' }}</textarea>
            <!-- hidden input supaya dikirim -->
            <input type="hidden" name="deskripsi_rusak" value="{{ $kerusakan->deskripsi_rusak }}">
        </div>

        @if($kerusakan->gambar)
        <div class="md:col-span-2">
            <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Foto Kerusakan</label>
            <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <img src="{{ asset('storage/' . $kerusakan->gambar) }}" 
                     alt="Foto Kerusakan" 
                     class="max-w-md rounded-lg shadow-md">
            </div>
        </div>
        @endif
    </div>
</div>

        {{-- Status & Tindak Lanjut --}}
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                <i class="fas fa-clipboard-check text-purple-600 mr-2"></i>
                Status & Tindak Lanjut
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        Status Perbaikan <span class="text-red-500">*</span>
                    </label>
                    <select name="status" required
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <option value="">-- Pilih Status --</option>
                        <option value="diajukan" {{ old('status', $kerusakan->status) == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                        <option value="proses_perbaikan" {{ old('status', $kerusakan->status) == 'proses_perbaikan' ? 'selected' : '' }}>Proses Perbaikan</option>
                        <option value="selesai" {{ old('status', $kerusakan->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal Selesai</label>
                    <input type="datetime-local" name="tgl_kembali" 
                        value="{{ old('tgl_kembali', $kerusakan->tgl_kembali ? \Carbon\Carbon::parse($kerusakan->tgl_kembali)->format('Y-m-d\TH:i') : '') }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Isi jika status sudah "Selesai"
                    </p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Catatan Perbaikan</label>
                    <textarea name="catatan_perbaikan" rows="4"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                        placeholder="Tambahkan catatan perbaikan atau solusi yang dilakukan...">{{ old('catatan_perbaikan', $kerusakan->catatan_perbaikan ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end space-x-4">
            <a href="{{ route('admin.kerusakan.index') }}"
                class="px-6 py-3 rounded-xl bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition-all">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>

            <button type="submit"
                class="px-8 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold shadow-lg hover:from-blue-700 hover:to-blue-800 transition-all">
                <i class="fas fa-save mr-2"></i> Simpan Verifikasi
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.querySelector('select[name="status"]');
    const tglKembaliInput = document.querySelector('input[name="tgl_kembali"]');
    
    // Auto-fill tanggal selesai jika status diubah ke "selesai"
    statusSelect.addEventListener('change', function() {
        if (this.value === 'selesai' && !tglKembaliInput.value) {
            const now = new Date();
            const formatted = now.toISOString().slice(0, 16);
            tglKembaliInput.value = formatted;
        }
    });
});
</script>
@endsection
