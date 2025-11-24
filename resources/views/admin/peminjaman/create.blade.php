@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-700 border-b pb-2">
            📦 Form Peminjaman Barang (Admin)
        </h2>
        <a href="{{ route('admin.peminjaman.index') }}" 
           class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
            ← Kembali
        </a>
    </div>

    {{-- Error Validation --}}
    @if ($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-700">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success --}}
    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.peminjaman.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        {{-- Data Peminjam --}}
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="font-medium text-gray-700 mb-3">Informasi Peminjam</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label class="block text-gray-600 font-medium">Nama Peminjam</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" class="w-full p-2 border rounded-lg bg-white" required>
                </div>

                <div>
                    <label class="block text-gray-600 font-medium">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip') }}" class="w-full p-2 border rounded-lg bg-white">
                </div>

                <div>
                    <label class="block text-gray-600 font-medium">Unit Kerja</label>
                    <input type="text" name="bidang" value="{{ old('bidang') }}" class="w-full p-2 border rounded-lg bg-white">
                </div>

            </div>
        </div>

        {{-- Pilih Barang --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-600 font-medium">Jenis Barang</label>
                <select name="id_jenis" id="id_jenis" class="w-full p-2 border rounded-lg" required>
                    <option value="">-- Pilih Jenis Barang --</option>
                    @foreach ($jenisBarangList as $jenis)
                        <option value="{{ $jenis->id_jenis }}" {{ old('id_jenis') == $jenis->id_jenis ? 'selected' : '' }}>
                            {{ $jenis->nm_jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-600 font-medium">Barang</label>
                <select name="id_barang" id="id_barang" class="w-full p-2 border rounded-lg">
                    <option value="">-- Pilih Barang --</option>
                </select>
            </div>
        </div>

        {{-- Tanggal & Durasi Peminjaman --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-600 font-medium">Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" value="{{ old('tgl_pinjam', now()->format('Y-m-d')) }}" class="w-full p-2 border rounded-lg" required>
            </div>

            <div>
                <label class="block text-gray-600 font-medium">Tanggal Kembali</label>
                <input type="date" name="tgl_kembali" value="{{ old('tgl_kembali') }}" class="w-full p-2 border rounded-lg" required>
            </div>
        </div>

        {{-- Catatan --}}
        <div>
            <label class="block text-gray-600 font-medium">Catatan Peminjaman (Opsional)</label>
            <textarea name="catatan" rows="3" class="w-full p-2 border rounded-lg">{{ old('catatan') }}</textarea>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end space-x-3 pt-4 border-t">
            <a href="{{ route('admin.peminjaman.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                💾 Simpan Peminjaman
            </button>
        </div>
    </form>
</div>

{{-- JavaScript: Load barang by jenis --}}
<script>
document.getElementById('id_jenis').addEventListener('change', function () {
    let jenisId = this.value;
    let barangSelect = document.getElementById('id_barang');
    barangSelect.innerHTML = '<option>Loading...</option>';

    if (jenisId) {
        fetch("{{ route('admin.getBarangByJenis') }}?jenis_id=" + jenisId)
            .then(res => res.json())
            .then(data => {
                barangSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
                data.forEach(barang => {
                    barangSelect.innerHTML += `
                        <option value="${barang.id_barang}">
                            ${barang.merk} - ${barang.kode_barang ?? ''}
                        </option>`;
                });
            });
    }
});
</script>

@endsection
