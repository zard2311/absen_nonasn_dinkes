<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\KegiatanPegawai;
use App\Models\PegawaiAbsen;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
#[Title('Input Kegiatan Harian')]
class KegiatanInput extends Component
{
    public string $filterTanggal = '';

    public function mount()
    {
        if (!$this->filterTanggal) {
            $this->filterTanggal = Carbon::today()->toDateString();
        }
    }

    public function setTanggalCepat(string $mode)
    {
        if ($mode === 'today') {
            $this->filterTanggal = Carbon::today()->toDateString();
        } elseif ($mode === 'yesterday') {
            $this->filterTanggal = Carbon::yesterday()->toDateString();
        }
    }

    public function hapusKegiatan(int $id)
    {
        $user = auth()->user();
        if (!$user) return;

        $kegiatan = KegiatanPegawai::where('id', $id)
            ->where('id_user', $user->id)
            ->first();

        if ($kegiatan) {
            if ((int)$kegiatan->verif === 1) {
                session()->flash('error', 'Kegiatan yang sudah terverifikasi tidak dapat dihapus.');
                return;
            }
            $kegiatan->delete();
            session()->flash('success', 'Kegiatan harian berhasil dihapus.');
        }
    }

    public function render()
    {
        $user = auth()->user();
        $targetTanggal = $this->filterTanggal ?: Carbon::today()->toDateString();
        $isAdmin = ($user && $user->isAdmin());
        $isBebasAbsen = $isAdmin || ($user && $user->isDinkesProvJabar());

        // Cek apakah pegawai sudah melakukan absen masuk pada tanggal target
        $hasAbsenMasuk = PegawaiAbsen::where('id_pegawai', $user->id)
            ->where('tanggal', $targetTanggal)
            ->where('jenis', 'masuk')
            ->exists();

        // Cek juga status absen masuk hari ini untuk badge peringatan
        $hasAbsenHariIni = PegawaiAbsen::where('id_pegawai', $user->id)
            ->where('tanggal', Carbon::today()->toDateString())
            ->where('jenis', 'masuk')
            ->exists();

        $kegiatanList = KegiatanPegawai::where('id_user', $user->id)
            ->where('tanggal', $targetTanggal)
            ->orderBy('jam_mulai', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('livewire.kegiatan-input', [
            'kegiatanList'           => $kegiatanList,
            'targetTanggal'          => $targetTanggal,
            'targetTanggalFormatted' => Carbon::parse($targetTanggal)->translatedFormat('l, d F Y'),
            'todayFormatted'         => Carbon::now()->translatedFormat('l, d F Y'),
            'hasAbsenMasuk'          => $hasAbsenMasuk,
            'hasAbsenHariIni'        => $hasAbsenHariIni,
            'isAdmin'                => $isAdmin,
            'isBebasAbsen'           => $isBebasAbsen,
        ]);
    }
}
