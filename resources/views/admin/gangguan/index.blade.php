@extends('layouts.admin')

@section('title', 'Admin - Kelola Gangguan')

@section('content')
{{-- Header Section --}}
<div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 rounded-2xl shadow-2xl p-8 mb-8 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0"
            style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2px, rgba(255,255,255,.1) 2px, rgba(255,255,255,.1) 4px);">
        </div>
    </div>

    <div class="relative z-10">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center space-y-4 lg:space-y-0">
            <div class="flex items-center space-x-4">
                <div class="bg-white bg-opacity-20 p-4 rounded-2xl backdrop-blur-sm">
                    <i class="fas fa-network-wired text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold mb-2">Kelola Laporan Gangguan</h1>
                    <p class="text-blue-100 text-lg">Verifikasi dan tindak lanjut laporan gangguan jaringan/perangkat</p>
                    <div class="flex items-center mt-2 text-sm text-blue-200">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        {{ now()->format('d F Y, H:i') }} WIB
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                {{-- Stats --}}
                <div class="flex space-x-3">
                    <div class="bg-white bg-opacity-15 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-blue-200">Total</div>
                        <div class="text-xl font-bold">{{ $stats['total'] }}</div>
                    </div>
                    <div class="bg-yellow-500 bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-yellow-200">Diajukan</div>
                        <div class="text-xl font-bold">{{ $stats['diajukan'] }}</div>
                    </div>
                    <div class="bg-blue-500 bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-blue-200">Proses</div>
                        <div class="text-xl font-bold">{{ $stats['proses_perbaikan'] }}</div>
                    </div>
                    <div class="bg-green-500 bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-xl">
                        <div class="text-xs text-green-200">Selesai</div>
                        <div class="text-xl font-bold">{{ $stats['selesai'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="bg-green-500 text-white px-6 py-4 rounded-xl mb-6 shadow-lg">
    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
</div>
@endif

{{-- MAIN TABLE --}}
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
    <div class="bg-gray-100 dark:bg-gray-700 px-6 py-4 border-b">
        <h3 class="text-lg font-semibold">Daftar Gangguan</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[1200px]">
            <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
                <tr>
                    <th class="px-4 py-4 text-left text-xs font-bold uppercase">No</th>
                    <th class="px-4 py-4 text-left text-xs font-bold uppercase">ID Gangguan</th>
                    <th class="px-4 py-4 text-left text-xs font-bold uppercase">Nama</th>
                    <th class="px-4 py-4 text-left text-xs font-bold uppercase">NIP</th>
                    <th class="px-4 py-4 text-left text-xs font-bold uppercase">Unit Kerja</th>
                    <th class="px-4 py-4 text-left text-xs font-bold uppercase">Jenis Barang</th>
                    <th class="px-4 py-4 text-left text-xs font-bold uppercase">Lokasi</th>
                    <th class="px-4 py-4 text-left text-xs font-bold uppercase">Tgl Lapor</th>
                    <th class="px-4 py-4 text-left text-xs font-bold uppercase">Status</th>
                    <th class="px-4 py-4 text-center text-xs font-bold uppercase">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($gangguanList as $item)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-4">{{ ($gangguanList->currentPage()-1)*$gangguanList->perPage() + $loop->iteration }}</td>

                    <td class="px-4 py-4 font-semibold text-blue-600">{{ $item->id_gangguan }}</td>

                    <td class="px-4 py-4">{{ $item->nama ?? '-' }}</td>

                    <td class="px-4 py-4">{{ $item->nip }}</td>

                    <td class="px-4 py-4">{{ $item->unit_kerja ?? '-' }}</td>

                    <td class="px-4 py-4">{{ $item->jenis_barang ?? '-' }}</td>

                    <td class="px-4 py-4">{{ $item->lokasi_perangkat ?? '-' }}</td>

                    <td class="px-4 py-4">
                        @if($item->tanggal_lapor)
                            {{ \Carbon\Carbon::parse($item->tanggal_lapor)->format('d/m/Y H:i') }}
                        @else - @endif
                    </td>

                    <td class="px-4 py-4">
                        @php
                        $statusStyle = [
                            'Diajukan' => 'bg-yellow-100 text-yellow-800',
                            'Proses Perbaikan' => 'bg-blue-100 text-blue-800',
                            'Selesai' => 'bg-green-100 text-green-800',
                        ];
                        @endphp
                        <span class="px-3 py-1 text-xs rounded-full {{ $statusStyle[$item->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ $item->status }}
                        </span>
                    </td>

                    <td class="px-4 py-4 text-center">
                        <a href="{{ route('admin.gangguan.edit', $item->id_gangguan) }}" class="text-blue-500 p-2">
                            <i class="fas fa-edit"></i>
                        </a>

                        <a href="{{ route('admin.gangguan.show', $item->id_gangguan) }}" class="text-green-500 p-2">
                            <i class="fas fa-eye"></i>
                        </a>

                        <button onclick="confirmDelete('{{ $item->id_gangguan }}')" class="text-red-500 p-2">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-10 text-gray-500">Tidak ada data gangguan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($gangguanList->hasPages())
    <div class="px-6 py-4">
        {{ $gangguanList->links() }}
    </div>
    @endif
</div>

<script>
function confirmDelete(id) {
    if (confirm("Apakah Anda yakin ingin menghapus laporan ini?")) {
        window.location.href = `/admin/gangguan/${id}/delete`;
    }
}
</script>

@endsection
