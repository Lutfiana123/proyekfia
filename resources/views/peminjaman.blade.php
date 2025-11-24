@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <!-- Header -->
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Peminjaman Perangkat</h1>
        <div class="flex items-center space-x-2">
            <input type="text" placeholder="Search..." class="rounded border px-2 py-1 text-sm" />
            <button class="bg-sky-500 text-white px-3 py-1 text-sm rounded">Search</button>
        </div>
    </div>

    <!-- Tombol Tambah -->
    <div class="flex justify-end mb-2">
        <button onclick="document.getElementById('modalPinjam').classList.remove('hidden')"
                class="bg-sky-500 hover:bg-sky-600 text-white px-3 py-1 rounded text-sm">
            + Tambah Peminjaman
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border border-collapse">
            <thead class="bg-blue-900 text-white">
                <tr>
                    <th class="px-2 py-2 border">No</th>
                    <th class="px-2 py-2 border">NIP</th>
                    <th class="px-2 py-2 border">Nama</th>
                    <th class="px-2 py-2 border">Tanggal Pinjam</th>
                    <th class="px-2 py-2 border">Tanggal Rencana Kembali</th>
                    <th class="px-2 py-2 border">Keperluan</th>
                    <th class="px-2 py-2 border">Status</th>
                    <th class="px-2 py-2 border">Unduh/Cetak</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $index => $item)
                <tr class="border">
                    <td class="px-2 py-1 border">{{ $index + 1 }}</td>
                    <td class="px-2 py-1 border">{{ $item->nip }}</td>
                    <td class="px-2 py-1 border">{{ $item->nama }}</td>
                    <td class="px-2 py-1 border">{{ $item->tgl_pinjam }}</td>
                    <td class="px-2 py-1 border">{{ $item->tgl_rencana_kembali }}</td>
                    <td class="px-2 py-1 border">{{ $item->keperluan }}</td>
                    <td class="px-2 py-1 border">
                        @if($item->status == 'dipinjam')
                            <span class="text-green-600 font-semibold">Dipinjam</span>
                        @else
                            <span class="text-yellow-600 font-semibold">Dalam Antrean</span>
                        @endif
                    </td>
                    <td class="px-2 py-1 border">
                        <a href="{{ route('peminjaman.download', $item->id_pinjam) }}" class="text-blue-600 hover:underline">Unduh</a>
                        |
                        <a href="{{ route('peminjaman.cetak', $item->id_pinjam) }}" class="text-blue-600 hover:underline">Cetak</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4">Belum ada data peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form Tambah -->
<div id="modalPinjam" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg">
        <div class="flex justify-between items-center bg-blue-900 text-white px-4 py-2 rounded-t-lg">
            <h2 class="text-lg font-bold">Form Peminjaman Perangkat</h2>
            <button onclick="document.getElementById('modalPinjam').classList.add('hidden')">✕</button>
        </div>
        <form method="POST" action="{{ route('peminjaman.store') }}" enctype="multipart/form-data" class="p-4 space-y-3">
            @csrf
            <div>
                <label class="block text-sm">Nama</label>
                <input type="text" name="nama" value="{{ auth()->user()->nama }}" readonly class="w-full border px-2 py-1 rounded">
            </div>
            <div>
                <label class="block text-sm">NIP</label>
                <input type="text" name="nip" value="{{ auth()->user()->nip }}" readonly class="w-full border px-2 py-1 rounded">
            </div>
            <div>
                <label class="block text-sm">Bidang</label>
                <input type="text" name="unit_kerja" value="{{ auth()->user()->bidang }}" readonly class="w-full border px-2 py-1 rounded">
            </div>
            <div>
                <label class="block text-sm">Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" class="w-full border px-2 py-1 rounded" required>
            </div>
            <div>
                <label class="block text-sm">Tanggal Rencana Kembali</label>
                <input type="date" name="tgl_rencana_kembali" class="w-full border px-2 py-1 rounded" required>
            </div>
            <div>
                <label class="block text-sm">Keperluan</label>
                <textarea name="keperluan" rows="2" class="w-full border px-2 py-1 rounded" required></textarea>
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('modalPinjam').classList.add('hidden')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Batal</button>
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">Submit</button>
            </div>
        </form>
    </div>
</div>
@endsection
