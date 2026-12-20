<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Rekap Presensi Lokasi - {{ $lokasi->jenis_lokasi }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 8pt;
            color: #1e293b;
            background: #fff;
            padding: 16px 20px;
        }

        /* Kop Header Surat */
        .kop {
            width: 100%;
            border-bottom: 2.5px solid #0f766e;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .kop table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop td {
            vertical-align: middle;
        }
        .kop .logo-cell {
            width: 65px;
            text-align: center;
        }
        .kop .logo-cell img {
            height: 52px;
        }
        .kop .text-cell {
            text-align: center;
            padding-right: 35px;
        }
        .kop .pemerintah {
            font-size: 10.5pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop .dinas {
            font-size: 12.5pt;
            font-weight: 800;
            color: #0f766e;
            text-transform: uppercase;
            margin-top: 1px;
            letter-spacing: 0.5px;
        }
        .kop .sub {
            font-size: 7pt;
            color: #64748b;
            margin-top: 2px;
        }

        /* Judul Laporan */
        .title-block {
            text-align: center;
            margin-bottom: 10px;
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

        /* Meta Box */
        .meta-box {
            width: 100%;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-radius: 4px;
            padding: 6px 12px;
            margin-bottom: 12px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td {
            font-size: 7.5pt;
            padding: 2px 4px;
        }
        .meta-table .label {
            font-weight: bold;
            color: #475569;
            width: 105px;
        }
        .meta-table .colon {
            width: 8px;
            color: #64748b;
        }
        .meta-table .val {
            color: #0f172a;
            font-weight: 600;
        }

        /* KPI Stat Cards (Landscape) */
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .kpi-table td {
            width: 33.33%;
            padding: 6px 10px;
            text-align: center;
            border: 1px solid #e2e8f0;
            background-color: #f1f5f9;
        }
        .kpi-table td.pegawai {
            background-color: #f0fdfa;
            border-color: #99f6e4;
        }
        .kpi-table td.masuk {
            background-color: #ecfdf5;
            border-color: #a7f3d0;
        }
        .kpi-table td.keluar {
            background-color: #eff6ff;
            border-color: #bfdbfe;
        }
        .kpi-num {
            font-size: 13pt;
            font-weight: bold;
            display: block;
        }
        .kpi-num.t-pegawai { color: #0d9488; }
        .kpi-num.t-masuk { color: #059669; }
        .kpi-num.t-keluar { color: #2563eb; }
        .kpi-desc {
            font-size: 7pt;
            color: #64748b;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 1px;
        }

        /* Table Rekap */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.data-table thead th {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 7pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 6px 6px;
            border: 1px solid #0d9488;
            text-align: center;
        }
        table.data-table tbody td {
            font-size: 7.2pt;
            padding: 4.5px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: 'Courier New', monospace; }
        .font-bold { font-weight: bold; }

        /* Tanda Tangan */
        .ttd-section {
            width: 100%;
            margin-top: 16px;
            page-break-inside: avoid;
        }
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ttd-table td {
            text-align: center;
            vertical-align: top;
            font-size: 7.5pt;
            padding: 0 30px;
        }
        .ttd-space {
            height: 48px;
        }
        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
        }
        .ttd-nip {
            color: #64748b;
            font-size: 7pt;
            margin-top: 1px;
        }

        /* Footer */
        .footer-note {
            margin-top: 12px;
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
        <div class="title">Laporan Rekapitulasi Presensi Pegawai Per Lokasi Kerja</div>
        <div class="subtitle">HAIMOB &bull; Periode: {{ \Carbon\Carbon::parse($dari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y') }}</div>
    </div>

    <!-- META LOKASI -->
    <div class="meta-box">
        <table class="meta-table">
            <tr>
                <td class="label">Tempat / Lokasi Kerja</td>
                <td class="colon">:</td>
                <td class="val" style="font-size: 8.5pt; color: #0f766e;">{{ $lokasi->jenis_lokasi }}</td>
                <td class="label">Rentang Periode</td>
                <td class="colon">:</td>
                <td class="val">{{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="label">Sistem / Aplikasi</td>
                <td class="colon">:</td>
                <td class="val">Haimob Dinas Kesehatan Provinsi Jawa Barat</td>
                <td class="label">Tanggal Cetak</td>
                <td class="colon">:</td>
                <td class="val">{{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <!-- KPI STATS -->
    <table class="kpi-table">
        <tr>
            <td class="pegawai">
                <span class="kpi-num t-pegawai">{{ number_format($totalPegawaiLokasi) }}</span>
                <span class="kpi-desc">Total Pegawai Terdata</span>
            </td>
            <td class="masuk">
                <span class="kpi-num t-masuk">{{ number_format($totalSemuaHadir) }}</span>
                <span class="kpi-desc">Total Kehadiran (Masuk)</span>
            </td>
            <td class="keluar">
                <span class="kpi-num t-keluar">{{ number_format($totalSemuaPulang) }}</span>
                <span class="kpi-desc">Total Presensi Pulang</span>
            </td>
        </tr>
    </table>

    <!-- DATA REKAP PER PEGAWAI -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 120px;">NIP / ID</th>
                <th>Nama Pegawai</th>
                <th style="width: 140px;">Jabatan</th>
                <th style="width: 130px;">Unit Kerja</th>
                <th style="width: 65px;">Jml Masuk</th>
                <th style="width: 65px;">Jml Pulang</th>
                <th style="width: 75px;">Lengkap</th>
                <th style="width: 85px;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
            @endphp
            @forelse($rekapPerPegawai as $item)
                @php
                    $p = $item['pegawai'];
                    $lengkap = min($item['total_masuk'], $item['total_keluar']);
                @endphp
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td class="font-mono text-center">{{ $p->nip ?: '-' }}</td>
                    <td class="font-bold">{{ $p->nama }}</td>
                    <td>{{ $p->nama_jabatan ?: '-' }}</td>
                    <td>{{ $p->nama_unitkerja ?: '-' }}</td>
                    <td class="text-center font-mono font-bold" style="color: #0d9488;">
                        {{ $item['total_masuk'] }}
                    </td>
                    <td class="text-center font-mono font-bold" style="color: #2563eb;">
                        {{ $item['total_keluar'] }}
                    </td>
                    <td class="text-center font-mono">
                        {{ $lengkap }}
                    </td>
                    <td class="text-center" style="font-size: 6.8pt;">
                        @if($item['total_masuk'] > 0)
                            <span style="color: #059669; font-weight: bold;">Aktif Hadir</span>
                        @else
                            <span style="color: #94a3b8;">Belum Hadir</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px; color: #94a3b8;">
                        Tidak ada pegawai yang tercatat pada lokasi kerja ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <div class="ttd-section">
        <table class="ttd-table">
            <tr>
                <td style="width: 50%;">
                    Mengetahui,<br>
                    <strong>Kepala Dinas Kesehatan Provinsi Jawa Barat / Pimpinan Unit</strong>
                    <div class="ttd-space"></div>
                    <div class="ttd-name">............................................................</div>
                    <div class="ttd-nip">NIP. ............................................................</div>
                </td>
                <td style="width: 50%;">
                    Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                    <strong>Koordinator / Pengelola Kepegawaian Lokasi</strong>
                    <div class="ttd-space"></div>
                    <div class="ttd-name">............................................................</div>
                    <div class="ttd-nip">NIP. ............................................................</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer-note">
        Laporan ini dicetak resmi dari Aplikasi Haimob - Dinas Kesehatan Provinsi Jawa Barat pada {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y H:i:s') }} WIB
    </div>

</body>
</html>

