<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;
use App\Models\PengajuanIzin;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
#[Title('Manajemen Izin & Cuti')]
class IzinIndex extends Component
{
    use WithPagination;

    public string $filterStatus    = 'pending';
    public string $filterKategori  = 'semua';
    public string $filterCari      = '';
    public string $filterLokasi    = '';

    // Modal detail / approval
    public ?int $detailId        = null;
    public string $catatanAdmin  = '';
    public string $actionPending = ''; // 'setujui' | 'tolak'

    public function mount(): void
    {
    }

    public function updatedFilterCari(): void  { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }
    public function updatedFilterKategori(): void { $this->resetPage(); }
    public function updatedFilterLokasi(): void { $this->resetPage(); }

    public function openDetail(int $id): void
    {
        $user = auth()->user();
        // Admin UPTD hanya bisa akses izin di lokasinya
        $q = PengajuanIzin::where('id', $id);
        if ($user->isAdminUptd()) {
            $q->where('id_lokasi', $user->id_lokasi);
        }
        $p = $q->first();
        if (!$p) return;
        $this->detailId      = $id;
        $this->catatanAdmin  = '';
        $this->actionPending = '';
    }

    public function closeDetail(): void
    {
        $this->detailId      = null;
        $this->catatanAdmin  = '';
        $this->actionPending = '';
    }

    public function konfirmasiAksi(string $aksi): void
    {
        $this->actionPending = $aksi; // tampilkan konfirmasi
    }

    public function prosesAksi(): void
    {
        $user = auth()->user();
        if (!$user->isAdmin() || !$this->detailId || !$this->actionPending) return;

        $q = PengajuanIzin::where('id', $this->detailId)->where('status', 'pending');
        if ($user->isAdminUptd()) {
            $q->where('id_lokasi', $user->id_lokasi);
        }
        $p = $q->first();
        if (!$p) {
            session()->flash('error', 'Pengajuan tidak ditemukan atau sudah diproses.');
            $this->closeDetail();
            return;
        }

        $status = ($this->actionPending === 'setujui') ? 'disetujui' : 'ditolak';

        $p->update([
            'status'        => $status,
            'approved_by'   => $user->id,
            'catatan_admin' => $this->catatanAdmin ?: null,
            'approved_at'   => now(),
        ]);

        $label = ($status === 'disetujui') ? 'disetujui' : 'ditolak';
        session()->flash('success', "Pengajuan berhasil $label.");
        $this->closeDetail();
    }

    public function render()
    {
        $user         = auth()->user();
        $isAdminUptd  = $user->isAdminUptd();
        $isSuperAdmin = $user->isSuperAdmin();
        $userLokasiNama = $user?->lokasi?->jenis_lokasi ?? 'UPTD / RS';

        $query = PengajuanIzin::with(['pegawai', 'pegawai.lokasi'])
            ->orderByRaw("FIELD(status,'pending','disetujui','ditolak')")
            ->orderByDesc('created_at');

        // Scope ke lokasi untuk Admin UPTD
        if ($isAdminUptd) {
            $query->where('id_lokasi', $user->id_lokasi);
        }

        // Filter Lokasi (Super Admin only)
        if ($isSuperAdmin && $this->filterLokasi !== '' && $this->filterLokasi !== null) {
            $query->where('id_lokasi', $this->filterLokasi);
        }

        // Filter status
        if ($this->filterStatus !== 'semua') {
            $query->where('status', $this->filterStatus);
        }

        // Filter kategori
        if ($this->filterKategori !== 'semua') {
            $query->where('kategori', $this->filterKategori);
        }

        // Pencarian nama / NIP
        if (strlen($this->filterCari) >= 2) {
            $cari = $this->filterCari;
            $query->whereHas('pegawai', function ($q) use ($cari) {
                $q->where('nama', 'like', "%$cari%")
                  ->orWhere('nip', 'like', "%$cari%");
            });
        }

        $pengajuanList = $query->paginate(15);

        // Detail modal
        $detailPengajuan = null;
        if ($this->detailId) {
            $dq = PengajuanIzin::with(['pegawai', 'pegawai.lokasi', 'approvedBy'])->where('id', $this->detailId);
            if ($isAdminUptd) $dq->where('id_lokasi', $user->id_lokasi);
            $detailPengajuan = $dq->first();
        }

        // Stats ringkasan (1 query gabungan)
        $statsQ = PengajuanIzin::query();
        if ($isAdminUptd) {
            $statsQ->where('id_lokasi', $user->id_lokasi);
        } elseif ($isSuperAdmin && $this->filterLokasi !== '' && $this->filterLokasi !== null) {
            $statsQ->where('id_lokasi', $this->filterLokasi);
        }
        $statsRow = $statsQ->selectRaw("
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN status = 'disetujui' THEN 1 ELSE 0 END) as disetujui_count,
            SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak_count
        ")->first();
        $stats = [
            'pending'   => (int)($statsRow->pending_count ?? 0),
            'disetujui' => (int)($statsRow->disetujui_count ?? 0),
            'ditolak'   => (int)($statsRow->ditolak_count ?? 0),
        ];

        return view('livewire.izin-index', compact(
            'pengajuanList', 'detailPengajuan', 'stats',
            'isAdminUptd', 'isSuperAdmin', 'userLokasiNama'
        ) + [
            'lokasiList' => $isSuperAdmin
                ? Cache::remember('jenis_lokasi_all', 300, fn () => DB::table('jenis_lokasi')->select('id', 'jenis_lokasi')->orderBy('jenis_lokasi')->get())
                : collect(),
        ]);
    }
}
