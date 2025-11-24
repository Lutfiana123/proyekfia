<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cetak Laporan Gangguan IT - {{ $namaBulan }} {{ $tahun }}</title>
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

        .status-menunggu {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-diproses {
            background-color: #cfe2ff;
            color: #084298;
        }

        .status-selesai {
            background-color: #d4edda;
            color: #155724;
        }

        .status-ditolak {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Jenis Laporan Badge */
        .jenis-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 8.5pt;
            font-weight: bold;
            background-color: #e7f3ff;
            color: #004085;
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
    <a href="{{ route('laporan.gangguan.index', request()->all()) }}" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        <span>KEMBALI</span>
    </a>

    {{-- Header Laporan --}}
    <div class="header">
        <h1>LAPORAN REKAPITULASI PELAPORAN GANGGUAN IT</h1>
        <h2>BPS Provinsi Jawa Tengah</h2>
        <div class="periode">
            Periode: {{ $namaBulan }} {{ $tahun }}
            @if(isset($status) && $status)
                | Status: {{ ucfirst(str_replace('_', ' ', $status)) }}
            @endif
            @if(isset($jenis_laporan) && $jenis_laporan)
                | Jenis: {{ ucfirst(str_replace('_', ' ', $jenis_laporan)) }}
            @endif
        </div>
    </div>

    {{-- Meta Info --}}
    <div class="meta-info">
        <div>Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</div>
        <div><strong>Total Data: {{ $data->count() }} Laporan</strong></div>
    </div>

    {{-- Tabel Rekapitulasi --}}
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 8%;">ID Gangguan</th>
                    <th style="width: 8%;">NIP</th>
                    <th style="width: 12%;">Nama Pelapor</th>
                    <th style="width: 10%;">Unit Kerja</th>
                    <th style="width: 10%;">Jenis Laporan</th>
                    <th style="width: 6%;">ID Barang</th>
                    <th style="width: 7%;">NIB</th>
                    <th style="width: 7%;">Lokasi</th>
                    <th style="width: 7%;">Merk</th>
                    <th style="width: 7%;">Tgl Lapor</th>
                    <th style="width: 15%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $gangguan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $gangguan->id_gangguan }}</td>
                    <td>{{ $gangguan->nip }}</td>
                    <td class="left-align">{{ $gangguan->nama ?? '-' }}</td>
                    <td class="left-align">{{ $gangguan->unit_kerja ?? '-' }}</td>
                    <td>
                        <span class="jenis-badge">
                            {{ ucfirst(str_replace('_', ' ', $gangguan->jenis_laporan ?? '-')) }}
                        </span>
                    </td>
                    <td>{{ $gangguan->id_barang ?? '-' }}</td>
                    <td>
                        @php
                            $nib = '';
                            if (isset($gangguan->barang)) {
                                $barang = $gangguan->barang;
                                $nib = $barang->nib ?? $barang->NIB ?? $barang->kode_barang ?? $barang->no_inventaris ?? '';
                            }
                            if (empty($nib) && !empty($gangguan->id_barang)) {
                                try {
                                    $barangData = \DB::table('barang')->where('id_barang', $gangguan->id_barang)->first();
                                    if ($barangData) {
                                        $nib = $barangData->nib ?? $barangData->NIB ?? $barangData->kode_barang ?? $barangData->no_inventaris ?? '';
                                    }
                                } catch (\Exception $e) {}
                            }
                            $nib = !empty($nib) ? $nib : '-';
                        @endphp
                        {{ $nib }}
                    </td>
                    <td>
                        @php
                            $lokasi = '';
                            if ($gangguan->jenis_laporan == 'setting_jaringan') {
                                $lokasi = ucfirst(str_replace('_', ' ', $gangguan->lokasi_setting ?? ''));
                            } elseif (isset($gangguan->barang)) {
                                $lokasi = $gangguan->barang->lokasi ?? $gangguan->barang->ruangan ?? $gangguan->barang->pemegang ?? '';
                            }
                            if (empty($lokasi)) {
                                $lokasi = $gangguan->unit_kerja ?? '';
                            }
                            $lokasi = !empty($lokasi) ? $lokasi : '-';
                        @endphp
                        {{ $lokasi }}
                    </td>
                    <td>
                        @php
                            $merk = '';
                            if ($gangguan->jenis_laporan == 'gangguan_jaringan') {
                                if (isset($gangguan->barang)) {
                                    $merk = $gangguan->barang->merk ?? $gangguan->barang->nama_barang ?? $gangguan->barang->nama ?? '';
                                }
                                if (empty($merk) && !empty($gangguan->pilih_perangkat)) {
                                    $merk = ucfirst($gangguan->pilih_perangkat);
                                }
                            } elseif ($gangguan->jenis_laporan == 'gangguan_perangkat') {
                                if (isset($gangguan->barang)) {
                                    $merk = $gangguan->barang->merk ?? $gangguan->barang->nama_barang ?? $gangguan->barang->nama ?? '';
                                }
                            } elseif ($gangguan->jenis_laporan == 'setting_jaringan') {
                                $merk = 'Instalasi Jaringan';
                            }
                            $merk = !empty($merk) ? $merk : '-';
                        @endphp
                        {{ $merk }}
                    </td>
                    <td>{{ \Carbon\Carbon::parse($gangguan->tanggal_lapor)->format('d/m/Y') }}</td>
                    <td>
                        @php
                            $statusClass = 'status-menunggu';
                            $statusText = $gangguan->status ?? 'menunggu';
                            if($statusText == 'selesai') {
                                $statusClass = 'status-selesai';
                            } elseif($statusText == 'diproses') {
                                $statusClass = 'status-diproses';
                            } elseif($statusText == 'ditolak') {
                                $statusClass = 'status-ditolak';
                            }
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            {{ ucfirst($statusText) }}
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
                <div style="font-weight: bold;">Petugas IT</div>
                <div class="dotted-line"></div>
                <div style="margin-top: 5px;">Tanggal: ........................</div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer-note">
        <div class="footer-box">SIPPTI - Sistem Informasi Pelaporan Gangguan IT</div>
        <div style="font-style: italic; margin-top: 5px;">
            Dokumen ini adalah rekap resmi pelaporan gangguan IT periode {{ $namaBulan }} {{ $tahun }}
        </div>
    </div>
</body>
</html>