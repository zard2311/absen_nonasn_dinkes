<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Pegawai;
use App\Rules\StrongPassword;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.app')]
#[Title('Profil Saya')]
class ProfilIndex extends Component
{
    use WithFileUploads;

    public string $activeTab = 'biodata'; // 'biodata', 'kepegawaian', 'keamanan'

    // --- Foto Profil ---
    public $foto_upload;
    public ?string $foto = null;

    // --- Biodata & Kontak ---
    public string $nama          = '';
    public string $nip           = '';
    public string $nik           = '';
    public string $no_karpeg     = '';
    public string $tempat_lahir  = '';
    public string $tgl_lahir     = '';
    public string $jenis_kelamin = '';
    public string $jenis_agama   = '';
    public string $email         = '';
    public string $hp            = '';
    public string $telp          = '';

    // --- Alamat Domisili ---
    public string $alamat    = '';
    public string $rt        = '';
    public string $rw        = '';
    public string $desa      = '';
    public string $kecamatan = '';
    public string $kota      = '';
    public string $provinsi  = '';

    // --- Administrasi & Pajak ---
    public string $npwp                 = '';
    public string $bpjs_kesehatan       = '';
    public string $bpjs_ketenagakerjaan = '';

    // --- Keamanan & Akun ---
    public string $username                  = '';
    public string $current_password          = '';
    public string $new_password              = '';
    public string $new_password_confirmation = '';

    // --- Data Penempatan Kerja (Read-Only kecuali Jabatan) ---
    public string $jabatan            = '';
    public string $nama_lokasi        = '-';
    public string $nama_unitkerja     = '-';
    public string $nama_jabatan       = '-';
    public string $status_kepegawaian = '-';
    public string $jam_kerja_default  = '-';
    public string $role_title         = '-';

    public function mount(): void
    {
        $user = auth()->user();
        if (!$user) {
            abort(401);
        }

        if (request()->query('tab') === 'keamanan' || session('must_change_password')) {
            $this->activeTab = 'keamanan';
        }

        // Foto
        $this->foto = $user->foto ?? null;

        // Biodata
        $this->nama          = (string)($user->nama ?? '');
        $this->nip           = (string)($user->nip ?? '');
        $this->nik           = (string)($user->nik ?? '');
        $this->no_karpeg     = (string)($user->no_karpeg ?? '');
        $this->tempat_lahir  = (string)($user->tempat_lahir ?? '');
        $this->tgl_lahir     = (string)($user->tgl_lahir ? substr($user->tgl_lahir, 0, 10) : '');
        $this->jenis_kelamin = (string)($user->jenis_kelamin ?? '');
        $this->jenis_agama   = (string)($user->jenis_agama ?? '');
        $this->email         = (string)($user->email ?? '');
        $this->hp            = (string)($user->hp ?? '');
        $this->telp          = (string)($user->telp ?? '');

        // Alamat
        $this->alamat    = (string)($user->alamat ?? '');
        $this->rt        = (string)($user->rt ?? '');
        $this->rw        = (string)($user->rw ?? '');
        $this->desa      = (string)($user->desa ?: ($user->kelurahan ?? ''));
        $this->kecamatan = (string)($user->kecamatan ?? '');
        $this->kota      = (string)($user->kota ?? '');
        $this->provinsi  = (string)($user->provinsi ?? '');

        // Administrasi
        $this->npwp                 = (string)($user->npwp ?? '');
        $this->bpjs_kesehatan       = (string)($user->bpjs_kesehatan ?? '');
        $this->bpjs_ketenagakerjaan = (string)($user->bpjs_ketenagakerjaan ?? '');

        // Akun
        $this->username = (string)($user->username ?? '');

        // Info Penempatan Kerja
        $this->jabatan            = (string)($user->jabatan ?? '');
        $this->nama_lokasi        = $user->lokasi?->jenis_lokasi ?? 'Dinas Kesehatan Prov. Jawa Barat';
        $this->nama_unitkerja     = DB::table('jenis_unitkerja')->where('id', $user->ruangan)->value('jenis_unitkerja') ?? 'Umum';
        $this->nama_jabatan       = DB::table('jenis_jabatan')->where('id', $user->jabatan)->value('jenis_jabatan') ?? ($user->jabatan ?: '-');
        $this->status_kepegawaian = DB::table('jenis_pegawai')->where('id', $user->spegawai)->value('jenis_pegawai') ?? 'Pegawai';
        $this->jam_kerja_default  = DB::table('jenis_jam_kerja')->where('id', $user->id_jam_kerja)->value('jam_kerja') ?? 'Normal';
        $this->role_title         = $user->role_title;
    }

