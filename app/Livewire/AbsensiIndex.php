<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\PegawaiAbsen;
use App\Models\JenisAbsen;
use App\Models\JenisJamKerja;
use App\Models\PengajuanIzin;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.app')]
#[Title('Presensi Pegawai')]
class AbsensiIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $startDate = '';
    public $endDate = '';
    public $filterJenis = '';           // Status: masuk / keluar
    public $filterJenisAbsen = '';      // Jenis Absen: 1 (WFO), 2 (WFH), 3 (P.Dinas)
    public $filterShift = '';           // Jenis Shift: Normal, Shift 1, Shift 2, Shift 3, dll.
    public $filterValidasiDinas = '';   // Status Validasi Dinas: '', 'menunggu', 'disetujui', 'ditolak'
    public $filterLokasi = '';          // Filter Lokasi (Super Admin only)

    protected $queryString = [
        'search'              => ['except' => ''],
        'startDate'           => ['except' => ''],
        'endDate'             => ['except' => ''],
        'filterJenis'         => ['except' => ''],
        'filterJenisAbsen'    => ['except' => ''],
        'filterShift'         => ['except' => ''],
        'filterValidasiDinas' => ['except' => ''],
        'filterLokasi'        => ['except' => ''],
    ];

    public function mount()
    {
        if (!$this->startDate) {
            $this->startDate = date('Y-m-d');
        }
        if (!$this->endDate) {
            $this->endDate = date('Y-m-d');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStartDate()
    {
        $this->resetPage();
    }

    public function updatingEndDate()
    {
        $this->resetPage();
    }

    public function updatingFilterJenis()
    {
        $this->resetPage();
    }

    public function updatingFilterJenisAbsen()
    {
        $this->resetPage();
    }

    public function updatingFilterShift()
    {
        $this->resetPage();
    }

    public function updatingFilterValidasiDinas()
    {
        $this->resetPage();
    }

    public function updatingFilterLokasi()
    {
        $this->resetPage();
    }

    public function showPendingDinas(): void
    {
        $this->filterValidasiDinas = 'menunggu';
        $this->filterJenisAbsen = '3';
        $this->startDate = date('Y-m-d', strtotime('-30 days'));
        $this->endDate = date('Y-m-d');
        $this->resetPage();
    }

    public function setQuickDate($period)
    {
        if ($period === 'today') {
            $this->startDate = date('Y-m-d');
            $this->endDate = date('Y-m-d');
        } elseif ($period === 'week') {
            $this->startDate = date('Y-m-d', strtotime('-6 days'));
            $this->endDate = date('Y-m-d');
        } elseif ($period === 'month') {
            $this->startDate = date('Y-m-01');
            $this->endDate = date('Y-m-t');
        }
        $this->resetPage();
    }

    public function resetFilter()
    {
        $this->reset(['search', 'filterJenis', 'filterJenisAbsen', 'filterShift', 'filterValidasiDinas', 'filterLokasi']);
        $this->startDate = date('Y-m-d');
        $this->endDate = date('Y-m-d');
        $this->resetPage();
    }

    public function validasiDinas(int $id): void
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            session()->flash('error', 'Hanya Admin yang berwenang memvalidasi presensi perjalanan dinas.');
            return;
        }

        $absen = PegawaiAbsen::find($id);
        if (!$absen) {
            session()->flash('error', 'Data presensi tidak ditemukan.');
            return;
        }

        if ($user->isAdminUptd() && $absen->id_lokasi != $user->id_lokasi) {
            session()->flash('error', 'Akses ditolak. Anda hanya berwenang memvalidasi presensi staf di lokasi Anda.');
            return;
        }

        $absen->status_validasi = 'disetujui';
        $absen->catatan_validasi = null;
        $absen->validated_by = $user->id;
        $absen->validated_at = now();
        $absen->save();

        session()->flash('success', "Presensi Dinas Luar an. {$absen->nama} berhasil divalidasi / disetujui.");
    }

    public function tolakDinas(int $id, string $alasan = ''): void
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            session()->flash('error', 'Hanya Admin yang berwenang menolak presensi perjalanan dinas.');
            return;
        }

        $absen = PegawaiAbsen::find($id);
        if (!$absen) {
            session()->flash('error', 'Data presensi tidak ditemukan.');
            return;
        }

        if ($user->isAdminUptd() && $absen->id_lokasi != $user->id_lokasi) {
            session()->flash('error', 'Akses ditolak. Anda hanya berwenang memvalidasi presensi staf di lokasi Anda.');
            return;
        }

        $absen->status_validasi = 'ditolak';
        $absen->catatan_validasi = $alasan ?: 'Tidak sesuai ketentuan penugasan dinas luar';
        $absen->validated_by = $user->id;
        $absen->validated_at = now();
        $absen->save();

        session()->flash('success', "Presensi Dinas Luar an. {$absen->nama} telah ditolak.");
    }

    public function batalValidasiDinas(int $id): void
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return;
        }

        $absen = PegawaiAbsen::find($id);
        if (!$absen) {
            return;
        }

        if ($user->isAdminUptd() && $absen->id_lokasi != $user->id_lokasi) {
            return;
        }

        $absen->status_validasi = 'menunggu';
        $absen->catatan_validasi = null;
        $absen->validated_by = null;
        $absen->validated_at = null;
        $absen->save();

        session()->flash('success', "Status validasi presensi dinas an. {$absen->nama} dikembalikan ke Menunggu.");
    }

    public function render()
    {
        $user = auth()->user();
        $isAdminUptd = ($user && $user->isAdminUptd());
        $isSuperAdmin = ($user && $user->isSuperAdmin());
        $userLokasiNama = $user?->lokasi?->jenis_lokasi ?? 'UPTD / RS';

        $query = PegawaiAbsen::with(['pegawai', 'jenisAbsen', 'jamKerja'])
            ->whereBetween('tanggal', [$this->startDate, $this->endDate]);

        // Isolasi data: jika Admin UPTD / RS, hanya bisa melihat presensi di lokasinya sendiri
        if ($isAdminUptd) {
            $query->where('id_lokasi', $user->id_lokasi);
        }

        // Filter Lokasi (Super Admin only)
        if ($isSuperAdmin && $this->filterLokasi !== '' && $this->filterLokasi !== null) {
            $query->where('id_lokasi', $this->filterLokasi);
        }

        if ($this->search) {
            $query->where(function($q) {
                $q->whereHas('pegawai', function($sub) {
                    $sub->where('nama', 'like', '%'.$this->search.'%')
                        ->orWhere('nip', 'like', '%'.$this->search.'%');
                })->orWhere('nama', 'like', '%'.$this->search.'%');
            });
        }

        // Filter Status (Masuk / Keluar)
        if ($this->filterJenis) {
            $query->where('jenis', $this->filterJenis);
        }

        // Filter Jenis Absen (WFO, WFH, P.Dinas)
        if ($this->filterJenisAbsen !== '' && $this->filterJenisAbsen !== null) {
            $query->where('jnsAbsen', $this->filterJenisAbsen);
        }

        // Filter Jenis Shift
        if ($this->filterShift !== '' && $this->filterShift !== null) {
            $shiftVal = $this->filterShift;
            $query->where(function($q) use ($shiftVal) {
                // Cocokkan via id_jam_kerja
                $q->whereIn('id_jam_kerja', function($sub) use ($shiftVal) {
                    $sub->select('id')->from('jenis_jam_kerja')
                        ->where('jam_kerja', 'like', "%{$shiftVal}%")
                        ->orWhere('shift', $shiftVal);
                })
                // Atau cocokkan via jnsShift (sebagai ID tabel atau shift number)
                ->orWhereIn('jnsShift', function($sub) use ($shiftVal) {
                    $sub->select('id')->from('jenis_jam_kerja')
                        ->where('jam_kerja', 'like', "%{$shiftVal}%")
                        ->orWhere('shift', $shiftVal);
                })
                ->orWhere('jnsShift', $shiftVal);

                // Jika memilih Normal, sertakan jnsShift = 1 atau id_jam_kerja = 1
                if (stripos($shiftVal, 'normal') !== false || $shiftVal === '1') {
                    $q->orWhere('jnsShift', 1)
                      ->orWhere('id_jam_kerja', 1);
                }
            });
        }

        // Filter Status Validasi Perjalanan Dinas (P.Dinas)
        if ($this->filterValidasiDinas !== '' && $this->filterValidasiDinas !== null) {
            $query->where('jnsAbsen', 3)->where('status_validasi', $this->filterValidasiDinas);
        }

        $statsRow = (clone $query)->selectRaw("
            COUNT(*) as total_absen,
            SUM(CASE WHEN jenis = 'masuk' THEN 1 ELSE 0 END) as total_masuk,
            SUM(CASE WHEN jenis = 'keluar' THEN 1 ELSE 0 END) as total_keluar,
            SUM(CASE WHEN jnsAbsen = 3 THEN 1 ELSE 0 END) as total_dinas,
            SUM(CASE WHEN jnsAbsen = 3 AND status_validasi = 'menunggu' THEN 1 ELSE 0 END) as total_dinas_pending
        ")->first();

        $totalAbsen        = (int)($statsRow->total_absen ?? 0);
        $totalMasuk        = (int)($statsRow->total_masuk ?? 0);
        $totalKeluar       = (int)($statsRow->total_keluar ?? 0);
        $totalDinas        = (int)($statsRow->total_dinas ?? 0);
        $totalDinasPending = (int)($statsRow->total_dinas_pending ?? 0);

        $absensi = $query->orderBy('tanggal', 'desc')->orderBy('jam', 'desc')->paginate(15);

        // Cache master shift, jenis absen, dan lokasi selama 5 menit
        $shiftCacheKey = $isAdminUptd ? 'shift_list_lok_' . $user->id_lokasi : 'shift_list_all';
        $shiftList = Cache::remember($shiftCacheKey, 300, function () use ($isAdminUptd, $isSuperAdmin, $user) {
            $q = DB::table('jenis_jam_kerja')
                ->select('id', 'jam_kerja', 'masuk', 'keluar', 'shift', 'id_lokasi');
            if ($isAdminUptd) {
                $q->where('id_lokasi', $user->id_lokasi);
            }
            $list = $q->orderBy('shift', 'asc')->get();
            return $isSuperAdmin ? $list->unique('jam_kerja')->values() : $list;
        });

        $jenisAbsenList = Cache::remember('jenis_absen_all', 300, fn () => JenisAbsen::all());

        // Daftar lokasi untuk filter (Super Admin)
        $lokasiList = $isSuperAdmin
            ? Cache::remember('jenis_lokasi_all', 300, fn () => DB::table('jenis_lokasi')->select('id', 'jenis_lokasi')->orderBy('jenis_lokasi')->get())
            : collect();

        // Total cuti pending untuk notifikasi admin
        $totalCutiPending = 0;
        if ($user && $user->isAdmin()) {
            $cutiQ = PengajuanIzin::where('status', 'pending');
            if ($isAdminUptd) {
                $cutiQ->where('id_lokasi', $user->id_lokasi);
            }
            $totalCutiPending = $cutiQ->count();
        }

        return view('livewire.absensi-index', [
            'absensi'            => $absensi,
            'totalAbsen'         => $totalAbsen,
            'totalMasuk'         => $totalMasuk,
            'totalKeluar'        => $totalKeluar,
            'totalDinas'         => $totalDinas,
            'totalDinasPending'  => $totalDinasPending,
            'isAdminUptd'        => $isAdminUptd,
            'isSuperAdmin'       => $isSuperAdmin,
            'userLokasiNama'     => $userLokasiNama,
            'shiftList'          => $shiftList,
            'jenisAbsenList'     => $jenisAbsenList,
            'startDate'          => $this->startDate,
            'endDate'            => $this->endDate,
            'filterValidasiDinas'=> $this->filterValidasiDinas,
            'lokasiList'         => $lokasiList,
            'totalCutiPending'   => $totalCutiPending,
        ]);
    }
}
