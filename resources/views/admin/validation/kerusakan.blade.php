@extends('layouts.admin')

@section('title', 'Validasi Kerusakan - Admin Panel')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-red-600 via-rose-600 to-pink-600 rounded-2xl shadow-2xl p-6 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 2px, rgba(255,255,255,.1) 2px, rgba(255,255,255,.1) 4px);"></div>
        </div>
        
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2 flex items-center">
                    <i class="fas fa-clipboard-check mr-3"></i>
                    Panel Validasi Kerusakan
                </h1>
                <p class="text-red-100 text-lg">Kelola dan validasi laporan kerusakan perangkat IT</p>
                <div class="flex items-center space-x-4 mt-3 text-sm">
                    <span class="flex items-center">
                        <i class="fas fa-user-shield mr-2"></i>
                        Admin: {{ session('nama') }}
                    </span>
                    <span class="flex items-center">
                        <i class="fas fa-calendar mr-2"></i>
                        {{ now()->isoFormat('dddd, D MMMM Y') }}
                    </span>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="w-24 h-24 bg-white bg-opacity-20 rounded-full flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-tasks text-4xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-semibold uppercase">Total Laporan</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['total'] }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                    <i class="fas fa-file-alt text-blue-600 dark:text-blue-400 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-semibold uppercase">Diajukan</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['diajukan'] }}</p>
                    @if($stats['diajukan'] > 0)
                    <span class="text-xs text-yellow-600 dark:text-yellow-400 font-semibold mt-1 inline-block">
                        <i class="fas fa-exclamation-circle mr-1"></i>Perlu Validasi
                    </span>
                    @endif
                </div>
                <div class="w-14 h-14 bg-yellow-100 dark:bg-yellow-900 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 dark:text-yellow-400 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-semibold uppercase">Diproses</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['proses'] }}</p>
                </div>
                <div class="w-14 h-14 bg-purple-100 dark:bg-purple-900 rounded-full flex items-center justify-center">
                    <i class="fas fa-cog fa-spin text-purple-600 dark:text-purple-400 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 font-semibold uppercase">Selesai</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['selesai'] }}</p>
                </div>
                <div class="w-14 h-14 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 dark:text-green-400 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Search --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4">
        <div class="flex flex-col md:flex-row gap-4 items-center">
            <div class="flex-1">
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Cari berdasarkan ID, Barang, Pelapor..."
                        class="w-full pl-10 pr-4 py-2 border-2 border-gray-200 dark:border-gray-600 rounded-lg focus:outline-none focus:border-red-500 dark:bg-gray-700 dark:text-white">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            <div class="flex gap-2">
                <select id="statusFilter" class="border-2 border-gray-200 dark:border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 dark:bg-gray-700 dark:text-white">
                    <option value="">Semua Status</option>
                    <option value="diajukan">Diajukan</option>
                    <option value="proses_perbaikan">Proses Perbaikan</option>
                    <option value="selesai">Selesai</option>
                </select>
                <button onclick="refreshData()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Main Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">ID Rusak</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Barang</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Pelapor</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Deskripsi</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($kerusakan as $index => $item)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ ($kerusakan->currentPage() - 1) * $kerusakan->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-4 py-3 text-sm font-semibold text-red-600 dark:text-red-400">
                            {{ $item->id_rusak }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            <div class="font-medium">{{ $item->nama_barang }}</div>
                            @if($item->kode_barang)
                            <div class="text-xs text-gray-500">Kode: {{ $item->kode_barang }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            <div class="font-medium">{{ $item->nama_pelapor }}</div>
                            @if($item->unit_pelapor)
                            <div class="text-xs text-gray-500">{{ $item->unit_pelapor }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            {{ \Carbon\Carbon::parse($item->tgl_lapor)->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                            <div class="max-w-xs truncate" title="{{ $item->deskripsi_rusak }}">
                                {{ $item->deskripsi_rusak }}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @php
                                $statusColors = [
                                    'diajukan' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                    'proses_perbaikan' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                                    'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusColors[$item->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="viewDetail('{{ $item->id_rusak }}')" 
                                    class="text-blue-600 hover:text-blue-800 dark:text-blue-400 p-2 hover:bg-blue-50 dark:hover:bg-blue-900 rounded transition-colors" 
                                    title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                @if($item->status === 'diajukan')
                                <button onclick="approveItem('{{ $item->id_rusak }}')" 
                                    class="text-green-600 hover:text-green-800 dark:text-green-400 p-2 hover:bg-green-50 dark:hover:bg-green-900 rounded transition-colors" 
                                    title="Setujui">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                                
                                <button onclick="rejectItem('{{ $item->id_rusak }}')" 
                                    class="text-red-600 hover:text-red-800 dark:text-red-400 p-2 hover:bg-red-50 dark:hover:bg-red-900 rounded transition-colors" 
                                    title="Tolak">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-inbox text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                                <p class="text-gray-500 dark:text-gray-400 text-lg font-semibold">Tidak ada data</p>
                                <p class="text-gray-400 dark:text-gray-500 text-sm">Belum ada laporan kerusakan yang perlu divalidasi</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($kerusakan->hasPages())
        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 border-t border-gray-200 dark:border-gray-600">
            {{ $kerusakan->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Modal Detail --}}
<div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="bg-gradient-to-r from-red-500 to-rose-600 p-6 text-white rounded-t-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold">Detail Laporan Kerusakan</h3>
                <button onclick="closeModal('detailModal')" class="text-white hover:text-gray-200">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
        </div>
        <div id="detailContent" class="p-6">
            <div class="text-center py-8">
                <i class="fas fa-spinner fa-spin text-4xl text-gray-400"></i>
                <p class="mt-2 text-gray-500">Memuat data...</p>
            </div>
        </div>
    </div>
</div>

{{-- Modal Approve --}}
<div id="approveModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-lg w-full">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6 text-white rounded-t-2xl">
            <h3 class="text-2xl font-bold">Setujui Laporan</h3>
        </div>
        <form id="approveForm" class="p-6 space-y-4">
            <input type="hidden" id="approve_id">
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Prioritas <span class="text-red-500">*</span></label>
                <select id="approve_prioritas" required class="w-full border-2 border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500 dark:bg-gray-700 dark:text-white">
                    <option value="">Pilih Prioritas</option>
                    <option value="rendah">Rendah</option>
                    <option value="sedang">Sedang</option>
                    <option value="tinggi">Tinggi</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Catatan Admin</label>
                <textarea id="approve_catatan" rows="3" class="w-full border-2 border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500 dark:bg-gray-700 dark:text-white" placeholder="Tambahkan catatan (opsional)"></textarea>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeModal('approveModal')" class="flex-1 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-semibold transition-colors">
                    <i class="fas fa-check mr-2"></i>Setujui
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Reject --}}
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-lg w-full">
        <div class="bg-gradient-to-r from-red-500 to-rose-600 p-6 text-white rounded-t-2xl">
            <h3 class="text-2xl font-bold">Tolak Laporan</h3>
        </div>
        <form id="rejectForm" class="p-6 space-y-4">
            <input type="hidden" id="reject_id">
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Alasan Penolakan <span class="text-red-500">*</span></label>
                <textarea id="reject_alasan" rows="4" required class="w-full border-2 border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-red-500 dark:bg-gray-700 dark:text-white" placeholder="Jelaskan alasan penolakan..."></textarea>
            </div>
            
            <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 p-4 rounded">
                <p class="text-sm text-red-800 dark:text-red-300">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Laporan yang ditolak tidak dapat dikembalikan ke status sebelumnya
                </p>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeModal('rejectModal')" class="flex-1 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-semibold transition-colors">
                    <i class="fas fa-times mr-2"></i>Tolak Laporan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// View Detail
function viewDetail(id) {
    document.getElementById('detailModal').classList.remove('hidden');
    
    fetch(`/admin/validation/kerusakan/${id}/detail`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const item = data.data;
                const statusColors = {
                    'diajukan': 'bg-yellow-100 text-yellow-800',
                    'proses_perbaikan': 'bg-blue-100 text-blue-800',
                    'selesai': 'bg-green-100 text-green-800'
                };
                
                document.getElementById('detailContent').innerHTML = `
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">ID Rusak</label>
                                <p class="text-lg font-bold text-red-600">${item.id_rusak}</p>
                            </div>
                            <div>
                                <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Status</label>
                                <p><span class="px-3 py-1 rounded-full text-sm font-semibold ${statusColors[item.status]}">${item.status.replace('_', ' ').toUpperCase()}</span></p>
                            </div>
                        </div>
                        
                        <div>
                            <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Barang</label>
                            <p class="text-lg font-medium text-gray-900 dark:text-white">${item.nama_barang || '-'}</p>
                        </div>
                        
                        <div>
                            <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Pelapor</label>
                            <p class="text-gray-900 dark:text-white">${item.nama_pelapor}</p>
                            <p class="text-sm text-gray-500">${item.email_pelapor || '-'}</p>
                        </div>
                        
                        <div>
                            <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Tanggal Lapor</label>
                            <p class="text-gray-900 dark:text-white">${new Date(item.tgl_lapor).toLocaleString('id-ID')}</p>
                        </div>
                        
                        <div>
                            <label class="text-sm font-semibold text-gray-600 dark:text-gray-400">Deskripsi Kerusakan</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-wrap">${item.deskripsi_rusak}</p>
                        </div>
                        
                        ${item.catatan_admin ? `
                        <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                            <label class="text-sm font-semibold text-blue-800 dark:text-blue-300">Catatan Admin</label>
                            <p class="text-gray-900 dark:text-white mt-1">${item.catatan_admin}</p>
                        </div>
                        ` : ''}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('detailContent').innerHTML = `
                <div class="text-center py-8 text-red-600">
                    <i class="fas fa-exclamation-triangle text-4xl mb-2"></i>
                    <p>Gagal memuat data</p>
                </div>
            `;
        });
}

// Approve Item
function approveItem(id) {
    document.getElementById('approve_id').value = id;
    document.getElementById('approveModal').classList.remove('hidden');
}

document.getElementById('approveForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('approve_id').value;
    const prioritas = document.getElementById('approve_prioritas').value;
    const catatan = document.getElementById('approve_catatan').value;
    
    if (!prioritas) {
        alert('Prioritas harus dipilih!');
        return;
    }
    
    fetch(`/admin/validation/kerusakan/${id}/approve`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ prioritas, catatan_admin: catatan })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeModal('approveModal');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menyetujui laporan');
    });
});

// Reject Item
function rejectItem(id) {
    document.getElementById('reject_id').value = id;
    document.getElementById('rejectModal').classList.remove('hidden');
}

document.getElementById('rejectForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('reject_id').value;
    const alasan = document.getElementById('reject_alasan').value;
    
    if (!alasan.trim()) {
        alert('Alasan penolakan harus diisi!');
        return;
    }
    
    fetch(`/admin/validation/kerusakan/${id}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ alasan_penolakan: alasan })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeModal('rejectModal');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menolak laporan');
    });
});

// Close Modal
function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

// Refresh Data
function refreshData() {
    location.reload();
}

// Search & Filter
document.getElementById('searchInput').addEventListener('input', function() {
    // Implement search logic
});

document.getElementById('statusFilter').addEventListener('change', function() {
    // Implement filter logic
});
</script>
@endpush
@endsection