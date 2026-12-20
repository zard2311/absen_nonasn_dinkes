<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\PegawaiAbsen;
use App\Services\ShiftService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
#[Title('Absen Harian')]
class AbsenInput extends Component
{
    public string $jenis = 'masuk';
    public array $statusAbsenHariIni = [];
    public ?int $selectedLokasiId = null;
    public ?int $selectedShiftId = null;
    public ?string $shiftName = null;
    public bool $isLintasHari = false;
    public int $defaultJnsAbsen = 1;
    public string $defaultNomorSpt = '';
    public string $defaultTujuanDinas = '';

    public function mount(): void
    {
        $user = auth()->user();
        if ($user) {
            $this->selectedLokasiId = $user->id_lokasi ?: 1;
        }
        $this->loadStatus();
    }

    public function updatedSelectedLokasiId(): void
    {
        $this->loadStatus();
    }

    public function parseDinasInfo(?string $batasan): ?array
    {
        if (!$batasan || !str_starts_with($batasan, 'PDINAS|')) {
            return null;
        }
        $spt = '-';
        $tujuan = '-';
        foreach (explode('|', $batasan) as $part) {
            if (str_starts_with($part, 'SPT:')) $spt = substr($part, 4);
            if (str_starts_with($part, 'Tujuan:')) $tujuan = substr($part, 7);
        }
        return ['spt' => $spt, 'tujuan' => $tujuan];
    }

    public function loadStatus(): void
    {
        $user = auth()->user();
        if (!$user) return;

        if (!$this->selectedLokasiId) {
            $this->selectedLokasiId = $user->id_lokasi ?: 1;
        }

        $cycle = ShiftService::getAttendanceCycle($user->id, $this->selectedLokasiId);

        $this->jenis = $cycle['jenis'];
        $this->isLintasHari = $cycle['is_lintas_hari'];

        $absenMasuk = $cycle['absen_masuk'];
        $absenKeluar = $cycle['absen_keluar'];

        $this->defaultJnsAbsen = 1;
        $this->defaultNomorSpt = '';
        $this->defaultTujuanDinas = '';

        if ($absenMasuk && (int)$absenMasuk->jnsAbsen === 3) {
            $this->defaultJnsAbsen = 3;
            $info = $this->parseDinasInfo($absenMasuk->batasan);
            if ($info) {
                $this->defaultNomorSpt = $info['spt'];
                $this->defaultTujuanDinas = $info['tujuan'];
            }
        }

        $punctuality = $cycle['punctuality'] ?? [
            'is_terlambat'        => false,
            'terlambat_menit'     => 0,
            'terlambat_label'     => null,
            'is_pulang_cepat'     => false,
            'pulang_cepat_menit'  => 0,
            'pulang_cepat_label'  => null,
        ];

        $this->statusAbsenHariIni = [
            'masuk'              => $absenMasuk  ? substr($absenMasuk->jam, 0, 5)  : null,
            'keluar'             => $absenKeluar ? substr($absenKeluar->jam, 0, 5) : null,
            'foto_masuk'         => $absenMasuk  ? $absenMasuk->nama_disimpan      : null,
            'foto_keluar'        => $absenKeluar ? $absenKeluar->nama_disimpan     : null,
            'shift_masuk'        => $absenMasuk  ? $absenMasuk->id_jam_kerja       : null,
            'jns_masuk'              => $absenMasuk  ? (int)$absenMasuk->jnsAbsen      : 1,
            'jns_keluar'             => $absenKeluar ? (int)$absenKeluar->jnsAbsen     : 1,
            'status_validasi_masuk'  => $absenMasuk  ? ($absenMasuk->status_validasi ?? 'disetujui') : null,
            'catatan_validasi_masuk' => $absenMasuk  ? $absenMasuk->catatan_validasi : null,
            'status_validasi_keluar' => $absenKeluar ? ($absenKeluar->status_validasi ?? 'disetujui') : null,
            'catatan_validasi_keluar'=> $absenKeluar ? $absenKeluar->catatan_validasi : null,
            'dinas_info_masuk'       => $absenMasuk && (int)$absenMasuk->jnsAbsen === 3 ? $this->parseDinasInfo($absenMasuk->batasan) : null,
            'dinas_info_keluar'      => $absenKeluar && (int)$absenKeluar->jnsAbsen === 3 ? $this->parseDinasInfo($absenKeluar->batasan) : null,
            'is_terlambat'       => $punctuality['is_terlambat'] ?? false,
            'terlambat_menit'    => $punctuality['terlambat_menit'] ?? 0,
            'terlambat_label'    => $punctuality['terlambat_label'] ?? null,
            'is_pulang_cepat'    => $punctuality['is_pulang_cepat'] ?? false,
            'pulang_cepat_menit' => $punctuality['pulang_cepat_menit'] ?? 0,
            'pulang_cepat_label' => $punctuality['pulang_cepat_label'] ?? null,
        ];

        // Tentukan shift terpilih
        if ($cycle['active_shift']) {
            $this->selectedShiftId = $cycle['active_shift']->id;
            $this->shiftName = "{$cycle['active_shift']->jam_kerja} (" . substr($cycle['active_shift']->masuk, 0, 5) . " - " . substr($cycle['active_shift']->keluar, 0, 5) . " WIB)";
        } else {
            $detected = ShiftService::detectShift($this->selectedLokasiId, Carbon::now()->format('H:i:s'));
            if ($detected) {
                $this->selectedShiftId = $detected->id;
                $this->shiftName = "{$detected->jam_kerja} (" . substr($detected->masuk, 0, 5) . " - " . substr($detected->keluar, 0, 5) . " WIB)";
            }
        }
    }

    public function render()
    {
        $user = auth()->user();
        $allLokasi = DB::table('jenis_lokasi')->orderBy('jenis_lokasi', 'asc')->get();
        $lokasiAktif = DB::table('jenis_lokasi')->where('id', $this->selectedLokasiId)->first() ?: $allLokasi->first();

        $availableShifts = ShiftService::getShiftsForLokasi($this->selectedLokasiId);
        $detectedShift = ShiftService::detectShift($this->selectedLokasiId, Carbon::now()->format('H:i:s'));

        return view('livewire.absen-input', [
            'lokasi'              => $lokasiAktif,
            'allLokasi'           => $allLokasi,
            'availableShifts'     => $availableShifts,
            'detectedShift'       => $detectedShift,
            'isAdmin'             => ($user && $user->isAdmin()),
            'jenis'               => $this->jenis,
            'isLintasHari'        => $this->isLintasHari,
            'selectedShiftId'     => $this->selectedShiftId,
            'shiftName'           => $this->shiftName,
            'statusAbsenHariIni'  => $this->statusAbsenHariIni,
            'defaultJnsAbsen'     => $this->defaultJnsAbsen,
            'defaultNomorSpt'     => $this->defaultNomorSpt,
            'defaultTujuanDinas'  => $this->defaultTujuanDinas,
        ]);
    }
}
