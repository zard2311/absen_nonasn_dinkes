<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Kartu Presensi - {{ $pegawai->nama }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            color: #1e293b;
            background: #fff;
            padding: 20px 25px;
        }

        /* Kop Header Surat */
        .kop {
            width: 100%;
            border-bottom: 2.5px solid #0f766e;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .kop table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop td {
            vertical-align: middle;
        }
        .kop .logo-cell {
            width: 70px;
            text-align: center;
        }
        .kop .logo-cell img {
            height: 58px;
        }
        .kop .text-cell {
            text-align: center;
            padding-right: 40px;
        }
        .kop .pemerintah {
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop .dinas {
            font-size: 13pt;
            font-weight: 800;
            color: #0f766e;
            text-transform: uppercase;
            margin-top: 1px;
            letter-spacing: 0.5px;
        }
        .kop .sub {
            font-size: 7.5pt;
            color: #64748b;
            margin-top: 3px;
        }

        /* Judul Laporan */
        .title-block {
            text-align: center;
            margin-bottom: 12px;
        }
        .title-block .title {
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .title-block .subtitle {
            font-size: 8pt;
            color: #0d9488;
            font-weight: bold;
            margin-top: 2px;
        }

        /* Meta Pegawai Box */
        .meta-box {
            width: 100%;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-radius: 4px;
            padding: 8px 10px;
            margin-bottom: 12px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td {
            font-size: 8pt;
            padding: 2.5px 4px;
            vertical-align: top;
        }
        .meta-table .label {
            width: 110px;
            font-weight: bold;
            color: #475569;
        }
        .meta-table .colon {
            width: 8px;
            color: #64748b;
        }
        .meta-table .val {
            color: #0f172a;
            font-weight: 600;
        }

        /* KPI Stat Cards */
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .kpi-table td {
            width: 25%;
            padding: 6px 8px;
            text-align: center;
            border: 1px solid #e2e8f0;
            background-color: #f1f5f9;
        }
        .kpi-table td.hadir {
            background-color: #f0fdfa;
            border-color: #99f6e4;
        }
        .kpi-table td.lengkap {
            background-color: #ecfdf5;
            border-color: #a7f3d0;
        }
        .kpi-table td.terlambat {
            background-color: #fffbeb;
            border-color: #fde68a;
        }
        .kpi-table td.hanya-masuk {
            background-color: #fef2f2;
            border-color: #fecaca;
        }
        .kpi-num {
            font-size: 13pt;
            font-weight: bold;
            display: block;
        }
        .kpi-num.t-hadir { color: #0d9488; }
        .kpi-num.t-lengkap { color: #059669; }
        .kpi-num.t-terlambat { color: #d97706; }
        .kpi-num.t-hanya-masuk { color: #dc2626; }
        .kpi-desc {
            font-size: 7pt;
            color: #64748b;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 2px;
        }

        /* Table Presensi */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.data-table thead th {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 5px 6px;
            border: 1px solid #0d9488;
            text-align: center;
        }
        table.data-table tbody td {
            font-size: 7.5pt;
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: 'Courier New', monospace; font-weight: bold; }
        
        .badge-ontime {
            background-color: #d1fae5;
            color: #065f46;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 6.5pt;
            font-weight: bold;
            display: inline-block;
        }
        .badge-late {
            background-color: #fef3c7;
            color: #92400e;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 6.5pt;
            font-weight: bold;
            display: inline-block;
        }
        .badge-missing {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 6.5pt;
            font-weight: bold;
            display: inline-block;
        }

        /* Tanda Tangan */
        .ttd-section {
            width: 100%;
            margin-top: 18px;
            page-break-inside: avoid;
        }
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ttd-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 8pt;
            padding: 0 20px;
        }
        .ttd-space {
            height: 50px;
        }
        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
        }
        .ttd-nip {
            color: #64748b;
            font-size: 7.5pt;
            margin-top: 1px;
        }

        /* Footer */
        .footer-note {
            margin-top: 14px;
            font-size: 6.5pt;
            color: #94a3b8;
            text-align: right;
            border-top: 1px dashed #cbd5e1;
            padding-top: 4px;
        }
    </style>
</head>
<body>

    <!-- KOP DINAS -->
    <div class="kop">
        <table>
            <tr>
                <td class="logo-cell">
                    @if($logoBase64)
                        <img src="data:image/png;base64,{{ $logoBase64 }}" alt="Logo">
                    @endif
                </td>
                <td class="text-cell">
                    <div class="pemerintah">PEMERINTAH DAERAH PROVINSI JAWA BARAT</div>
                    <div class="dinas">DINAS KESEHATAN</div>
                    <div class="sub">Jl. Pasteur No. 25 Bandung &bull; Website: diskes.jabarprov.go.id &bull; Telp: (022) 4203651</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- JUDUL -->
    <div class="title-block">
        <div class="title">Kartu Rekapitulasi Presensi Pegawai</div>
        <div class="subtitle">HAIMOB &bull; Periode: {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</div>
    </div>

    <!-- META PEGAWAI -->
    <div class="meta-box">
        <table class="meta-table">
            <tr>
                <td class="label">Nama Pegawai</td>
                <td class="colon">:</td>
                <td class="val">{{ $pegawai->nama }}</td>
                <td class="label">Lokasi Kerja</td>
                <td class="colon">:</td>
                <td class="val">{{ $pegawai->nama_lokasi ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">NIP / NIK</td>
                <td class="colon">:</td>
                <td class="val">{{ $pegawai->nip ?? ($pegawai->nik ?? '-') }}</td>
                <td class="label">Unit Kerja</td>
                <td class="colon">:</td>
                <td class="val">{{ $pegawai->nama_unitkerja ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Jabatan</td>
                <td class="colon">:</td>
                <td class="val">{{ $pegawai->nama_jabatan ?? ($pegawai->jabatan ?: '-') }}</td>
                <td class="label">Jam Kerja Resmi</td>
                <td class="colon">:</td>
                <td class="val">
                    {{ $pegawai->nama_jam_kerja ?? 'Standar Dinkes' }}
                    @if($pegawai->jam_kerja_masuk)
                        ({{ substr($pegawai->jam_kerja_masuk, 0, 5) }} - {{ substr($pegawai->jam_kerja_keluar, 0, 5) }})
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- KPI STATS -->
    <table class="kpi-table">
        <tr>
            <td class="hadir">
                <span class="kpi-num t-hadir">{{ $totalHariHadir }}</span>
                <span class="kpi-desc">Total Hari Hadir</span>
            </td>
            <td class="lengkap">
                <span class="kpi-num t-lengkap">{{ $totalLengkap }}</span>
                <span class="kpi-desc">Presensi Lengkap</span>
            </td>
            <td class="terlambat">
                <span class="kpi-num t-terlambat">{{ $totalTerlambat }}</span>
                <span class="kpi-desc">Hari Terlambat</span>
            </td>
            <td class="hanya-masuk">
                <span class="kpi-num t-hanya-masuk">{{ $totalHanyaMasuk }}</span>
                <span class="kpi-desc">Tanpa Absen Pulang</span>
            </td>
        </tr>
    </table>

    <!-- DATA TABLE -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 85px;">Tanggal</th>
                <th style="width: 55px;">Hari</th>
                <th style="width: 50px;">Masuk</th>
                <th style="width: 110px;">Lokasi / Titik Masuk</th>
                <th style="width: 50px;">Pulang</th>
                <th style="width: 110px;">Lokasi / Titik Pulang</th>
                <th style="width: 55px;">Durasi</th>
                <th style="width: 70px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($grouped as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center font-mono">{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $item['hari'] }}</td>
                    
                    {{-- Jam Masuk --}}
                    <td class="text-center font-mono">
                        @if($item['jam_masuk'])
                            <span style="{{ $item['terlambat'] ? 'color: #d97706; font-weight: bold;' : 'color: #0f766e;' }}">
                                {{ $item['jam_masuk'] }}
                            </span>
                        @else
                            <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                    <td>{{ $item['lokasi_masuk'] ?: '-' }}</td>

                    {{-- Jam Pulang --}}
                    <td class="text-center font-mono">
                        @if($item['jam_keluar'])
                            <span style="color: #0f766e;">{{ $item['jam_keluar'] }}</span>
                        @else
                            <span style="color: #ef4444; font-weight: bold;">-</span>
                        @endif
                    </td>
                    <td>{{ $item['lokasi_keluar'] ?: '-' }}</td>

                    {{-- Durasi --}}
                    <td class="text-center font-mono" style="font-size: 7pt;">
                        {{ $item['durasi'] ?: '-' }}
                    </td>

                    {{-- Status --}}
                    <td class="text-center">
                        @if($item['jam_masuk'] && $item['jam_keluar'])
                            @if($item['terlambat'])
                                <span class="badge-late">Terlambat</span>
                            @else
                                <span class="badge-ontime">Tepat Waktu</span>
                            @endif
                        @elseif($item['jam_masuk'])
                            <span class="badge-missing">Blm Pulang</span>
                        @else
                            <span style="color: #94a3b8; font-size: 7pt;">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px; color: #94a3b8;">
                        Tidak ada catatan presensi pada rentang tanggal ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <div class="ttd-section">
        <table class="ttd-table">
            <tr>
                <td>
                    Mengetahui,<br>
                    <strong>Atasan Langsung / Kepala Sub Bagian</strong>
                    <div class="ttd-space"></div>
                    <div class="ttd-name">............................................................</div>
                    <div class="ttd-nip">NIP. ............................................................</div>
                </td>
                <td>
                    Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                    Pegawai Yang Bersangkutan,
                    <div class="ttd-space"></div>
                    <div class="ttd-name">{{ $pegawai->nama }}</div>
                    <div class="ttd-nip">NIP. {{ $pegawai->nip ?? '-' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer-note">
        Dokumen ini dicetak otomatis melalui Aplikasi Haimob - Dinas Kesehatan Provinsi Jawa Barat pada {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y H:i:s') }} WIB
    </div>

</body>
</html>

