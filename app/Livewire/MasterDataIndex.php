<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.app')]
#[Title('Master Data')]
class MasterDataIndex extends Component
{
    use WithPagination;

    public string $tab = 'lokasi'; // lokasi, jam_kerja, unit_kerja, jabatan, profesi, jenis_pegawai
    public string $search = '';
    public bool $isOpen = false;
    public ?int $editId = null;

    // --- Form Fields ---
    // Lokasi
    public string $jenis_lokasi = '';
    public string $lat1 = '';
    public string $lat2 = '';
    public string $long1 = '';
    public string $long2 = '';

    // Jam Kerja
    public string $jam_kerja = '';
    public string $masuk = '07:30';
    public string $keluar = '16:00';
    public string $shift = '1';
    public string $id_lokasi = '';
    public string $lintas_hari = '0';
    public string $jml_hk = '5';
    public string $jml_menit = '450';

    // Unit Kerja
    public string $jenis_unitkerja = '';

    // Jabatan
    public string $jenis_jabatan = '';

    // Profesi
    public string $jenis_profesi = '';

    // Jenis Pegawai
    public string $jenis_pegawai = '';

    protected $queryString = [
        'tab' => ['except' => 'lokasi'],
        'search' => ['except' => ''],
    ];

    public function setTab(string $tabName): void
    {
        $this->tab = $tabName;
        $this->reset(['search', 'editId']);
        $this->resetPage();
        $this->resetForm();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function resetForm(): void
    {
        $this->editId = null;
        $this->jenis_lokasi = '';
        $this->lat1 = '';
        $this->lat2 = '';
        $this->long1 = '';
        $this->long2 = '';

        $this->jam_kerja = '';
        $this->masuk = '07:30';
        $this->keluar = '16:00';
        $this->shift = '1';
        $this->id_lokasi = '';
        $this->lintas_hari = '0';
        $this->jml_hk = '5';
        $this->jml_menit = '450';

        $this->jenis_unitkerja = '';
        $this->jenis_jabatan = '';
        $this->jenis_profesi = '';
        $this->jenis_pegawai = '';
    }

    public function create(): void
    {
        $this->resetForm();
        $this->isOpen = true;
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
        $this->resetForm();
    }

    public function edit($id): void
    {
        $this->resetForm();
        $this->editId = (int)$id;

        if ($this->tab === 'lokasi') {
            $data = DB::table('jenis_lokasi')->where('id', $this->editId)->first();
            if ($data) {
                $this->jenis_lokasi = (string)$data->jenis_lokasi;
                $this->lat1 = (string)($data->lat1 ?? '');
                $this->lat2 = (string)($data->lat2 ?? '');
                $this->long1 = (string)($data->long1 ?? '');
                $this->long2 = (string)($data->long2 ?? '');
            }
        } elseif ($this->tab === 'jam_kerja') {
            $data = DB::table('jenis_jam_kerja')->where('id', $this->editId)->first();
            if ($data) {
                $this->jam_kerja = (string)$data->jam_kerja;
                $this->masuk = substr((string)$data->masuk, 0, 5);
                $this->keluar = substr((string)$data->keluar, 0, 5);
                $this->shift = (string)($data->shift ?? '1');
                $this->id_lokasi = (string)($data->id_lokasi ?? '');
                $this->lintas_hari = (string)($data->lintas_hari ?? '0');
                $this->jml_hk = (string)($data->jml_hk ?? '5');
                $this->jml_menit = (string)($data->jml_menit ?? '450');
            }
        } elseif ($this->tab === 'unit_kerja') {
            $data = DB::table('jenis_unitkerja')->where('id', $this->editId)->first();
            if ($data) {
                $this->jenis_unitkerja = (string)$data->jenis_unitkerja;
            }
        } elseif ($this->tab === 'jabatan') {
            $data = DB::table('jenis_jabatan')->where('id', $this->editId)->first();
            if ($data) {
                $this->jenis_jabatan = (string)$data->jenis_jabatan;
            }
        } elseif ($this->tab === 'profesi') {
            $data = DB::table('jenis_profesi')->where('id', $this->editId)->first();
            if ($data) {
                $this->jenis_profesi = (string)$data->jenis_profesi;
            }
        } elseif ($this->tab === 'jenis_pegawai') {
            $data = DB::table('jenis_pegawai')->where('id', $this->editId)->first();
            if ($data) {
                $this->jenis_pegawai = (string)$data->jenis_pegawai;
            }
        }

        $this->isOpen = true;
    }

    public function store(): void
    {
        if ($this->tab === 'lokasi') {
            $this->validate([
                'jenis_lokasi' => 'required|string|max:50',
                'lat1' => 'nullable|numeric',
                'lat2' => 'nullable|numeric',
                'long1' => 'nullable|numeric',
                'long2' => 'nullable|numeric',
            ]);

            $payload = [
                'jenis_lokasi' => $this->jenis_lokasi,
                'lat1' => $this->lat1 !== '' ? (float)$this->lat1 : null,
                'lat2' => $this->lat2 !== '' ? (float)$this->lat2 : null,
                'long1' => $this->long1 !== '' ? (float)$this->long1 : null,
                'long2' => $this->long2 !== '' ? (float)$this->long2 : null,
            ];

            if ($this->editId) {
                DB::table('jenis_lokasi')->where('id', $this->editId)->update($payload);
                session()->flash('message', 'Data Lokasi Kerja berhasil diperbarui.');
            } else {
                $payload['awal_daftar'] = now();
                DB::table('jenis_lokasi')->insert($payload);
                session()->flash('message', 'Data Lokasi Kerja baru berhasil ditambahkan.');
            }
        } elseif ($this->tab === 'jam_kerja') {
            $this->validate([
                'jam_kerja' => 'required|string|max:50',
                'masuk' => 'required',
                'keluar' => 'required',
            ]);

            $payload = [
                'jam_kerja' => $this->jam_kerja,
                'masuk' => $this->masuk,
                'keluar' => $this->keluar,
                'shift' => (int)($this->shift ?: 1),
                'id_lokasi' => (int)($this->id_lokasi ?: 0),
                'lintas_hari' => (int)($this->lintas_hari ?: 0),
                'jml_hk' => (int)($this->jml_hk ?: 5),
                'jml_menit' => (int)($this->jml_menit ?: 450),
            ];

            if ($this->editId) {
                DB::table('jenis_jam_kerja')->where('id', $this->editId)->update($payload);
                session()->flash('message', 'Data Jam Kerja berhasil diperbarui.');
            } else {
                $payload['awal_daftar'] = now();
                DB::table('jenis_jam_kerja')->insert($payload);
                session()->flash('message', 'Data Jam Kerja baru berhasil ditambahkan.');
            }
        } elseif ($this->tab === 'unit_kerja') {
            $this->validate([
                'jenis_unitkerja' => 'required|string|max:70',
            ]);

            $payload = [
                'jenis_unitkerja' => $this->jenis_unitkerja,
            ];

            if ($this->editId) {
                DB::table('jenis_unitkerja')->where('id', $this->editId)->update($payload);
                session()->flash('message', 'Data Unit Kerja berhasil diperbarui.');
            } else {
                $payload['direktorat'] = 0;
                $payload['bidang'] = 0;
                DB::table('jenis_unitkerja')->insert($payload);
                session()->flash('message', 'Data Unit Kerja baru berhasil ditambahkan.');
            }
        } elseif ($this->tab === 'jabatan') {
            $this->validate([
                'jenis_jabatan' => 'required|string|max:50',
            ]);

            $payload = [
                'jenis_jabatan' => $this->jenis_jabatan,
            ];

            if ($this->editId) {
                DB::table('jenis_jabatan')->where('id', $this->editId)->update($payload);
                session()->flash('message', 'Data Jenis Jabatan berhasil diperbarui.');
            } else {
                DB::table('jenis_jabatan')->insert($payload);
                session()->flash('message', 'Data Jenis Jabatan baru berhasil ditambahkan.');
            }
        } elseif ($this->tab === 'profesi') {
            $this->validate([
                'jenis_profesi' => 'required|string|max:50',
            ]);

            $payload = [
                'jenis_profesi' => $this->jenis_profesi,
            ];

            if ($this->editId) {
                DB::table('jenis_profesi')->where('id', $this->editId)->update($payload);
                session()->flash('message', 'Data Profesi berhasil diperbarui.');
            } else {
                DB::table('jenis_profesi')->insert($payload);
                session()->flash('message', 'Data Profesi baru berhasil ditambahkan.');
            }
        } elseif ($this->tab === 'jenis_pegawai') {
            $this->validate([
                'jenis_pegawai' => 'required|string|max:30',
            ]);

            $payload = [
                'jenis_pegawai' => $this->jenis_pegawai,
            ];

            if ($this->editId) {
                DB::table('jenis_pegawai')->where('id', $this->editId)->update($payload);
                session()->flash('message', 'Data Jenis Pegawai berhasil diperbarui.');
            } else {
                $maxId = (int)(DB::table('jenis_pegawai')->max('id') ?? 0);
                $payload['id'] = $maxId + 1;
                DB::table('jenis_pegawai')->insert($payload);
                session()->flash('message', 'Data Jenis Pegawai baru berhasil ditambahkan.');
            }
        }

        $this->closeModal();
    }

    public function delete($id): void
    {
        $id = (int)$id;

        if ($this->tab === 'lokasi') {
            DB::table('jenis_lokasi')->where('id', $id)->delete();
        } elseif ($this->tab === 'jam_kerja') {
            DB::table('jenis_jam_kerja')->where('id', $id)->delete();
        } elseif ($this->tab === 'unit_kerja') {
            DB::table('jenis_unitkerja')->where('id', $id)->delete();
        } elseif ($this->tab === 'jabatan') {
            DB::table('jenis_jabatan')->where('id', $id)->delete();
        } elseif ($this->tab === 'profesi') {
            DB::table('jenis_profesi')->where('id', $id)->delete();
        } elseif ($this->tab === 'jenis_pegawai') {
            DB::table('jenis_pegawai')->where('id', $id)->delete();
        }

        session()->flash('message', 'Data berhasil dihapus.');
    }

    public function render()
    {
        $listLokasiOptions = DB::table('jenis_lokasi')->orderBy('jenis_lokasi')->get();

        // Query data according to active tab
        $items = match ($this->tab) {
            'jam_kerja' => DB::table('jenis_jam_kerja')
                ->leftJoin('jenis_lokasi', 'jenis_jam_kerja.id_lokasi', '=', 'jenis_lokasi.id')
                ->select('jenis_jam_kerja.*', 'jenis_lokasi.jenis_lokasi as nama_lokasi')
                ->when($this->search, fn($q) => $q->where('jenis_jam_kerja.jam_kerja', 'like', '%'.$this->search.'%'))
                ->orderBy('jenis_jam_kerja.id', 'asc')
                ->paginate(15),

            'unit_kerja' => DB::table('jenis_unitkerja')
                ->when($this->search, fn($q) => $q->where('jenis_unitkerja', 'like', '%'.$this->search.'%'))
                ->orderBy('jenis_unitkerja', 'asc')
                ->paginate(15),

            'jabatan' => DB::table('jenis_jabatan')
                ->when($this->search, fn($q) => $q->where('jenis_jabatan', 'like', '%'.$this->search.'%'))
                ->orderBy('jenis_jabatan', 'asc')
                ->paginate(15),

            'profesi' => DB::table('jenis_profesi')
                ->when($this->search, fn($q) => $q->where('jenis_profesi', 'like', '%'.$this->search.'%'))
                ->orderBy('jenis_profesi', 'asc')
                ->paginate(15),

            'jenis_pegawai' => DB::table('jenis_pegawai')
                ->when($this->search, fn($q) => $q->where('jenis_pegawai', 'like', '%'.$this->search.'%'))
                ->orderBy('id', 'asc')
                ->paginate(15),

            default => DB::table('jenis_lokasi')
                ->when($this->search, fn($q) => $q->where('jenis_lokasi', 'like', '%'.$this->search.'%'))
                ->orderBy('jenis_lokasi', 'asc')
                ->paginate(15),
        };

        // Counts for tab badges
        $counts = [
            'lokasi' => DB::table('jenis_lokasi')->count(),
            'jam_kerja' => DB::table('jenis_jam_kerja')->count(),
            'unit_kerja' => DB::table('jenis_unitkerja')->count(),
            'jabatan' => DB::table('jenis_jabatan')->count(),
            'profesi' => DB::table('jenis_profesi')->count(),
            'jenis_pegawai' => DB::table('jenis_pegawai')->count(),
        ];

        return view('livewire.master-data-index', [
            'tab' => $this->tab,
            'isOpen' => $this->isOpen,
            'items' => $items,
            'counts' => $counts,
            'listLokasiOptions' => $listLokasiOptions,
        ]);
    }
}

