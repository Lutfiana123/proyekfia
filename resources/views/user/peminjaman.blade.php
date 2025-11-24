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

    <!-- Tombol Tambah - DIPERBAIKI -->
    <div class="flex justify-end mb-2" style="position: relative; z-index: 10;">
        <!-- Test button untuk debugging -->
        <button onclick="alert('Test button works!')" 
                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm mr-2">
            Test Button
        </button>
        
        <!-- Button modal yang diperbaiki -->
        <button onclick="openPinjamModal()" 
                class="bg-sky-500 hover:bg-sky-600 text-white px-3 py-1 rounded text-sm"
                style="position: relative; z-index: 11;">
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

<!-- Modal Form Tambah - DIPERBAIKI dengan inline style untuk z-index -->
<div id="modalPinjam" 
     class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center"
     style="z-index: 99999 !important; position: fixed !important;">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg mx-4" style="max-height: 90vh; overflow-y: auto;">
        <div class="flex justify-between items-center bg-blue-900 text-white px-4 py-2 rounded-t-lg">
            <h2 class="text-lg font-bold">Form Peminjaman Perangkat</h2>
            <button type="button" onclick="closePinjamModal()" class="text-white hover:text-gray-200 text-xl font-bold">✕</button>
        </div>
        <form method="POST" action="{{ route('peminjaman.store') }}" enctype="multipart/form-data" class="p-4 space-y-3">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Nama</label>
                <input type="text" name="nama" value="{{ auth()->user()->nama }}" readonly 
                       class="w-full border border-gray-300 px-3 py-2 rounded bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">NIP</label>
                <input type="text" name="nip" value="{{ auth()->user()->nip }}" readonly 
                       class="w-full border border-gray-300 px-3 py-2 rounded bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Bidang</label>
                <input type="text" name="unit_kerja" value="{{ auth()->user()->bidang }}" readonly 
                       class="w-full border border-gray-300 px-3 py-2 rounded bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Pinjam <span class="text-red-500">*</span></label>
                <input type="date" name="tgl_pinjam" required 
                       class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                       min="{{ now()->format('Y-m-d') }}">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Rencana Kembali <span class="text-red-500">*</span></label>
                <input type="date" name="tgl_rencana_kembali" required 
                       class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                       min="{{ now()->format('Y-m-d') }}">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Keperluan <span class="text-red-500">*</span></label>
                <textarea name="keperluan" rows="3" required placeholder="Jelaskan keperluan peminjaman..."
                          class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div class="flex justify-end space-x-2 pt-4">
                <button type="button" onclick="closePinjamModal()" 
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded transition-colors">
                    Batal
                </button>
                <button type="submit" 
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded transition-colors">
                    Submit Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openPinjamModal() {
    console.log('Opening peminjaman modal...'); // Debug log
    const modal = document.getElementById('modalPinjam');
    
    if (modal) {
        console.log('Modal found, showing...');
        modal.classList.remove('hidden');
        modal.style.display = 'flex'; // Force display
        document.body.style.overflow = 'hidden'; // Prevent scroll
        
        // Set default dates
        const today = new Date().toISOString().split('T')[0];
        const tglPinjam = modal.querySelector('input[name="tgl_pinjam"]');
        const tglKembali = modal.querySelector('input[name="tgl_rencana_kembali"]');
        
        if (tglPinjam && !tglPinjam.value) {
            tglPinjam.value = today;
        }
        
        console.log('Modal should be visible now');
    } else {
        console.error('Modal not found!');
        alert('Error: Modal tidak ditemukan!');
    }
}

function closePinjamModal() {
    console.log('Closing modal...');
    const modal = document.getElementById('modalPinjam');
    
    if (modal) {
        modal.classList.add('hidden');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Restore scroll
        
        // Reset form
        const form = modal.querySelector('form');
        const inputs = form.querySelectorAll('input:not([readonly]), textarea, select');
        inputs.forEach(input => {
            if (input.type !== 'date') {
                input.value = '';
            }
        });
    }
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, setting up modal...');
    
    // Close modal when clicking outside
    const modal = document.getElementById('modalPinjam');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closePinjamModal();
            }
        });
    }
    
    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('modalPinjam');
            if (modal && !modal.classList.contains('hidden')) {
                closePinjamModal();
            }
        }
    });
    
    // Date validation
    const tglPinjam = document.querySelector('input[name="tgl_pinjam"]');
    const tglKembali = document.querySelector('input[name="tgl_rencana_kembali"]');
    
    if (tglPinjam && tglKembali) {
        tglPinjam.addEventListener('change', function() {
            tglKembali.min = this.value;
            if (tglKembali.value && tglKembali.value < this.value) {
                tglKembali.value = this.value;
            }
        });
    }
});

// Auto-show modal for testing (hapus setelah testing)
// setTimeout(() => {
//     openPinjamModal();
// }, 2000);
</script>
@endsection