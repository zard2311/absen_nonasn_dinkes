<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\KegiatanPegawai;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.app')]
#[Title('Laporan Kegiatan')]
class KegiatanIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterTanggalDari = '';
    public string $filterTanggalSampai = '';
    public string $filterVerif = '';
    public ?int $filterPegawaiId = null;
    public string $filterLokasi = '';

    protected $queryString = [
        'search'              => ['except' => ''],
        'filterTanggalDari'   => ['except' => ''],
        'filterTanggalSampai' => ['except' => ''],
        'filterVerif'         => ['except' => ''],
        'filterPegawaiId'     => ['except' => null],
        'filterLokasi'        => ['except' => ''],
    ];

    /**
     * Set default tanggal: bulan ini untuk admin agar query tidak full scan.
     */
    public function mount(): void
    {
        $user = auth()->user();
        $isAdmin = ($user && $user->isAdmin());

        if ($isAdmin && !$this->filterTanggalDari && !$this->filterTanggalSampai) {
            $this->filterTanggalDari  = now()->startOfMonth()->format('Y-m-d');
            $this->filterTanggalSampai = now()->endOfMonth()->format('Y-m-d');
        }
    }

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterTanggalDari(): void { $this->resetPage(); }
    public function updatingFilterTanggalSampai(): void { $this->resetPage(); }
    public function updatingFilterVerif(): void { $this->resetPage(); }
    public function updatingFilterPegawaiId(): void { $this->resetPage(); }
    public function updatingFilterLokasi(): void { $this->resetPage(); }

    public function resetFilter(): void
    {
        $user = auth()->user();
        $isAdmin = ($user && $user->isAdmin());

        $this->reset(['search', 'filterVerif', 'filterPegawaiId', 'filterLokasi']);

        // Admin kembali ke default bulan ini
        if ($isAdmin) {
            $this->filterTanggalDari  = now()->startOfMonth()->format('Y-m-d');
            $this->filterTanggalSampai = now()->endOfMonth()->format('Y-m-d');
        } else {
            $this->filterTanggalDari  = '';
            $this->filterTanggalSampai = '';
        }

        $this->resetPage();
    }

    public function verifikasi(int $id): void
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return;
        }

        $q = KegiatanPegawai::where('id', $id);
        if ($user->isAdminUptd()) {
            $q->whereHas('pegawai', fn($p) => $p->where('id_lokasi', $user->id_lokasi));
        }

        $updated = $q->update(['verif' => 1]);
        if ($updated) {
            session()->flash('success', 'Kegiatan berhasil diverifikasi.');
        }
    }

    public function batalVerifikasi(int $id): void
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return;
        }

        $q = KegiatanPegawai::where('id', $id);
        if ($user->isAdminUptd()) {
            $q->whereHas('pegawai', fn($p) => $p->where('id_lokasi', $user->id_lokasi));
        }

        $updated = $q->update(['verif' => 0]);
        if ($updated) {
            session()->flash('success', 'Verifikasi dibatalkan.');
        }
    }

    public function verifikasiSemua(): void
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return;
        }

        $isAdminUptd  = $user->isAdminUptd();
        $isSuperAdmin = $user->isSuperAdmin();

        $q = DB::table('kegiatan_pegawai')
            ->join('pegawai', 'kegiatan_pegawai.id_user', '=', 'pegawai.id')
            ->where('kegiatan_pegawai.verif', 0);

        if ($isAdminUptd) {
            $q->where('pegawai.id_lokasi', $user->id_lokasi);
        } elseif ($isSuperAdmin && $this->filterLokasi !== '' && $this->filterLokasi !== null) {
            $q->where('pegawai.id_lokasi', $this->filterLokasi);
        }

        if ($this->filterPegawaiId) {
            $q->where('kegiatan_pegawai.id_user', $this->filterPegawaiId);
        }
        if ($this->filterTanggalDari) {
            $q->whereDate('kegiatan_pegawai.tanggal', '>=', $this->filterTanggalDari);
        }
        if ($this->filterTanggalSampai) {
            $q->whereDate('kegiatan_pegawai.tanggal', '<=', $this->filterTanggalSampai);
        }
        if ($this->search) {
            $search = $this->search;
            $q->where(function ($sub) use ($search) {
                $sub->where('pegawai.nama', 'like', '%' . $search . '%')
                    ->orWhere('pegawai.nip', 'like', '%' . $search . '%')
                    ->orWhere('kegiatan_pegawai.kegiatan', 'like', '%' . $search . '%')
                    ->orWhere('kegiatan_pegawai.tempat', 'like', '%' . $search . '%');
            });
        }

        $updated = $q->update(['kegiatan_pegawai.verif' => 1]);
        if ($updated > 0) {
            session()->flash('success', "{$updated} kegiatan pending berhasil diverifikasi sekaligus.");
        } else {
            session()->flash('success', 'Tidak ada kegiatan pending yang perlu diverifikasi.');
        }
    }

    public function render()
    {
        $user = auth()->user();
        $isAdmin = ($user && $user->isAdmin());
        $isSuperAdmin = ($user && $user->isSuperAdmin());
        $isAdminUptd = ($user && $user->isAdminUptd());
        $userLokasiNama = $user?->lokasi?->jenis_lokasi ?? 'UPTD / RS';

        // Pegawai biasa dikunci ke ID sendiri
        $effectiveUserId = $isAdmin ? $this->filterPegawaiId : $user->id;

        // ----------------------------------------------------------------
        // Query utama: select kolom spesifik, urutan tanggal & jam ASC
        // ----------------------------------------------------------------
        $query = KegiatanPegawai::query()
            ->join('pegawai', 'kegiatan_pegawai.id_user', '=', 'pegawai.id')
            ->select(
                'kegiatan_pegawai.id',
                'kegiatan_pegawai.id_user',
                'kegiatan_pegawai.tanggal',
                'kegiatan_pegawai.jam_mulai',
                'kegiatan_pegawai.jam_selesai',
                'kegiatan_pegawai.kegiatan',
                'kegiatan_pegawai.tempat',
                'kegiatan_pegawai.verif',
                'kegiatan_pegawai.nama_disave',
                'kegiatan_pegawai.awal_daftar',
                'pegawai.nama',
                'pegawai.nip'
            );

        // Isolasi data: jika Admin UPTD / RS, kunci query hanya ke staf lokasinya sendiri
        if ($isAdminUptd) {
            $query->where('pegawai.id_lokasi', $user->id_lokasi);
        }

        // Filter Lokasi (Super Admin only)
        if ($isSuperAdmin && $this->filterLokasi !== '' && $this->filterLokasi !== null) {
            $query->where('pegawai.id_lokasi', $this->filterLokasi);
        }

        $query->when($effectiveUserId, fn($q) => $q->where('kegiatan_pegawai.id_user', $effectiveUserId))
            ->when($this->filterTanggalDari,   fn($q) => $q->whereDate('kegiatan_pegawai.tanggal', '>=', $this->filterTanggalDari))
            ->when($this->filterTanggalSampai, fn($q) => $q->whereDate('kegiatan_pegawai.tanggal', '<=', $this->filterTanggalSampai))
            ->when($this->search, function ($q) {
                $search = $this->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('pegawai.nama', 'like', '%' . $search . '%')
                        ->orWhere('pegawai.nip', 'like', '%' . $search . '%')
                        ->orWhere('kegiatan_pegawai.kegiatan', 'like', '%' . $search . '%')
                        ->orWhere('kegiatan_pegawai.tempat', 'like', '%' . $search . '%');
                });
            })
            ->when($this->filterVerif !== '', fn($q) => $q->where('kegiatan_pegawai.verif', $this->filterVerif))
            ->orderBy('kegiatan_pegawai.tanggal', 'asc')
            ->orderBy('kegiatan_pegawai.jam_mulai', 'asc')
            ->orderBy('kegiatan_pegawai.id', 'asc');

        $kegiatan = $query->paginate(20);

        // ----------------------------------------------------------------
        // Statistik
        // ----------------------------------------------------------------
        $totalKegiatan = 0;
        $totalVerif    = 0;
        $totalPending  = 0;

        if ($effectiveUserId) {
            $stats = DB::table('kegiatan_pegawai')
                ->where('id_user', $effectiveUserId)
                ->selectRaw('COUNT(*) as total, SUM(verif=1) as verif_count, SUM(verif=0) as pending_count')
                ->first();
            $totalKegiatan = (int)($stats->total        ?? 0);
            $totalVerif    = (int)($stats->verif_count  ?? 0);
            $totalPending  = (int)($stats->pending_count ?? 0);
        } elseif ($isAdmin) {
            $baseQ = DB::table('kegiatan_pegawai')
                ->join('pegawai', 'kegiatan_pegawai.id_user', '=', 'pegawai.id');

            if ($isAdminUptd) {
                $baseQ->where('pegawai.id_lokasi', $user->id_lokasi);
            } elseif ($isSuperAdmin && $this->filterLokasi !== '' && $this->filterLokasi !== null) {
                $baseQ->where('pegawai.id_lokasi', $this->filterLokasi);
            }

            if ($this->filterTanggalDari)   $baseQ->whereDate('kegiatan_pegawai.tanggal', '>=', $this->filterTanggalDari);
            if ($this->filterTanggalSampai) $baseQ->whereDate('kegiatan_pegawai.tanggal', '<=', $this->filterTanggalSampai);

            $stats = $baseQ
                ->selectRaw('COUNT(*) as total, SUM(kegiatan_pegawai.verif=1) as verif_count, SUM(kegiatan_pegawai.verif=0) as pending_count')
                ->first();
            $totalKegiatan = (int)($stats->total        ?? 0);
            $totalVerif    = (int)($stats->verif_count  ?? 0);
            $totalPending  = (int)($stats->pending_count ?? 0);
        }

        // ----------------------------------------------------------------
        // Daftar pegawai untuk dropdown admin (di-cache 5 menit per lokasi)
        // ----------------------------------------------------------------
        $listPegawai = [];
        $selectedPegawaiInfo = null;
        if ($isAdmin) {
            $lokasiScope = $isAdminUptd ? $user->id_lokasi : ($this->filterLokasi ?: 'all');
            $listPegawai = Cache::remember('kegiatan_pegawai_list_' . $lokasiScope, 300, function () use ($isAdminUptd, $isSuperAdmin, $user) {
                $pegawaiQ = DB::table('pegawai')->select('id', 'nama', 'nip')->orderBy('nama', 'asc');
                if ($isAdminUptd) {
                    $pegawaiQ->where('id_lokasi', $user->id_lokasi);
                } elseif ($isSuperAdmin && $this->filterLokasi !== '' && $this->filterLokasi !== null) {
                    $pegawaiQ->where('id_lokasi', $this->filterLokasi);
                }
                return $pegawaiQ->get();
            });

            if ($this->filterPegawaiId) {
                $selectedPegawaiInfo = DB::table('pegawai')
                    ->where('id', $this->filterPegawaiId)
                    ->first();
            }
        }

        // Parameter URL untuk export
        $exportParams = http_build_query(array_filter([
            'search'  => $this->search,
            'dari'    => $this->filterTanggalDari,
            'sampai'  => $this->filterTanggalSampai,
            'verif'   => $this->filterVerif,
            'id_user' => $effectiveUserId,
        ]));

        $exportPdfUrl  = route('kegiatan.export.pdf')  . ($exportParams ? '?' . $exportParams : '');
        $exportWordUrl = route('kegiatan.export.word') . ($exportParams ? '?' . $exportParams : '');

        return view('livewire.kegiatan-index', [
            'kegiatan'            => $kegiatan,
            'totalKegiatan'       => $totalKegiatan,
            'totalVerif'          => $totalVerif,
            'totalPending'        => $totalPending,
            'exportPdfUrl'        => $exportPdfUrl,
            'exportWordUrl'       => $exportWordUrl,
            'isAdmin'             => $isAdmin,
            'isSuperAdmin'        => $isSuperAdmin,
            'isAdminUptd'         => $isAdminUptd,
            'userLokasiNama'      => $userLokasiNama,
            'effectiveUserId'     => $effectiveUserId,
            'listPegawai'         => $listPegawai,
            'selectedPegawaiInfo' => $selectedPegawaiInfo,
            'lokasiList'          => $isSuperAdmin
                ? Cache::remember('jenis_lokasi_all', 300, fn () => DB::table('jenis_lokasi')->select('id', 'jenis_lokasi')->orderBy('jenis_lokasi')->get())
                : collect(),
        ]);
    }
}
