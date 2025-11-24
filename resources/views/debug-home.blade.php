<!DOCTYPE html>
<html>
<head>
    <title>Debug Dashboard</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .box { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success { color: green; }
        .error { color: red; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #333; color: white; }
        pre { background: #f9f9f9; padding: 10px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔍 Debug Dashboard SIPPTI+</h1>

    {{-- Session Info --}}
    <div class="box">
        <h2>📋 Session Information</h2>
        <table>
            <tr><td><strong>Logged In:</strong></td><td>{{ session('is_logged_in') ? '✅ YES' : '❌ NO' }}</td></tr>
            <tr><td><strong>Nama:</strong></td><td>{{ session('nama', 'N/A') }}</td></tr>
            <tr><td><strong>NIP Baru:</strong></td><td>{{ session('nipbaru', 'N/A') }}</td></tr>
            <tr><td><strong>NIP Lama:</strong></td><td>{{ session('niplama', 'N/A') }}</td></tr>
            <tr><td><strong>Bidang:</strong></td><td>{{ session('bidang', 'N/A') }}</td></tr>
        </table>
    </div>

    {{-- Statistik --}}
    <div class="box">
        <h2>📊 Statistics</h2>
        <table>
            <tr><td><strong>Total Kerusakan:</strong></td><td class="success">{{ $totalKerusakan ?? 0 }}</td></tr>
            <tr><td><strong>Kerusakan Aktif:</strong></td><td class="success">{{ $kerusakanAktif ?? 0 }}</td></tr>
            <tr><td><strong>Total Peminjaman:</strong></td><td class="success">{{ $totalPeminjaman ?? 0 }}</td></tr>
            <tr><td><strong>Peminjaman Aktif:</strong></td><td class="success">{{ $peminjamanAktif ?? 0 }}</td></tr>
            <tr><td><strong>Total Gangguan:</strong></td><td class="success">{{ $totalGangguan ?? 0 }}</td></tr>
            <tr><td><strong>Gangguan Terbuka:</strong></td><td class="success">{{ $gangguanTerbuka ?? 0 }}</td></tr>
        </table>
    </div>

    {{-- Recent Kerusakan --}}
    <div class="box">
        <h2>🔧 Recent Kerusakan (Quick View)</h2>
        @if(isset($recentKerusakan))
            <p><strong>Count:</strong> <span class="success">{{ $recentKerusakan->count() }}</span></p>
            @if($recentKerusakan->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentKerusakan as $item)
                        <tr>
                            <td>{{ $item->id_rusak }}</td>
                            <td>{{ $item->nama_barang }}</td>
                            <td>{{ $item->tgl_lapor }}</td>
                            <td>{{ $item->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="error">❌ Data kosong!</p>
            @endif
        @else
            <p class="error">❌ Variable $recentKerusakan tidak ada!</p>
        @endif
    </div>

    {{-- Recent Peminjaman --}}
    <div class="box">
        <h2>🤝 Recent Peminjaman (Quick View)</h2>
        @if(isset($recentPeminjaman))
            <p><strong>Count:</strong> <span class="success">{{ $recentPeminjaman->count() }}</span></p>
            @if($recentPeminjaman->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPeminjaman as $item)
                        <tr>
                            <td>{{ $item->id_pinjam }}</td>
                            <td>{{ $item->nama_barang }}</td>
                            <td>{{ $item->tgl_pinjam }}</td>
                            <td>{{ $item->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="error">❌ Data kosong!</p>
            @endif
        @else
            <p class="error">❌ Variable $recentPeminjaman tidak ada!</p>
        @endif
    </div>

    {{-- Recent Gangguan --}}
    <div class="box">
        <h2>⚠️ Recent Gangguan (Quick View)</h2>
        @if(isset($recentGangguan))
            <p><strong>Count:</strong> <span class="success">{{ $recentGangguan->count() }}</span></p>
            @if($recentGangguan->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentGangguan as $item)
                        <tr>
                            <td>{{ $item->id_gangguan }}</td>
                            <td>{{ $item->judul ?? 'N/A' }}</td>
                            <td>{{ $item->tanggal_lapor }}</td>
                            <td>{{ $item->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="error">❌ Data kosong!</p>
            @endif
        @else
            <p class="error">❌ Variable $recentGangguan tidak ada!</p>
        @endif
    </div>

    {{-- All Rusak --}}
    <div class="box">
        <h2>📦 All Rusak (Detail Table)</h2>
        @if(isset($rusak))
            <p><strong>Count:</strong> <span class="success">{{ $rusak->count() }}</span></p>
        @else
            <p class="error">❌ Variable $rusak tidak ada!</p>
        @endif
    </div>

    {{-- All Pinjam Kembali --}}
    <div class="box">
        <h2>📦 All Pinjam Kembali (Detail Table)</h2>
        @if(isset($pinjam_kembali))
            <p><strong>Count:</strong> <span class="success">{{ $pinjam_kembali->count() }}</span></p>
        @else
            <p class="error">❌ Variable $pinjam_kembali tidak ada!</p>
        @endif
    </div>

    {{-- All Gangguan --}}
    <div class="box">
        <h2>📦 All Gangguan (Detail Table)</h2>
        @if(isset($gangguan))
            <p><strong>Count:</strong> <span class="success">{{ $gangguan->count() }}</span></p>
        @else
            <p class="error">❌ Variable $gangguan tidak ada!</p>
        @endif
    </div>

    {{-- Raw Data Dump --}}
    <div class="box">
        <h2>🔍 Raw Data Dump</h2>
        <h3>Recent Kerusakan:</h3>
        <pre>{{ print_r($recentKerusakan ?? 'NOT SET', true) }}</pre>
        
        <h3>Recent Peminjaman:</h3>
        <pre>{{ print_r($recentPeminjaman ?? 'NOT SET', true) }}</pre>
        
        <h3>Recent Gangguan:</h3>
        <pre>{{ print_r($recentGangguan ?? 'NOT SET', true) }}</pre>
    </div>

    <div class="box">
        <a href="{{ route('home') }}" style="display: inline-block; padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;">← Kembali ke Dashboard</a>
    </div>
</body>
</html>