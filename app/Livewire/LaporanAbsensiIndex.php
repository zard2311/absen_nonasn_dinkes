<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
#[Title('Laporan Presensi')]
class LaporanAbsensiIndex extends Component
{
    public string $tab = 'perorangan'; // 'perorangan' | 'lokasi'

    // --- Tab Perorangan ---
    public ?int $selectedPegawaiId = null;
    public string $searchPegawai = '';
    public string $filterLokasiPegawai = '';
    public string $pegawaiDari = '';
    public string $pegawaiSampai = '';

    // --- Tab Lokasi (Admin Only) ---
    public ?int $selectedLokasiId = 1;
    public string $lokasiDari = '';
    public string $lokasiSampai = '';

    public function mount(): void
    {
        $user = auth()->user();
        $isAdmin = ($user && $user->isAdmin());
        $isAdminUptd = ($user && $user->isAdminUptd());

        // Default periode: awal bulan ini s/d hari ini
        $this->pegawaiDari   = date('Y-m-01');
        $this->pegawaiSampai = date('Y-m-d');

        $this->lokasiDari    = date('Y-m-01');
        $this->lokasiSampai  = date('Y-m-d');

        if (!$isAdmin) {
            // Pegawai biasa: kunci hanya ke diri sendiri, sembunyikan tab lokasi
            $this->selectedPegawaiId = $user->id;
            $this->tab = 'perorangan';
        } elseif ($isAdminUptd) {
            // Admin UPTD / RS: Default ke pegawai pertama di lokasinya
            $first = DB::table('pegawai')->where('id_lokasi', $user->id_lokasi)->select('id')->first();
            $this->selectedPegawaiId = $first?->id ?? $user->id;
            $this->selectedLokasiId  = (int)$user->id_lokasi;
        } else {
            // Super Admin: bisa pilih siapapun, default pegawai pertama
            $first = DB::table('pegawai')->select('id')->first();
            if ($first) {
                $this->selectedPegawaiId = $first->id;
            }

            $firstLokasi = DB::table('jenis_lokasi')->select('id')->first();
            if ($firstLokasi) {
                $this->selectedLokasiId = $firstLokasi->id;
            }
        }
    }

    public function setTab(string $name): void
    {
        $user = auth()->user();
        $isAdmin = ($user && $user->isAdmin());

        // Pegawai biasa tidak boleh ganti ke tab lokasi
        if (!$isAdmin && $name !== 'perorangan') return;

        $this->tab = $name;
    }

    public function selectPegawai(int $id): void
    {
        $user = auth()->user();
        $isAdmin = ($user && $user->isAdmin());

        // Pegawai biasa tidak boleh memilih pegawai lain
        if (!$isAdmin) return;

        if ($user->isAdminUptd()) {
            $valid = DB::table('pegawai')->where('id', $id)->where('id_lokasi', $user->id_lokasi)->exists();
            if (!$valid) return;
        }

        $this->selectedPegawaiId = $id;
        $this->searchPegawai = '';
    }

    public function setPeriodePegawai(string $type): void
    {
        if ($type === 'today') {
            $this->pegawaiDari = date('Y-m-d');
            $this->pegawaiSampai = date('Y-m-d');
        } elseif ($type === 'week') {
            $this->pegawaiDari = date('Y-m-d', strtotime('-6 days'));
            $this->pegawaiSampai = date('Y-m-d');
        } elseif ($type === 'month') {
            $this->pegawaiDari = date('Y-m-01');
            $this->pegawaiSampai = date('Y-m-d');
        } elseif ($type === 'last_month') {
            $this->pegawaiDari = date('Y-m-d', strtotime('first day of last month'));
            $this->pegawaiSampai = date('Y-m-d', strtotime('last day of last month'));
        }
    }

    public function setPeriodeLokasi(string $type): void
    {
        if ($type === 'today') {
            $this->lokasiDari = date('Y-m-d');
            $this->lokasiSampai = date('Y-m-d');
        } elseif ($type === 'week') {
            $this->lokasiDari = date('Y-m-d', strtotime('-6 days'));
            $this->lokasiSampai = date('Y-m-d');
        } elseif ($type === 'month') {
            $this->lokasiDari = date('Y-m-01');
            $this->lokasiSampai = date('Y-m-d');
        } elseif ($type === 'last_month') {
            $this->lokasiDari = date('Y-m-d', strtotime('first day of last month'));
            $this->lokasiSampai = date('Y-m-d', strtotime('last day of last month'));
        }
    }

