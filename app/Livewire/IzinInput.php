<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithFileUploads;
use App\Models\PengajuanIzin;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
#[Title('Izin & Cuti')]
class IzinInput extends Component
{
    use WithFileUploads;

    // Form fields
    public string $kategori = 'izin_sakit';
    public ?int $id_jenis_cuti = null;
    public string $tanggal_mulai = '';
    public string $tanggal_selesai = '';
    public string $jam_rencana = '';
    public string $alasan = '';
    public $bukti_dokumen = null;

    // State
    public bool $showForm = false;
    public ?int $editId = null;
    public string $filterStatus = 'semua';

    protected function rules(): array
    {
        $rules = [
            'kategori'      => 'required|in:cuti,izin_sakit,izin_terlambat,izin_pulang_cepat',
            'tanggal_mulai' => 'required|date',
            'alasan'        => 'required|string|min:5|max:500',
            'bukti_dokumen' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];

        if ($this->kategori === 'cuti') {
            $rules['id_jenis_cuti']   = 'required|integer|exists:jenis_cuti,id';
            $rules['tanggal_selesai'] = 'required|date|after_or_equal:tanggal_mulai';
        }

        if (in_array($this->kategori, ['izin_terlambat', 'izin_pulang_cepat'])) {
            $rules['jam_rencana'] = 'required';
        }

        return $rules;
    }

    public function mount(): void
    {
        $this->tanggal_mulai  = date('Y-m-d');
        $this->tanggal_selesai = date('Y-m-d');
    }

    public function updatedKategori(): void
    {
        // Reset field yang tidak relevan
        $this->id_jenis_cuti   = null;
        $this->tanggal_selesai = $this->tanggal_mulai;
        $this->jam_rencana     = '';
    }

    public function openForm(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->editId   = null;
    }

    public function resetForm(): void
    {
        $this->kategori        = 'izin_sakit';
        $this->id_jenis_cuti   = null;
        $this->tanggal_mulai   = date('Y-m-d');
        $this->tanggal_selesai = date('Y-m-d');
        $this->jam_rencana     = '';
        $this->alasan          = '';
        $this->bukti_dokumen   = null;
        $this->editId          = null;
        $this->resetValidation();
    }

    public function simpan(): void
    {
        $user = auth()->user();
        $this->validate();

        // Cegah duplikat izin di hari yang sama (kecuali cuti)
        if ($this->kategori !== 'cuti') {
            $exists = PengajuanIzin::where('id_pegawai', $user->id)
                ->where('kategori', $this->kategori)
                ->where('tanggal_mulai', $this->tanggal_mulai)
                ->where('status', '!=', 'ditolak')
                ->when($this->editId, fn($q) => $q->where('id', '!=', $this->editId))
                ->exists();

            if ($exists) {
                $this->addError('tanggal_mulai', 'Sudah ada pengajuan ' . $this->kategori . ' untuk tanggal ini.');
                return;
            }
        }

        // Upload file bukti
        $buktiPath = null;
        if ($this->bukti_dokumen) {
            $buktiPath = $this->bukti_dokumen->store('izin', 'public');
        }

        $data = [
            'id_pegawai'      => $user->id,
            'id_lokasi'       => $user->id_lokasi,
            'kategori'        => $this->kategori,
            'id_jenis_cuti'   => $this->kategori === 'cuti' ? $this->id_jenis_cuti : null,
            'tanggal_mulai'   => $this->tanggal_mulai,
            'tanggal_selesai' => ($this->kategori === 'cuti') ? $this->tanggal_selesai : $this->tanggal_mulai,
            'jam_rencana'     => in_array($this->kategori, ['izin_terlambat', 'izin_pulang_cepat']) ? $this->jam_rencana : null,
            'alasan'          => $this->alasan,
        ];

        if ($this->editId) {
            // Hanya bisa edit jika masih pending
            $existing = PengajuanIzin::where('id', $this->editId)
                ->where('id_pegawai', $user->id)
                ->where('status', 'pending')
                ->first();
            if (!$existing) {
                session()->flash('error', 'Pengajuan tidak ditemukan atau sudah diproses.');
                return;
            }
            if ($buktiPath) $data['bukti_dokumen'] = $buktiPath;
            $existing->update($data);
            session()->flash('success', 'Pengajuan berhasil diperbarui.');
        } else {
            if ($buktiPath) $data['bukti_dokumen'] = $buktiPath;
            $data['status'] = 'pending';
            PengajuanIzin::create($data);
            session()->flash('success', 'Pengajuan berhasil dikirim. Menunggu persetujuan admin.');
        }

        $this->closeForm();
    }

    public function editPengajuan(int $id): void
    {
        $user = auth()->user();
        $p = PengajuanIzin::where('id', $id)->where('id_pegawai', $user->id)->where('status', 'pending')->first();
        if (!$p) return;

        $this->editId          = $id;
        $this->kategori        = $p->kategori;
        $this->id_jenis_cuti   = $p->id_jenis_cuti;
        $this->tanggal_mulai   = $p->tanggal_mulai?->format('Y-m-d') ?? '';
        $this->tanggal_selesai = $p->tanggal_selesai?->format('Y-m-d') ?? '';
        $this->jam_rencana     = $p->jam_rencana ?? '';
        $this->alasan          = $p->alasan ?? '';
        $this->showForm        = true;
    }

    public function batalPengajuan(int $id): void
    {
        $user = auth()->user();
        PengajuanIzin::where('id', $id)
            ->where('id_pegawai', $user->id)
            ->where('status', 'pending')
            ->delete();
        session()->flash('success', 'Pengajuan dibatalkan.');
    }

    public function render()
    {
        $user    = auth()->user();
        $jenisCuti = DB::table('jenis_cuti')->orderBy('id')->get();

        $query = PengajuanIzin::with(['approvedBy'])
            ->where('id_pegawai', $user->id)
            ->orderByDesc('created_at');

        if ($this->filterStatus !== 'semua') {
            $query->where('status', $this->filterStatus);
        }

        $pengajuanList = $query->paginate(10);

        // Stats ringkasan
        $stats = [
            'pending'   => PengajuanIzin::where('id_pegawai', $user->id)->where('status', 'pending')->count(),
            'disetujui' => PengajuanIzin::where('id_pegawai', $user->id)->where('status', 'disetujui')->count(),
            'ditolak'   => PengajuanIzin::where('id_pegawai', $user->id)->where('status', 'ditolak')->count(),
        ];

        return view('livewire.izin-input', compact('jenisCuti', 'pengajuanList', 'stats'));
    }
}
