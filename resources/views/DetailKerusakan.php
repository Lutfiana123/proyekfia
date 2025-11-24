@extends('views.app')

@section('title', 'Detail Kerusakan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-eye mr-2"></i>Detail Kerusakan - {{ $kerusakan->id_rusak }}
                    </h3>
                    <div>
                        <a href="{{ route('kerusakan.edit', $kerusakan) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('kerusakan.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Informasi Dasar -->
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Informasi Laporan</h5>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>ID Rusak</strong></td>
                                    <td>: {{ $kerusakan->id_rusak }}</td>
                                </tr>
                                <tr>
                                    <td><strong>ID Barang</strong></td>
                                    <td>: {{ $kerusakan->id_barang }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Barang</strong></td>
                                    <td>: {{ $kerusakan->jenisBarang->nama_barang ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>NIP Pelapor</strong></td>
                                    <td>: {{ $kerusakan->nip }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Pelapor</strong></td>
                                    <td>: {{ $kerusakan->pegawai->nama ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Petugas Penerima</strong></td>
                                    <td>: {{ $kerusakan->petugas_penerima }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Lapor</strong></td>
                                    <td>: {{ $kerusakan->tanggal_lapor->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Level Kerusakan</strong></td>
                                    <td>: 
                                        <span class="badge badge-{{ $kerusakan->level == 'ringan' ? 'success' : ($kerusakan->level == 'sedang' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($kerusakan->level) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td>: 
                                        <span class="badge badge-{{ $kerusakan->status == 'selesai' ? 'success' : ($kerusakan->status == 'dalam_perbaikan' ? 'info' : ($kerusakan->status == 'pending' ? 'warning' : 'danger')) }}">
                                            {{ ucwords(str_replace('_', ' ', $kerusakan->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- Informasi Perbaikan -->
                        <div class="col-md-6">
                            <h5 class="text-success mb-3">Informasi Perbaikan</h5>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>Petugas Kembali</strong></td>
                                    <td>: {{ $kerusakan->petugas_kembali ?? 'Belum ada' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Petugas Perbaikan</strong></td>
                                    <td>: {{ $kerusakan->petugas_perbaikan ?? 'Belum ada' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Penanganan</strong></td>
                                    <td>: {{ $kerusakan->penanganan ?? 'Belum ada penanganan' }}</td>
                                </tr>
                            </table>

                            <!-- Update Status Form -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Update Status & Penanganan</h6>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('kerusakan.updateStatus', $kerusakan) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="pending" {{ $kerusakan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="dalam_perbaikan" {{ $kerusakan->status == 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                                                <option value="selesai" {{ $kerusakan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                <option value="tidak_dapat_diperbaiki" {{ $kerusakan->status == 'tidak_dapat_diperbaiki' ? 'selected' : '' }}>Tidak Dapat Diperbaiki</option>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="petugas_perbaikan">Petugas Perbaikan</label>
                                            <input type="text" class="form-control" name="petugas_perbaikan" 
                                                   value="{{ $kerusakan->petugas_perbaikan }}">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="penanganan">Penanganan</label>
                                            <textarea class="form-control" name="penanganan" rows="3">{{ $kerusakan->penanganan }}</textarea>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fas fa-save"></i> Update
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Deskripsi Kerusakan -->
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-warning mb-3">Deskripsi Kerusakan</h5>
                            <div class="card">
                                <div class="card-body">
                                    <p>{{ $kerusakan->deskripsi_rusak }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Gambar Kerusakan -->
                        <div class="col-md-6">
                            <h5 class="text-info mb-3">Dokumentasi</h5>
                            @if($kerusakan->gambar)
                                <div class="card">
                                    <div class="card-body text-center">
                                        <img src="{{ Storage::url($kerusakan->gambar) }}" 
                                             alt="Gambar Kerusakan" 
                                             class="img-fluid img-thumbnail"
                                             style="max-height: 300px;">
                                        <br><br>
                                        <a href="{{ Storage::url($kerusakan->gambar) }}" 
                                           class="btn btn-info btn-sm" target="_blank">
                                            <i class="fas fa-expand"></i> Lihat Full Size
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="card">
                                    <div class="card-body text-center text-muted">
                                        <i class="fas fa-image fa-3x mb-3"></i>
                                        <p>Tidak ada gambar dokumentasi</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('kerusakan.report', $kerusakan) }}" 
                               class="btn btn-success" target="_blank">
                                <i class="fas fa-file-pdf"></i> Generate Report
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('kerusakan.edit', $kerusakan) }}" 
                               class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Data
                            </a>
                            <button type="button" class="btn btn-danger" 
                                    onclick="confirmDelete({{ $kerusakan->id }})">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus data kerusakan <strong>{{ $kerusakan->id_rusak }}</strong>?
                <br><small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(id) {
    $('#deleteForm').attr('action', `/kerusakan/${id}`);
    $('#deleteModal').modal('show');
}
</script>
@endpush