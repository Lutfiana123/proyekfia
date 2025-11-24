<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Form Peminjaman Perangkat - {{ $peminjaman->id_pinjam }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Times New Roman', serif;
            font-size: 11pt;
            line-height: 1.4;
            padding: 20mm 25mm;
            background: white;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .header h2 {
            font-size: 14pt;
            font-weight: bold;
        }
        
        .info-section {
            margin: 18px 0;
        }
        
        .info-row {
            margin-bottom: 8px;
            display: table;
            width: 100%;
        }
        
        .info-label {
            display: table-cell;
            width: 140px;
        }
        
        .info-colon {
            display: table-cell;
            width: 20px;
        }
        
        .info-value {
            display: table-cell;
        }
        
        .table-container {
            margin: 18px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 8px 6px;
            text-align: center;
            vertical-align: middle;
            font-size: 10pt;
        }
        
        th {
            font-weight: bold;
            background-color: #fff;
            line-height: 1.3;
        }
        
        td.desc-cell {
            text-align: left;
            padding: 8px;
            line-height: 1.4;
        }
        
        .date-location {
            text-align: right;
            margin: 18px 0;
            padding-right: 20px;
        }
        
        .signature-section {
            margin-top: 20px;
        }
        
        .sig-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .sig-left {
            text-align: left;
            flex: 1;
        }
        
        .sig-right {
            text-align: right;
            flex: 1;
        }
        
        .sig-space {
            height: 50px;
        }
        
        .dotted-line {
            border-bottom: 1px dotted #000;
            width: 180px;
            display: inline-block;
        }
        
        .footer-note {
            margin-top: 20px;
            text-align: center;
        }
        
        .footer-box {
            display: inline-block;
            border: 1.5px solid #000;
            padding: 5px 15px;
            margin-bottom: 8px;
            font-size: 10pt;
        }
        
        .footer-text {
            font-size: 9pt;
            font-style: italic;
            margin-top: 5px;
        }

        /* Print Button */
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #dc3545;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            z-index: 9999;
            transition: all 0.3s ease;
        }

        .print-btn:hover {
            background: #c82333;
            transform: scale(1.05);
        }
        
        @page {
            margin: 15mm;
            size: A4 portrait;
        }

        @media print {
            body {
                padding: 10mm 20mm;
            }

            .print-btn {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    {{-- Tombol Print --}}
    <button onclick="window.print()" class="print-btn">
        🖨️ CETAK / PRINT
    </button>

    {{-- Header --}}
    <div class="header">
        <h1>Form Peminjaman Perangkat</h1>
        <h2>BPS Provinsi Jawa Tengah</h2>
    </div>

    {{-- Informasi Dasar --}}
    <div class="info-section">
        <div class="info-row">
            <span class="info-label">ID Pinjam</span>
            <span class="info-colon">:</span>
            <span class="info-value">{{ $peminjaman->id_pinjam }}</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">NIP</span>
            <span class="info-colon">:</span>
            <span class="info-value">{{ $peminjaman->nip }}</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Nama</span>
            <span class="info-colon">:</span>
            <span class="info-value">
                @php
                    $nama = '-';
                    if (!empty($peminjaman->nama)) {
                        $nama = $peminjaman->nama;
                    } elseif (isset($peminjaman->pegawai) && !empty($peminjaman->pegawai->nama)) {
                        $nama = $peminjaman->pegawai->nama;
                    } elseif (!empty($peminjaman->nip)) {
                        try {
                            $pegawaiData = \DB::table('pegawai')
                                ->where('nipbaru', $peminjaman->nip)
                                ->orWhere('nip', $peminjaman->nip)
                                ->first();
                            if ($pegawaiData) {
                                $nama = $pegawaiData->nama;
                            }
                        } catch (\Exception $e) {
                            \Log::error('Error getting nama: ' . $e->getMessage());
                        }
                    }
                @endphp
                {{ $nama }}
            </span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Unit Kerja</span>
            <span class="info-colon">:</span>
            <span class="info-value">
                @php
                    $unitKerja = '-';
                    if (!empty($peminjaman->unit_kerja)) {
                        $unitKerja = $peminjaman->unit_kerja;
                    } elseif (!empty($peminjaman->bidang)) {
                        $unitKerja = $peminjaman->bidang;
                    } elseif (isset($peminjaman->pegawai)) {
                        $unitKerja = $peminjaman->pegawai->bidang 
                            ?? $peminjaman->pegawai->unitkerja 
                            ?? $peminjaman->pegawai->unit_kerja 
                            ?? '-';
                    } elseif (!empty($peminjaman->nip)) {
                        try {
                            $pegawaiData = \DB::table('pegawai')
                                ->where('nipbaru', $peminjaman->nip)
                                ->orWhere('nip', $peminjaman->nip)
                                ->first();
                            if ($pegawaiData) {
                                $unitKerja = $pegawaiData->bidang 
                                    ?? $pegawaiData->unitkerja 
                                    ?? $pegawaiData->unit_kerja 
                                    ?? '-';
                            }
                        } catch (\Exception $e) {
                            \Log::error('Error getting unit kerja: ' . $e->getMessage());
                        }
                    }
                @endphp
                {{ $unitKerja }}
            </span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Tanggal Pinjam</span>
            <span class="info-colon">:</span>
            <span class="info-value">{{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('d-m-Y') }}</span>
        </div>
    </div>

    {{-- Tabel Detail Peminjaman --}}
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 12%;">ID<br>Perangkat</th>
                    <th style="width: 16%;">NIB</th>
                    <th style="width: 16%;">Lokasi<br>Perangkat</th>
                    <th style="width: 14%;">Merk<br>Perangkat</th>
                    <th style="width: 28%;">Deskripsi<br>Peminjaman</th>
                    <th style="width: 14%;">Identifikasi<br>Petugas</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $peminjaman->id_barang }}</td>
                    <td>
                        @php
                            $nib = '';
                            
                            if (isset($peminjaman->barang)) {
                                $barang = $peminjaman->barang;
                                
                                if (!empty($barang->nib)) {
                                    $nib = $barang->nib;
                                } elseif (!empty($barang->NIB)) {
                                    $nib = $barang->NIB;
                                } elseif (isset($barang->attributes['nib'])) {
                                    $nib = $barang->attributes['nib'];
                                } elseif (isset($barang->attributes['NIB'])) {
                                    $nib = $barang->attributes['NIB'];
                                } elseif (!empty($barang->kode_barang)) {
                                    $nib = $barang->kode_barang;
                                } elseif (!empty($barang->no_inventaris)) {
                                    $nib = $barang->no_inventaris;
                                } elseif (!empty($barang->kode_inventaris)) {
                                    $nib = $barang->kode_inventaris;
                                }
                            }
                            
                            if (empty($nib) && !empty($peminjaman->id_barang)) {
                                try {
                                    $barangData = \DB::table('barang')
                                        ->where('id_barang', $peminjaman->id_barang)
                                        ->first();
                                    
                                    if ($barangData) {
                                        $nib = $barangData->nib 
                                            ?? $barangData->NIB 
                                            ?? $barangData->kode_barang 
                                            ?? $barangData->no_inventaris 
                                            ?? '';
                                    }
                                } catch (\Exception $e) {
                                    \Log::error('Error getting NIB: ' . $e->getMessage());
                                }
                            }
                            
                            $nib = !empty($nib) ? $nib : '-';
                        @endphp
                        {{ $nib }}
                    </td>
                    <td>
                        @php
                            $lokasi = '';
                            if (isset($peminjaman->barang)) {
                                $lokasi = $peminjaman->barang->lokasi 
                                    ?? $peminjaman->barang->ruangan 
                                    ?? $peminjaman->barang->pemegang 
                                    ?? '';
                            }
                            if (empty($lokasi)) {
                                $lokasi = $peminjaman->unit_kerja ?? $peminjaman->bidang ?? '';
                            }
                            $lokasi = !empty($lokasi) ? $lokasi : '-';
                        @endphp
                        {{ $lokasi }}
                    </td>
                    <td>
                        @php
                            $merk = '';
                            if (isset($peminjaman->barang)) {
                                $merk = $peminjaman->barang->merk 
                                    ?? $peminjaman->barang->nama_barang 
                                    ?? $peminjaman->barang->nama 
                                    ?? '';
                            }
                            $merk = !empty($merk) ? $merk : '-';
                        @endphp
                        {{ $merk }}
                    </td>
                    <td class="desc-cell">{{ $peminjaman->keperluan }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Tanggal --}}
    <div class="date-location">
        Semarang, {{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('d-m-Y') }}<br>
        Peminjam,
    </div>

    {{-- Bagian Tanda Tangan (Sesuai Referensi Kerusakan) --}}
    <div class="signature-section">
        {{-- Baris 1: Mengetahui & Selesai Dikembalikan --}}
        <div class="sig-row">
            <div class="sig-left">
                Mengetahui,
            </div>
            <div class="sig-right">
                Selesai Dikembalikan, Tgl:..................
            </div>
        </div>
        
        <div class="sig-row" style="margin-top: 0;">
            <div class="sig-left">
                Ketua Tim Jaringan dan Pengelolaan TI
            </div>
            <div class="sig-right">
                Petugas Penerima,
            </div>
        </div>

        {{-- Space untuk tanda tangan --}}
        <div class="sig-space"></div>

        {{-- Baris garis tanda tangan --}}
        <div class="sig-row">
            <div class="sig-left">
                <span class="dotted-line"></span>
            </div>
            <div class="sig-right">
                <span class="dotted-line"></span>
            </div>
        </div>

        {{-- Baris 2: Diserahkan & Yang Menerima --}}
        <div class="sig-row" style="margin-top: 15px;">
            <div class="sig-left">
                Diserahkan, Tgl:..................
            </div>
            <div class="sig-right">
                Yang Menerima,
            </div>
        </div>
        
        <div class="sig-row" style="margin-top: 0;">
            <div class="sig-left">
                Yang Menyerahkan,
            </div>
            <div class="sig-right" style="font-size: 9pt;">
                (Perangkat Diterima dalam Kondisi Baik)
            </div>
        </div>

        {{-- Space untuk tanda tangan --}}
        <div class="sig-space"></div>

        {{-- Baris garis tanda tangan --}}
        <div class="sig-row">
            <div class="sig-left">
                <span class="dotted-line"></span>
            </div>
            <div class="sig-right">
                <span class="dotted-line"></span>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer-note">
        <div class="footer-box">SIPPTI - Home -</div>
        <div class="footer-text">
            NB : Harap form ini dibawa ke Tim Jaringan dan Pengelolaan TI saat mengembalikan perangkat
        </div>
    </div>
</body>
</html>