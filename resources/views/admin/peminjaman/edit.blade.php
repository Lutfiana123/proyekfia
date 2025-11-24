@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-900 shadow-xl rounded-2xl p-8 mt-8">
    <h2 class="text-3xl font-bold mb-8 text-gray-700 dark:text-gray-100">
        <i class="fas fa-clipboard-check text-blue-600 mr-3"></i>
        Verifikasi & Tindak Lanjut Peminjaman Barang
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

    <form action="{{ route('admin.peminjaman.update', $peminjaman->id_pinjam) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- Data Peminjam --}}
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                <i class="fas fa-user-circle text-blue-600 mr-2"></i>
                Data Peminjam
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Nama</label>
                    <input type="text" value="{{ $peminjaman->nama }}" readonly
                           class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">NIP</label>
                    <input type="text" value="{{ $peminjaman->nip }}" readonly
                           class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Unit Kerja</label>
                    <input type="text" value="{{ $peminjaman->unit_kerja }}" readonly
                           class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal Pinjam</label>
                    <input type="date" value="{{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('Y-m-d') }}" readonly
                           class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">
                    <input type="hidden" name="tgl_pinjam" value="{{ $peminjaman->tgl_pinjam }}">
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal Rencana Kembali</label>
                    <input type="date" value="{{ \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->format('Y-m-d') }}" readonly
                           class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">
                    <input type="hidden" name="tgl_rencana_kembali" value="{{ $peminjaman->tgl_rencana_kembali }}">
                </div>
            </div>
        </div>

        {{-- Data Petugas --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Petugas Pemberi</label>
                <input type="text" value="{{ $peminjaman->petugas_pemberi ?? $petugas->nama }}" readonly
                       class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">
            </div>

            <div>
                <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">NIP Petugas</label>
                <input type="text" value="{{ $peminjaman->nip_petugas ?? $petugas->nip }}" readonly
                       class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">
            </div>
        </div>

        {{-- Detail Barang --}}
        <div class="bg-gradient-to-r from-orange-50 to-red-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 mt-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                <i class="fas fa-box text-orange-600 mr-2"></i>
                Detail Barang Dipinjam
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">ID Barang</label>
                    <input type="text" value="{{ $peminjaman->barang->id_barang ?? '-' }}" readonly
                           class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Nama Barang</label>
                    <input type="text" value="{{ $peminjaman->barang->nama_barang ?? '-' }}" readonly
                           class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Keperluan</label>
                    <textarea readonly
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white cursor-not-allowed">{{ $peminjaman->keperluan }}</textarea>
                </div>
            </div>
        </div>

        {{-- Status & Tindak Lanjut --}}
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 dark:from-gray-800 dark:to-gray-700 rounded-xl p-6 mt-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                <i class="fas fa-clipboard-check text-purple-600 mr-2"></i>
                Status Peminjaman & Tindak Lanjut
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" required
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <option value="">-- Pilih Status --</option>
                        <option value="Diajukan" {{ $peminjaman->status == 'Diajukan' ? 'selected' : '' }}>Diajukan</option>
                        <option value="Dipinjam" {{ $peminjaman->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="Dikembalikan" {{ $peminjaman->status == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-600 dark:text-gray-300 font-semibold mb-2">Tanggal Pengembalian Aktual</label>
                    <input type="datetime-local" name="tgl_kembali_aktual"
                        value="{{ $peminjaman->tgl_kembali_aktual ? \Carbon\Carbon::parse($peminjaman->tgl_kembali_aktual)->format('Y-m-d\TH:i') : '' }}"
                        class="w-full p-4 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                </div>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end space-x-4 mt-6">
            <a href="{{ route('admin.peminjaman.index') }}"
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
    const tglKembaliInput = document.querySelector('input[name="tgl_kembali_aktual"]');

    statusSelect.addEventListener('change', function() {
        if (this.value === 'Dikembalikan' && !tglKembaliInput.value) {
            const now = new Date();
            tglKembaliInput.value = now.toISOString().slice(0, 16);
        }
    });
});
</script>
@endsection
