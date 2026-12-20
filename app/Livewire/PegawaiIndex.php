<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;
use App\Models\Pegawai;
use App\Rules\StrongPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

#[Layout('components.layouts.app')]
#[Title('Data Pegawai')]
class PegawaiIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $isOpen = false;
    public ?int $pegawai_id = null;

    // --- Identitas Utama ---
    public string $nama        = '';
    public string $nip         = '';
    public string $nik         = '';
    public string $jabatan     = '';
    public string $no_karpeg   = '';

    // --- Kepegawaian ---
    public string $spegawai    = '';  // jenis_pegawai (PNS, CPNS, dst)
    public string $status      = '';  // jenis_status (Aktif / Non Aktif)
    public string $profesi     = '';  // jenis_profesi
    public string $ruangan     = '';  // jenis_unitkerja
    public string $id_lokasi   = '';  // jenis_lokasi
    public string $id_jam_kerja = ''; // jenis_jam_kerja

    // --- Biodata ---
    public string $jenis_kelamin  = '';
    public string $jenis_agama    = '';
    public string $tempat_lahir   = '';
    public string $tgl_lahir      = '';

    // --- Kontak ---
    public string $hp    = '';
    public string $email = '';

    // --- Alamat ---
    public string $alamat    = '';
    public string $rt        = '';
    public string $rw        = '';
    public string $desa      = '';
    public string $kecamatan = '';
    public string $kota      = '';
    public string $provinsi  = '';

    // --- Administrasi ---
    public string $npwp                 = '';
    public string $bpjs_ketenagakerjaan = '';
    public string $bpjs_kesehatan       = '';

    // --- Akun Login ---
    public string $username = '';
    public string $passwd   = '';
    public string $level    = '';

    // --- Filter State ---
    public string $filterLokasi       = '';
    public string $filterUnitKerja    = '';
    public string $filterJenisPegawai = '';
    public string $filterStatus       = '';
    public string $filterProfesi      = '';
    public string $filterLevel        = '';

    protected $queryString = [
        'search'             => ['except' => ''],
        'filterLokasi'       => ['except' => ''],
        'filterUnitKerja'    => ['except' => ''],
        'filterJenisPegawai' => ['except' => ''],
        'filterStatus'       => ['except' => ''],
        'filterProfesi'      => ['except' => ''],
        'filterLevel'        => ['except' => ''],
    ];

    public function mount(): void
    {
        $user = auth()->user();
        if ($user && $user->isAdminUptd()) {
            $this->filterLokasi = (string)$user->id_lokasi;
        }
    }

    public function updatingSearch(): void             { $this->resetPage(); }
    public function updatedFilterLokasi(): void       
    { 
        $user = auth()->user();
        if ($user && $user->isAdminUptd()) {
            $this->filterLokasi = (string)$user->id_lokasi;
        }
        $this->resetPage(); 
    }
    public function updatedFilterUnitKerja(): void    { $this->resetPage(); }
    public function updatedFilterJenisPegawai(): void { $this->resetPage(); }
    public function updatedFilterStatus(): void       { $this->resetPage(); }
    public function updatedFilterProfesi(): void      { $this->resetPage(); }
    public function updatedFilterLevel(): void        { $this->resetPage(); }

    public function resetFilter(): void
    {
        $user = auth()->user();
        $this->search             = '';
        $this->filterLokasi       = ($user && $user->isAdminUptd()) ? (string)$user->id_lokasi : '';
        $this->filterUnitKerja    = '';
        $this->filterJenisPegawai = '';
        $this->filterStatus       = '';
        $this->filterProfesi      = '';
        $this->filterLevel        = '';
        $this->resetPage();
    }

    public function hasActiveFilter(): bool
    {
        return $this->search !== '' ||
            $this->filterLokasi !== '' ||
            $this->filterUnitKerja !== '' ||
            $this->filterJenisPegawai !== '' ||
            $this->filterStatus !== '' ||
            $this->filterProfesi !== '' ||
            $this->filterLevel !== '';
    }

    /* =========================================================
     *  Modal
     * ========================================================= */
    public function create(): void
    {
        $this->resetInputFields();
        $user = auth()->user();
        if ($user && $user->isAdminUptd()) {
            $this->id_lokasi = (string)$user->id_lokasi;
            $this->level = '3';
        }
        $this->openModal();
    }

    public function openModal(): void  { $this->isOpen = true; }
    public function closeModal(): void { $this->isOpen = false; }

    private function resetInputFields(): void
    {
        $this->pegawai_id = null;
        $this->nama = $this->nip = $this->nik = $this->jabatan = $this->no_karpeg = '';
        $this->spegawai = $this->status = $this->profesi = $this->ruangan = '';
        $this->id_lokasi = $this->id_jam_kerja = '';
        $this->jenis_kelamin = $this->jenis_agama = $this->tempat_lahir = $this->tgl_lahir = '';
        $this->hp = $this->email = '';
        $this->alamat = $this->rt = $this->rw = $this->desa = $this->kecamatan = '';
        $this->kota = $this->provinsi = '';
        $this->npwp = $this->bpjs_ketenagakerjaan = $this->bpjs_kesehatan = '';
        $this->username = $this->passwd = $this->level = '';
    }

    /* =========================================================
     *  Store / Update
     * ========================================================= */
    public function store(): void
    {
        $rules = [
            'nama'     => 'required|string|max:150',
            'nip'      => 'nullable|string|max:250',
            'nik'      => 'nullable|string|max:16',
            'username' => [
                'required', 'string', 'max:30',
                Rule::unique('pegawai', 'username')->ignore($this->pegawai_id),
            ],
        ];

        if (!$this->pegawai_id) {
            $rules['passwd'] = ['required', 'string', new StrongPassword()];
        } elseif (!empty($this->passwd)) {
            $rules['passwd'] = ['required', 'string', new StrongPassword()];
        }

        $this->validate($rules);

        $user = auth()->user();
        $isAdminUptd = ($user && $user->isAdminUptd());

        $assignedLevel = $this->level !== '' ? (int)$this->level : 3;
        if ($isAdminUptd && $assignedLevel === 1) {
            // Admin UPTD dilarang membuat Super Admin
            $assignedLevel = 3;
        }

        $assignedLokasi = $this->id_lokasi !== '' ? (int)$this->id_lokasi : 0;
        if ($isAdminUptd) {
            // Kunci paksa lokasi ke lokasi admin UPTD
            $assignedLokasi = (int)$user->id_lokasi;
        }

        $data = [
            'nama'                 => $this->nama,
            'nip'                  => $this->nip ?: null,
            'nik'                  => $this->nik ?: null,
            'jabatan'              => $this->jabatan ?: null,
            'no_karpeg'            => $this->no_karpeg ?: null,
            'spegawai'             => $this->spegawai !== '' ? (int)$this->spegawai : null,
            'status'               => $this->status !== '' ? (int)$this->status : null,
            'profesi'              => $this->profesi !== '' ? (int)$this->profesi : null,
            'ruangan'              => $this->ruangan !== '' ? (int)$this->ruangan : 0,
            'id_lokasi'            => $assignedLokasi,
            'id_jam_kerja'         => $this->id_jam_kerja !== '' ? (int)$this->id_jam_kerja : 0,
            'jenis_kelamin'        => $this->jenis_kelamin ?: null,
            'jenis_agama'          => $this->jenis_agama !== '' ? (int)$this->jenis_agama : null,
            'tempat_lahir'         => $this->tempat_lahir ?: null,
            'tgl_lahir'            => $this->tgl_lahir ?: null,
            'hp'                   => $this->hp ?: null,
            'email'                => $this->email ?: null,
            'alamat'               => $this->alamat ?: null,
            'rt'                   => $this->rt ?: null,
            'rw'                   => $this->rw ?: null,
            'desa'                 => $this->desa ?: null,
            'kecamatan'            => $this->kecamatan ?: null,
            'kota'                 => $this->kota ?: null,
            'provinsi'             => $this->provinsi ?: null,
            'npwp'                 => $this->npwp ?: null,
            'bpjs_ketenagakerjaan' => $this->bpjs_ketenagakerjaan ?: null,
            'bpjs_kesehatan'       => $this->bpjs_kesehatan ?: null,
            'username'             => $this->username,
            'level'                => $assignedLevel,
        ];

        if ($this->passwd) {
            $data['passwd'] = hash('sha256', $this->passwd);
        }

        if ($this->pegawai_id) {
            $query = Pegawai::where('id', $this->pegawai_id);
            if ($isAdminUptd) {
                $query->where('id_lokasi', $user->id_lokasi);
            }
            $query->update($data);
            session()->flash('message', 'Data Pegawai berhasil diperbarui.');
        } else {
            $data['awal_daftar'] = date('Y-m-d');
            Pegawai::create($data);
            session()->flash('message', 'Data Pegawai berhasil ditambahkan.');
        }

        $this->closeModal();
        $this->resetInputFields();
    }

    /* =========================================================
     *  Edit
     * ========================================================= */
    public function edit($id): void
    {
        $user = auth()->user();
        $query = Pegawai::query();
        if ($user && $user->isAdminUptd()) {
            $query->where('id_lokasi', $user->id_lokasi);
        }
        $p = $query->findOrFail($id);
        $this->pegawai_id = (int)$p->id;

        // Identitas
        $this->nama       = $p->nama ?? '';
        $this->nip        = $p->nip ?? '';
        $this->nik        = $p->nik ?? '';
        $this->jabatan    = $p->jabatan ?? '';
        $this->no_karpeg  = $p->no_karpeg ?? '';

        // Kepegawaian
        $this->spegawai    = (string)($p->spegawai ?? '');
        $this->status      = (string)($p->status ?? '');
        $this->profesi     = (string)($p->profesi ?? '');
        $this->ruangan     = (string)($p->ruangan ?? '');
        $this->id_lokasi   = (string)($p->id_lokasi ?? '');
        $this->id_jam_kerja = (string)($p->id_jam_kerja ?? '');

        // Biodata
        $this->jenis_kelamin = (string)($p->jenis_kelamin ?? '');
        $this->jenis_agama   = (string)($p->jenis_agama ?? '');
        $this->tempat_lahir  = $p->tempat_lahir ?? '';
        $this->tgl_lahir     = $p->tgl_lahir ?? '';

        // Kontak
        $this->hp    = $p->hp ?? '';
        $this->email = $p->email ?? '';

        // Alamat
        $this->alamat    = $p->alamat ?? '';
        $this->rt        = $p->rt ?? '';
        $this->rw        = $p->rw ?? '';
        $this->desa      = $p->desa ?? '';
        $this->kecamatan = $p->kecamatan ?? '';
        $this->kota      = $p->kota ?? '';
        $this->provinsi  = $p->provinsi ?? '';

        // Administrasi
        $this->npwp                 = $p->npwp ?? '';
        $this->bpjs_ketenagakerjaan = $p->bpjs_ketenagakerjaan ?? '';
        $this->bpjs_kesehatan       = $p->bpjs_kesehatan ?? '';

        // Akun
        $this->username = $p->username ?? '';
        $this->passwd   = '';
        $this->level    = (string)($p->level ?? '');

        $this->openModal();
    }

    /* =========================================================
     *  Delete
     * ========================================================= */
    public function delete($id): void
    {
        $user = auth()->user();
        $query = Pegawai::query();
        if ($user && $user->isAdminUptd()) {
            $query->where('id_lokasi', $user->id_lokasi);
        }
        $query->where('id', $id)->delete();
        session()->flash('message', 'Data Pegawai berhasil dihapus.');
    }

    /* =========================================================
     *  Render
     * ========================================================= */
    public function render()
    {
        $user = auth()->user();
        $isSuperAdmin = ($user && $user->isSuperAdmin());
        $isAdminUptd = ($user && $user->isAdminUptd());
        $userLokasiId = $user ? $user->id_lokasi : null;
        $userLokasiNama = $user?->lokasi?->jenis_lokasi ?? 'UPTD / RS';

        $query = Pegawai::query();

        // Isolasi data: jika Admin UPTD/RS, kunci query hanya ke lokasinya sendiri
        if ($isAdminUptd) {
            $query->where('id_lokasi', $userLokasiId);
        } elseif ($this->filterLokasi !== '') {
            $query->where('id_lokasi', $this->filterLokasi);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nama', 'like', '%'.$this->search.'%')
                  ->orWhere('nip', 'like', '%'.$this->search.'%')
                  ->orWhere('nik', 'like', '%'.$this->search.'%')
                  ->orWhere('username', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->filterUnitKerja !== '') {
            $query->where('ruangan', $this->filterUnitKerja);
        }

        if ($this->filterJenisPegawai !== '') {
            $query->where('spegawai', $this->filterJenisPegawai);
        }

        if ($this->filterStatus !== '') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterProfesi !== '') {
            $query->where('profesi', $this->filterProfesi);
        }

        if ($this->filterLevel !== '') {
            $query->where('level', $this->filterLevel);
        }

        $totalFiltered = (clone $query)->count();
        $pegawais = $query->orderBy('nama', 'asc')->paginate(15);
        $hasActiveFilter = $this->hasActiveFilter();

        // Lookup tables untuk dropdown (Cached untuk kecepatan & responsivitas instan)
        $listLokasi    = cache()->remember('ref_jenis_lokasi', 3600, fn() => DB::table('jenis_lokasi')->orderBy('jenis_lokasi')->get());
        $listJamKerja  = cache()->remember('ref_jenis_jam_kerja', 3600, fn() => DB::table('jenis_jam_kerja')->orderBy('jam_kerja')->get());
        $listUnitKerja = cache()->remember('ref_jenis_unitkerja', 3600, fn() => DB::table('jenis_unitkerja')->orderBy('jenis_unitkerja')->get());
        $listProfesi   = cache()->remember('ref_jenis_profesi', 3600, fn() => DB::table('jenis_profesi')->orderBy('jenis_profesi')->get());
        $listAgama     = cache()->remember('ref_jenis_agama', 3600, fn() => DB::table('jenis_agama')->orderBy('jenis_agama')->get());
        $listJenisPeg  = cache()->remember('ref_jenis_pegawai', 3600, fn() => DB::table('jenis_pegawai')->orderBy('id')->get());
        $listStatus    = cache()->remember('ref_jenis_status', 3600, fn() => DB::table('jenis_status')->orderBy('id')->get());

        return view('livewire.pegawai-index', compact(
            'pegawais',
            'totalFiltered',
            'hasActiveFilter',
            'isSuperAdmin',
            'isAdminUptd',
            'userLokasiNama',
            'listLokasi',
            'listJamKerja',
            'listUnitKerja',
            'listProfesi',
            'listAgama',
            'listJenisPeg',
            'listStatus',
        ))->with('isOpen', $this->isOpen);
    }
}