    public function updatedFotoUpload(): void
    {
        $this->validate([
            'foto_upload' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'foto_upload.required' => 'Pilih file foto terlebih dahulu.',
            'foto_upload.image'    => 'File harus berupa gambar.',
            'foto_upload.mimes'    => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto_upload.max'      => 'Ukuran foto maksimal 5MB.',
        ]);

        $user = auth()->user();
        if (!$user) {
            return;
        }

        try {
            $folder = storage_path('app/public/profil');
            if (!is_dir($folder)) {
                @mkdir($folder, 0775, true);
            }

            $ext = strtolower($this->foto_upload->getClientOriginalExtension() ?: 'jpg');
            $filename = 'profil_' . $user->id . '_' . time() . '.' . $ext;
            $this->foto_upload->storeAs('profil', $filename, 'public');

            // Hapus file lama jika ada dan berbeda
            if ($user->foto && file_exists(storage_path('app/public/profil/' . $user->foto))) {
                @unlink(storage_path('app/public/profil/' . $user->foto));
            }

            // Simpan langsung ke database agar tidak hilang saat pindah menu
            $user->foto = $filename;
            $user->save();

            $this->foto = $filename;
            $this->foto_upload = null;

            session()->flash('success_profil', 'Alhamdulillah! Foto profil Anda berhasil diunggah dan disimpan secara permanen.');
        } catch (\Throwable $e) {
            session()->flash('error_profil', 'Gagal menyimpan foto profil: ' . $e->getMessage());
        }
    }

