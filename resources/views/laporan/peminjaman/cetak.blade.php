<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cetak Laporan Peminjaman - {{ $namaBulan }} {{ $tahun }}</title>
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
            padding: 15mm 20mm;
            background: white;
        }
        
        /* Header Section */
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        
        .header h1 {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .header h2 {
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .header .periode {
            font-size: 12pt;
            font-weight: bold;
            margin-top: 8px;
        }

        /* Info Meta */
        .meta-info {
            margin: 10px 0 15px 0;
            font-size: 9pt;
            color: #333;
            display: flex;
            justify-content: space-between;
        }

        /* Table Container */
        .table-container {
            margin: 15px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 8px 5px;
            text-align: center;
            vertical-align: middle;
            font-size: 9.5pt;
        }
        
        th {
            font-weight: bold;
            background-color: #f0f0f0;
            font-size: 10pt;
        }
        
        td.left-align {
            text-align: left;
            padding-left: 8px;
        }
        
        td.desc-cell {
            text-align: left;
            padding: 6px 8px;
            line-height: 1.3;
            font-size: 9pt;
        }

        /* Signature Section */
        .signature-section {
            margin-top: 30px;
            page-break-inside: avoid;
        }
        
        .signature-row {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }
        
        .signature-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 20px;
        }
        
        .signature-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            text-align: right;
            padding-left: 20px;
        }
        
        .dotted-line {
            border-bottom: 1px dotted #000;
            width: 180px;
            display: inline-block;
            margin-top: 50px;
        }

        /* Footer */
        .footer-note {
            margin-top: 20px;
            font-size: 9pt;
            text-align: center;
            page-break-inside: avoid;
        }
        
        .footer-box {
            display: inline-block;
            border: 1px solid #000;
            padding: 5px 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        /* Print & Back Buttons */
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
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .print-btn:hover {
            background: #c82333;
            transform: scale(1.05);
        }

        .back-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            background: #6c757d;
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
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .back-btn:hover {
            background: #5a6268;
            transform: scale(1.05);
        }
        
        /* Print Settings */
        @page {
            margin: 15mm;
            size: A4 landscape;
        }

        @media print {
            body {
                padding: 10mm 15mm;
            }

            .print-btn,
            .back-btn {
                display: none !important;
            }

            table {
                page-break-inside: auto;
            }
            
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            
            thead {
                display: table-header-group;
            }
            
            tfoot {
                display: table-footer-group;
            }
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 8.5pt;
            font-weight: bold;
        }

        .status-dipinjam {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-dikembalikan {
            background-color: #d4edda;
            color: #155724;
        }

        .status-terlambat {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    {{-- Tombol Print --}}
    <button onclick="window.print()" class="print-btn">
        <i class="fas fa-print"></i>
        <span>CETAK / PRINT</span>
    </button>

    {{-- Tombol Kembali --}}
    <a href="{{ route('laporan.peminjaman.index', request()->all()) }}" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        <span>KEMBALI</span>
    </a>

    {{-- Header Laporan --}}
    <div class="header">
        <h1>LAPORAN REKAPITULASI PEMINJAMAN BARANG</h1>
        <h2>BPS Provinsi Jawa Tengah</h2>
        <div class="periode">
            Periode: {{ $namaBulan }} {{ $tahun }}
            @if(isset($status) && $status)
                | Status: {{ ucfirst(str_replace('_', ' ', $status)) }}
            @endif
        </div>
    </div>

    {{-- Meta Info --}}
    <div class="meta-info">
        <div>Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</div>
        <div><strong>Total Data: {{ $data->count() }} Peminjaman</strong></div>
    </div>

    {{-- Tabel Rekapitulasi --}}
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 8%;">ID Pinjam</th>
                    <th style="width: 8%;">NIP</th>
                    <th style="width: 12%;">Nama Peminjam</th>
                    <th style="width: 10%;">Unit Kerja</th>
                    <th style="width: 6%;">ID Barang</th>
                    <th style="width: 7%;">NIB</th>
                    <th style="width: 7%;">Lokasi</th>
                    <th style="width: 7%;">Merk</th>
                    <th style="width: 7%;">Tgl Pinjam</th>
                    <th style="width: 7%;">Rencana Kembali</th>
                    <th style="width: 7%;">Kembali Aktual</th>
                    <th style="width: 11%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $peminjaman)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $peminjaman->id_pinjam }}</td>
                    <td>{{ $peminjaman->nip }}</td>
                    <td class="left-align">{{ $peminjaman->nama_lengkap }}</td>
                    <td class="left-align">{{ $peminjaman->unit_kerja_lengkap }}</td>
                    <td>{{ $peminjaman->id_barang }}</td>
                    <td>{{ $peminjaman->nib_display ?? '-' }}</td>
                    <td>{{ $peminjaman->lokasi_display ?? '-' }}</td>
                    <td>{{ $peminjaman->merk_display ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->format('d/m/Y') }}</td>
                    <td>
                        @if($peminjaman->tgl_kembali_aktual)
                            {{ \Carbon\Carbon::parse($peminjaman->tgl_kembali_aktual)->format('d/m/Y') }}
                        @else
                            <span style="color: #999;">-</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $statusClass = 'status-dipinjam';
                            if($peminjaman->status == 'dikembalikan') {
                                $statusClass = 'status-dikembalikan';
                            } elseif($peminjaman->status == 'terlambat') {
                                $statusClass = 'status-terlambat';
                            }
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            {{ ucfirst($peminjaman->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Signature Section --}}
    <div class="signature-section">
        <div class="signature-row">
            <div class="signature-left">
                <div style="margin-bottom: 5px;">Mengetahui,</div>
                <div style="font-weight: bold;">Ketua Tim Jaringan dan Pengelolaan TI</div>
                <div class="dotted-line"></div>
                <div style="margin-top: 5px;">Tanggal: ........................</div>
            </div>
            <div class="signature-right">
                <div style="margin-bottom: 5px;">Semarang, {{ \Carbon\Carbon::now()->format('d F Y') }}</div>
                <div style="font-weight: bold;">Petugas Peminjaman</div>
                <div class="dotted-line"></div>
                <div style="margin-top: 5px;">Tanggal: ........................</div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer-note">
        <div class="footer-box">SIPPTI - Sistem Informasi Peminjaman Perangkat TI</div>
        <div style="font-style: italic; margin-top: 5px;">
            Dokumen ini adalah rekap resmi peminjaman barang periode {{ $namaBulan }} {{ $tahun }}
        </div>
    </div>
</body>
</html>