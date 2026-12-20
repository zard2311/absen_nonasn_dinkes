<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KegiatanPegawai;
use App\Models\PegawaiAbsen;
use Carbon\Carbon;

class KegiatanInputController extends Controller
{
    public function store(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'tanggal'     => 'nullable|date',
            'kegiatan'    => 'required|string|max:1000',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required',
            'tempat'      => 'nullable|string|max:100',
            'jenis'       => 'nullable|integer',
            'foto'        => 'nullable|file|mimes:jpg,jpeg,png,webp,heic,heif|max:20480',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Sesi berakhir, silakan login kembali.'], 401);
        }

        // Tanggal fleksibel: gunakan tanggal yang dipilih pengguna atau default ke hari ini
        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)->toDateString()
            : Carbon::today()->toDateString();

        $isAdmin = ($user && $user->isAdmin());
        $isBebasAbsen = $isAdmin || ($user && $user->isDinkesProvJabar());

        // Cari ID absen masuk pada tanggal tersebut untuk ditautkan
        $absenMasuk = PegawaiAbsen::where('id_pegawai', $user->id)
            ->where('tanggal', $tanggal)
            ->where('jenis', 'masuk')
            ->first();

        // Validasi wajib absen masuk: Jika belum absen masuk pada tanggal tersebut dan bukan admin/Dinkes Prov Jabar, tolak input
        if (!$absenMasuk && !$isBebasAbsen) {
            $tglFormat = Carbon::parse($tanggal)->translatedFormat('d F Y');
            return response()->json([
                'success'       => false,
                'has_not_absen' => true,
                'message'       => "Anda belum melakukan Absen Masuk pada tanggal {$tglFormat}. Sesuai ketentuan kedisiplinan kerja, Anda wajib melakukan presensi masuk terlebih dahulu sebelum dapat menginput kegiatan harian.",
            ], 422);
        }

        $namaFile = null;
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $namaFile = md5(microtime() . $user->id . rand(100, 999)) . '.jpg';
            $request->file('foto')->storeAs('kegiatan', $namaFile, 'public');
        }

        // Pastikan format jam valid (H:i atau H:i:s)
        $jamMulai = strlen($request->jam_mulai) === 5 ? $request->jam_mulai . ':00' : $request->jam_mulai;
        $jamSelesai = strlen($request->jam_selesai) === 5 ? $request->jam_selesai . ':00' : $request->jam_selesai;

        $kegiatan = KegiatanPegawai::create([
            'tanggal'        => $tanggal,
            'kegiatan'       => $request->kegiatan,
            'nama_disave'    => $namaFile,
            'id_absen_masuk' => $absenMasuk ? $absenMasuk->id : 0,
            'id_user'        => $user->id,
            'verif'          => 0,
            'jam_mulai'      => $jamMulai,
            'jam_selesai'    => $jamSelesai,
            'tempat'         => $request->tempat ?: '-',
            'jenis'          => (int)($request->jenis ?: 1),
            'awal_daftar'    => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kegiatan untuk tanggal ' . Carbon::parse($tanggal)->translatedFormat('d F Y') . ' berhasil disimpan!',
            'data'    => $kegiatan,
        ]);
    }
}