    public function simpanProfil(): void
    {
        $user = auth()->user();
        if (!$user) {
            return;
        }

        $this->validate([
            'nama'                 => 'required|string|max:150',
            'nip'                  => 'nullable|string|max:40',
            'nik'                  => 'nullable|string|max:25',
            'no_karpeg'            => 'nullable|string|max:30',
            'email'                => 'nullable|email|max:100',
            'hp'                   => 'nullable|string|max:25',
            'telp'                 => 'nullable|string|max:25',
            'tempat_lahir'         => 'nullable|string|max:80',
            'tgl_lahir'            => 'nullable|date',
            'jenis_kelamin'        => 'nullable|in:1,2',
            'jenis_agama'          => 'nullable|integer',
            'alamat'               => 'nullable|string|max:255',
            'rt'                   => 'nullable|string|max:10',
            'rw'                   => 'nullable|string|max:10',
            'desa'                 => 'nullable|string|max:80',
            'kecamatan'            => 'nullable|string|max:80',
            'kota'                 => 'nullable|string|max:80',
            'provinsi'             => 'nullable|string|max:80',
            'npwp'                 => 'nullable|string|max:40',
            'bpjs_kesehatan'       => 'nullable|string|max:40',
            'bpjs_ketenagakerjaan' => 'nullable|string|max:40',
            'jabatan'              => 'nullable|integer',
            'foto_upload'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Simpan foto profil baru jika diunggah
        if ($this->foto_upload) {
            $folder = storage_path('app/public/profil');
            if (!is_dir($folder)) {
                @mkdir($folder, 0775, true);
            }

            $filename = 'profil_' . $user->id . '_' . time() . '.' . $this->foto_upload->getClientOriginalExtension();
            $this->foto_upload->storeAs('profil', $filename, 'public');

            // Hapus file lama jika ada
            if ($user->foto && file_exists(storage_path('app/public/profil/' . $user->foto))) {
                @unlink(storage_path('app/public/profil/' . $user->foto));
            }

            $user->foto = $filename;
            $this->foto = $filename;
            $this->foto_upload = null;
        }

        // Update data kepegawaian & biodata
        $user->nama                 = trim($this->nama);
        $user->nip                  = trim($this->nip) ?: null;
        $user->nik                  = trim($this->nik) ?: null;
        $user->no_karpeg            = trim($this->no_karpeg) ?: null;
        $user->email                = trim($this->email) ?: null;
        $user->hp                   = trim($this->hp) ?: null;
        $user->telp                 = trim($this->telp) ?: null;
        $user->tempat_lahir         = trim($this->tempat_lahir) ?: null;
        $user->tgl_lahir            = $this->tgl_lahir ?: null;
        $user->jenis_kelamin        = $this->jenis_kelamin ?: null;
        $user->jenis_agama          = $this->jenis_agama ?: null;
        $user->alamat               = trim($this->alamat) ?: null;
        $user->rt                   = trim($this->rt) ?: null;
        $user->rw                   = trim($this->rw) ?: null;
        $user->desa                 = trim($this->desa) ?: null;
        $user->kelurahan            = trim($this->desa) ?: null;
        $user->kecamatan            = trim($this->kecamatan) ?: null;
        $user->kota                 = trim($this->kota) ?: null;
        $user->provinsi             = trim($this->provinsi) ?: null;
        $user->npwp                 = trim($this->npwp) ?: null;
        $user->bpjs_kesehatan       = trim($this->bpjs_kesehatan) ?: null;
        $user->bpjs_ketenagakerjaan = trim($this->bpjs_ketenagakerjaan) ?: null;
        $user->jabatan              = $this->jabatan !== '' ? $this->jabatan : null;

        $user->save();

        $this->nama_jabatan = $this->jabatan !== ''
            ? (DB::table('jenis_jabatan')->where('id', $this->jabatan)->value('jenis_jabatan') ?? '-')
            : '-';

        session()->flash('success_profil', 'Alhamdulillah, data profil dan kepegawaian Anda berhasil disimpan!');
    }

    public function simpanAkun(): void
    {
        $user = auth()->user();
        if (!$user) {
            return;
        }

        $this->validate([
            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                Rule::unique('pegawai', 'username')->ignore($user->id),
            ],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username ini sudah digunakan oleh pegawai lain.',
        ]);

        $user->username = trim($this->username);

        // Jika mengisi password baru
        if (!empty($this->new_password)) {
            if (empty($this->current_password)) {
                $this->addError('current_password', 'Password saat ini wajib diisi untuk verifikasi keamanan.');
                return;
            }

            // Validasi password saat ini menggunakan SHA-256
            if (hash('sha256', $this->current_password) !== $user->passwd) {
                $this->addError('current_password', 'Password saat ini salah. Silakan periksa kembali.');
                return;
            }

            $passwordErrors = StrongPassword::errorsFor($this->new_password);
            if (!empty($passwordErrors)) {
                $this->addError('new_password', 'Kata sandi baru belum memenuhi syarat: ' . implode(', ', $passwordErrors) . '.');
                return;
            }

            if ($this->new_password !== $this->new_password_confirmation) {
                $this->addError('new_password_confirmation', 'Konfirmasi password baru tidak cocok.');
                return;
            }

            $user->passwd = hash('sha256', $this->new_password);
            session()->forget('must_change_password');
        }

        $user->save();

        // Bersihkan input password setelah berhasil disimpan
        $this->current_password          = '';
        $this->new_password              = '';
        $this->new_password_confirmation = '';

        session()->flash('success_akun', 'Username dan Password berhasil diperbarui dengan aman!');
    }

    public function hapusFoto(): void
    {
        $user = auth()->user();
        if (!$user) {
            return;
        }

        if ($user->foto && file_exists(storage_path('app/public/profil/' . $user->foto))) {
            @unlink(storage_path('app/public/profil/' . $user->foto));
        }

        $user->foto = null;
        $user->save();

        $this->foto = null;
        $this->foto_upload = null;

        session()->flash('success_profil', 'Foto profil berhasil dihapus.');
    }

    public function render()
    {
        $user = auth()->user();
        $agamaList = DB::table('jenis_agama')->get();
        $jabatanList = DB::table('jenis_jabatan')->orderBy('jenis_jabatan', 'asc')->get();

        return view('livewire.profil-index', array_merge(get_object_vars($this), [
            'user'        => $user,
            'agamaList'   => $agamaList,
            'jabatanList' => $jabatanList,
        ]));
    }
}