    public function render()
    {
        $user = auth()->user();
        $isAdmin = ($user && $user->isAdmin());
        $isSuperAdmin = ($user && $user->isSuperAdmin());
        $isAdminUptd = ($user && $user->isAdminUptd());
        $userLokasiNama = $user?->lokasi?->jenis_lokasi ?? 'UPTD / RS';

        // Pegawai biasa selalu dikunci ke ID sendiri
        $effectivePegawaiId = $isAdmin ? $this->selectedPegawaiId : $user->id;

        // 1. Autocomplete pencarian pegawai (Admin only)
        $pegawaiCandidates = [];
        if ($isAdmin && strlen($this->searchPegawai) >= 2) {
            $candQ = DB::table('pegawai')
                ->where(function ($q) {
                    $q->where('nama', 'like', '%' . $this->searchPegawai . '%')
                      ->orWhere('nip', 'like', '%' . $this->searchPegawai . '%')
                      ->orWhere('nik', 'like', '%' . $this->searchPegawai . '%');
                });

            if ($isAdminUptd) {
                // Admin UPTD hanya mencari staf di lokasinya sendiri
                $candQ->where('id_lokasi', $user->id_lokasi);
            } elseif ($isSuperAdmin && $this->filterLokasiPegawai !== '' && $this->filterLokasiPegawai !== null) {
                $candQ->where('id_lokasi', $this->filterLokasiPegawai);
            }

            $pegawaiCandidates = $candQ
                ->select('id', 'nama', 'nip')
                ->take(10)
                ->get();
        }

        // Ambil info pegawai terpilih
        $selectedPegawai = null;
        $previewPegawaiAbsen = [];
        $statsPegawai = [
            'total_masuk' => 0,
            'total_keluar'=> 0,
        ];

        if ($effectivePegawaiId) {
            $selectedPegawai = DB::table('pegawai')
                ->leftJoin('jenis_lokasi', 'pegawai.id_lokasi', '=', 'jenis_lokasi.id')
                ->leftJoin('jenis_unitkerja', 'pegawai.ruangan', '=', 'jenis_unitkerja.id')
                ->leftJoin('jenis_jabatan', 'pegawai.jabatan', '=', 'jenis_jabatan.id')
                ->where('pegawai.id', $effectivePegawaiId)
                ->select(
                    'pegawai.*',
                    'jenis_lokasi.jenis_lokasi as nama_lokasi',
                    'jenis_unitkerja.jenis_unitkerja as nama_unitkerja',
                    'jenis_jabatan.jenis_jabatan as nama_jabatan'
                )
                ->first();

            if ($selectedPegawai) {
                $previewPegawaiAbsen = DB::table('pegawai_absen')
                    ->where('id_pegawai', $effectivePegawaiId)
                    ->whereBetween('tanggal', [$this->pegawaiDari, $this->pegawaiSampai])
                    ->orderBy('tanggal', 'desc')
                    ->orderBy('jam', 'desc')
                    ->take(30)
                    ->get();

                // Hanya presensi WFO/WFH sah atau P.Dinas yang TELAH DISETUJUI Admin yang dihitung hadir
                $validFilter = function($q) {
                    $q->where('jnsAbsen', '!=', 3)
                      ->orWhere('status_validasi', 'disetujui');
                };

                $pegawaiStatRow = DB::table('pegawai_absen')
                    ->where('id_pegawai', $effectivePegawaiId)
                    ->whereBetween('tanggal', [$this->pegawaiDari, $this->pegawaiSampai])
                    ->where($validFilter)
                    ->selectRaw("
                        SUM(CASE WHEN jenis = 'masuk' THEN 1 ELSE 0 END) as total_masuk,
                        SUM(CASE WHEN jenis = 'keluar' THEN 1 ELSE 0 END) as total_keluar
                    ")->first();
                $statsPegawai['total_masuk'] = (int)($pegawaiStatRow->total_masuk ?? 0);
                $statsPegawai['total_keluar'] = (int)($pegawaiStatRow->total_keluar ?? 0);
            }
        }

        // 2. Data Lokasi (Admin only)
        $lokasiList = [];
        $selectedLokasi = null;
        $statsLokasi = ['total_pegawai' => 0, 'total_masuk' => 0, 'total_keluar' => 0];
        $previewLokasiList = [];

        if ($isAdmin) {
            if ($isAdminUptd) {
                // Admin UPTD dikunci ke lokasinya sendiri
                $lokasiList = DB::table('jenis_lokasi')->where('id', $user->id_lokasi)->get();
                $this->selectedLokasiId = (int)$user->id_lokasi;
            } else {
                $lokasiList = Cache::remember('jenis_lokasi_all', 300, fn () => DB::table('jenis_lokasi')->select('id', 'jenis_lokasi')->orderBy('jenis_lokasi', 'asc')->get());
            }

            if ($this->selectedLokasiId) {
                $selectedLokasi = DB::table('jenis_lokasi')->where('id', $this->selectedLokasiId)->first();
                if ($selectedLokasi) {
                    $statsLokasi['total_pegawai'] = DB::table('pegawai')
                        ->where('id_lokasi', $this->selectedLokasiId)->count();

                    $lokasiStatRow = DB::table('pegawai_absen')
                        ->whereBetween('tanggal', [$this->lokasiDari, $this->lokasiSampai])
                        ->where('id_lokasi', $this->selectedLokasiId)
                        ->where($validFilter)
                        ->selectRaw("
                            SUM(CASE WHEN jenis = 'masuk' THEN 1 ELSE 0 END) as total_masuk,
                            SUM(CASE WHEN jenis = 'keluar' THEN 1 ELSE 0 END) as total_keluar
                        ")->first();
                    $statsLokasi['total_masuk'] = (int)($lokasiStatRow->total_masuk ?? 0);
                    $statsLokasi['total_keluar'] = (int)($lokasiStatRow->total_keluar ?? 0);

                    $previewLokasiList = DB::table('pegawai')
                        ->leftJoin('jenis_unitkerja', 'pegawai.ruangan', '=', 'jenis_unitkerja.id')
                        ->where('pegawai.id_lokasi', $this->selectedLokasiId)
                        ->select('pegawai.*', 'jenis_unitkerja.jenis_unitkerja as nama_unitkerja')
                        ->orderBy('pegawai.nama', 'asc')
                        ->take(15)
                        ->get();
                }
            }
        }

        // URL Cetak PDF
        $urlPdfPegawai = route('laporan-absensi.pdf.pegawai', [
            'id_pegawai' => $effectivePegawaiId,
            'dari'       => $this->pegawaiDari,
            'sampai'     => $this->pegawaiSampai,
        ]);

        $urlPdfLokasi = $isAdmin ? route('laporan-absensi.pdf.lokasi', [
            'id_lokasi' => $this->selectedLokasiId,
            'dari'      => $this->lokasiDari,
            'sampai'    => $this->lokasiSampai,
        ]) : '#';

        return view('livewire.laporan-absensi-index', [
            'tab'                 => $this->tab,
            'isAdmin'             => $isAdmin,
            'isSuperAdmin'        => $isSuperAdmin,
            'isAdminUptd'         => $isAdminUptd,
            'userLokasiNama'      => $userLokasiNama,
            'pegawaiCandidates'   => $pegawaiCandidates,
            'selectedPegawai'     => $selectedPegawai,
            'previewPegawaiAbsen' => $previewPegawaiAbsen,
            'statsPegawai'        => $statsPegawai,
            'lokasiList'          => $lokasiList,
            'selectedLokasi'      => $selectedLokasi,
            'statsLokasi'         => $statsLokasi,
            'previewLokasiList'   => $previewLokasiList,
            'urlPdfPegawai'       => $urlPdfPegawai,
            'urlPdfLokasi'        => $urlPdfLokasi,
        ]);
    }
}
