<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Kegiatan Pegawai {{ isset($pegawai) && $pegawai ? '- ' . $pegawai->nama : '' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            color: #1e293b;
            background: #fff;
            padding: 18px 24px;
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
            width: 49px;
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
            font-size: 7.5pt;
            color: #64748b;
            margin-top: 2px;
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

        /* Meta Table Pegawai */
        .meta-box {
            width: 100%;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-radius: 4px;
            padding: 7px 10px;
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
            width: 105px;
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

        /* Foto Cell Styling */
        .photo-cell {
            text-align: center;
            vertical-align: middle !important;
            padding: 3px !important;
        }
        .photo-thumb {
            max-width: 60px;
            max-height: 60px;
            border-radius: 3px;
            border: 1px solid #cbd5e1;
            display: block;
            margin: 0 auto;
        }
        .no-photo {
            color: #94a3b8;
            font-size: 6pt;
            font-style: italic;
            display: inline-block;
            line-height: 1.2;
        }

        /* Table Data */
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
            padding: 6px 6px;
            border: 1px solid #0d9488;
            text-align: center;
        }
        table.data-table tbody td {
            font-size: 7.5pt;
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: 'Courier New', monospace; }
        .font-bold { font-weight: bold; }

        .badge-verif {
            background-color: #d1fae5;
            color: #065f46;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 6.5pt;
            font-weight: bold;
            display: inline-block;
        }
        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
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

    <!-- KOP SURAT DINAS -->
    <div class="kop">
        <table width="100%" cellspacing="0" cellpadding="0" style="width: 100%; border-collapse: collapse;">
            <tr>
                <td class="logo-cell" width="65" style="width: 65px; text-align: center; vertical-align: middle;">
                    @if(isset($logoBase64) && $logoBase64)
                        <img src="data:image/png;base64,{{ $logoBase64 }}" width="49" height="52" style="width: 49px; height: 52px;" alt="Logo">
                    @elseif(file_exists(public_path('images/logo.png')))
                        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('images/logo.png'))) }}" width="49" height="52" style="width: 49px; height: 52px;" alt="Logo">
                    @endif
                </td>
                <td class="text-cell" style="text-align: center; vertical-align: middle; padding-right: 35px;">
                    <div class="pemerintah">PEMERINTAH DAERAH PROVINSI JAWA BARAT</div>
                    <div class="dinas">DINAS KESEHATAN</div>
                    <div class="sub">Jl. Pasteur No. 25 Bandung &bull; Website: diskes.jabarprov.go.id &bull; Telp: (022) 4203651</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="title-block">
        @if(isset($pegawai) && $pegawai)
            <div class="title">Laporan Kinerja Kegiatan Harian Pegawai</div>
            <div class="subtitle">HAIMOB &bull; Periode: 
                @if($filterDari && $filterSampai)
                    {{ \Carbon\Carbon::parse($filterDari)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($filterSampai)->translatedFormat('d F Y') }}
                @elseif($filterDari)
                    Mulai {{ \Carbon\Carbon::parse($filterDari)->translatedFormat('d F Y') }}
                @elseif($filterSampai)
                    Sampai {{ \Carbon\Carbon::parse($filterSampai)->translatedFormat('d F Y') }}
                @else
                    Semua Periode
                @endif
            </div>
        @else
            <div class="title">Laporan Rekapitulasi Kegiatan Seluruh Pegawai</div>
            <div class="subtitle">HAIMOB &bull; Dinas Kesehatan Provinsi Jawa Barat</div>
        @endif
    </div>

    <!-- METADATA PEGAWAI (JIKA CETAK PERORANGAN) -->
    @if(isset($pegawai) && $pegawai)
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
                    <td class="label">Tanggal Cetak</td>
                    <td class="colon">:</td>
                    <td class="val">{{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} WIB</td>
                </tr>
            </table>
        </div>
    @else
        <div class="meta-box">
            <table class="meta-table">
                <tr>
                    <td class="label">Tanggal Cetak</td>
                    <td class="colon">:</td>
                    <td class="val">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y H:i') }} WIB</td>
                    <td class="label">Filter Pencarian</td>
                    <td class="colon">:</td>
                    <td class="val">{{ $search ?: 'Semua' }}</td>
                </tr>
                <tr>
                    <td class="label">Periode</td>
                    <td class="colon">:</td>
                    <td class="val">
                        @if($filterDari && $filterSampai)
                            {{ \Carbon\Carbon::parse($filterDari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($filterSampai)->format('d/m/Y') }}
                        @else
                            Semua Tanggal
                        @endif
                    </td>
                    <td class="label">Total Ditampilkan</td>
                    <td class="colon">:</td>
                    <td class="val">{{ $kegiatan->count() }} Kegiatan</td>
                </tr>
            </table>
        </div>
    @endif

    <!-- TABEL DATA KEGIATAN -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 70px;">Tanggal</th>
                @if(!isset($pegawai) || !$pegawai)
                    <th style="width: 120px;">Nama / NIP</th>
                @endif
                <th>Rincian Kegiatan</th>
                <th style="width: 100px;">Tempat</th>
                <th style="width: 75px;">Waktu</th>
                <th style="width: 65px;">Foto</th>
                <th style="width: 65px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kegiatan as $i => $item)
                @php
                    $photoSrc = $item->photoSrc ?? (isset($item->nama_disave) ? \App\Http\Controllers\KegiatanExportController::getThumbnailBase64($item->nama_disave) : null);
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center font-mono">
                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                    </td>
                    @if(!isset($pegawai) || !$pegawai)
                        <td>
                            <strong>{{ $item->nama }}</strong><br>
                            <span style="color:#64748b; font-size:7pt" class="font-mono">{{ $item->nip ?? '-' }}</span>
                        </td>
                    @endif
                    <td>
                        {{ $item->kegiatan }}
                    </td>
                    <td>
                        {{ $item->tempat ?: '-' }}
                    </td>
                    <td class="text-center font-mono" style="font-size: 7.2pt;">
                        @if($item->jam_mulai && $item->jam_selesai)
                            {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="photo-cell">
                        @if($photoSrc)
                            <img src="{{ $photoSrc }}" width="55" class="photo-thumb" alt="Foto">
                        @else
                            <span class="no-photo">Tidak Ada Foto</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($item->verif == 1)
                            <span class="badge-verif">Terverifikasi</span>
                        @else
                            <span class="badge-pending">Pending</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ (isset($pegawai) && $pegawai) ? 7 : 8 }}" class="text-center" style="padding: 24px; color: #94a3b8;">
                        Tidak ada laporan kegiatan yang tercatat pada kriteria filter ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- LEMBAR PENGESAHAN TANDA TANGAN -->
    @php
        $hasAtasan2 = !empty($atasan2Nama) || !empty($atasan2Jabatan);
    @endphp
    <div class="ttd-section">
        <table class="ttd-table">
            @if(isset($pegawai) && $pegawai)
                @if($hasAtasan2)
                    <tr>
                        <td>
                            <br>
                            <strong>{{ !empty($atasanJabatan) ? $atasanJabatan : 'Atasan Langsung / Kepala Sub Bagian' }}</strong>
                            <div class="ttd-space"></div>
                            <div class="ttd-name">{{ !empty($atasanNama) ? $atasanNama : '............................................................' }}</div>
                            <div class="ttd-nip">NIP. {{ !empty($atasanNip) ? $atasanNip : '............................................................' }}</div>
                        </td>
                        <td>
                            Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                            Pegawai Yang Bersangkutan,
                            <div class="ttd-space"></div>
                            <div class="ttd-name">{{ $pegawai->nama }}</div>
                            <div class="ttd-nip">NIP. {{ $pegawai->nip ?? '-' }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="width: 100%; padding-top: 22px; text-align: center;">
                            Mengetahui,<br>
                            <strong>{{ !empty($atasan2Jabatan) ? $atasan2Jabatan : 'Kepala Dinas Kesehatan Provinsi Jawa Barat' }}</strong>
                            <div class="ttd-space"></div>
                            <div class="ttd-name">{{ !empty($atasan2Nama) ? $atasan2Nama : '............................................................' }}</div>
                            <div class="ttd-nip">NIP. {{ !empty($atasan2Nip) ? $atasan2Nip : '............................................................' }}</div>
                        </td>
                    </tr>
                @else
                    <tr>
                        <td>
                            Mengetahui,<br>
                            <strong>{{ !empty($atasanJabatan) ? $atasanJabatan : 'Atasan Langsung / Kepala Sub Bagian' }}</strong>
                            <div class="ttd-space"></div>
                            <div class="ttd-name">{{ !empty($atasanNama) ? $atasanNama : '............................................................' }}</div>
                            <div class="ttd-nip">NIP. {{ !empty($atasanNip) ? $atasanNip : '............................................................' }}</div>
                        </td>
                        <td>
                            Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                            Pegawai Yang Bersangkutan,
                            <div class="ttd-space"></div>
                            <div class="ttd-name">{{ $pegawai->nama }}</div>
                            <div class="ttd-nip">NIP. {{ $pegawai->nip ?? '-' }}</div>
                        </td>
                    </tr>
                @endif
            @else
                <tr>
                    @if($hasAtasan2)
                        <td style="width: 50%;">
                            Mengetahui,<br>
                            <strong>{{ !empty($atasan2Jabatan) ? $atasan2Jabatan : 'Kepala Dinas Kesehatan Provinsi Jawa Barat' }}</strong>
                            <div class="ttd-space"></div>
                            <div class="ttd-name">{{ !empty($atasan2Nama) ? $atasan2Nama : '............................................................' }}</div>
                            <div class="ttd-nip">NIP. {{ !empty($atasan2Nip) ? $atasan2Nip : '............................................................' }}</div>
                        </td>
                    @else
                        <td style="width: 50%;"></td>
                    @endif
                    <td style="width: 50%;">
                        Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                        <strong>{{ !empty($atasanJabatan) ? $atasanJabatan : 'Kepala Dinas Kesehatan Provinsi Jawa Barat' }}</strong>
                        <div class="ttd-space"></div>
                        <div class="ttd-name">{{ !empty($atasanNama) ? $atasanNama : '............................................................' }}</div>
                        <div class="ttd-nip">NIP. {{ !empty($atasanNip) ? $atasanNip : '............................................................' }}</div>
                    </td>
                </tr>
            @endif
        </table>
    </div>

    <div class="footer-note">
        Laporan ini dicetak resmi melalui Aplikasi Haimob - Dinas Kesehatan Provinsi Jawa Barat pada {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y H:i:s') }} WIB
    </div>

</body>
</html>
