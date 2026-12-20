# 🚀 Migrasi ke Laravel 11 — Sistem Presensi Pegawai

## Ringkasan
Migrasi penuh dari aplikasi PHP procedural ke **Laravel 11** dengan tampilan modern berbasis **Livewire 3 + Alpine.js + Tailwind CSS v3**. Database `pegawai_dinkes` tetap digunakan tanpa perubahan skema.

---

## Status Pengerjaan

- ✅ **Fase 1 (Fondasi & Auth)**: Selesai.
- ✅ **Fase 2 (Modul Data Pegawai)**: Selesai. Komponen Livewire reaktif dengan fitur pencarian dan filter Instansi.
- 🚧 **Fase 3 (Modul Absensi & Cuti)**: Tahap Perencanaan.

---

## Rencana Fase 3: Modul Absensi & Cuti

Fase ini bertujuan untuk menghidupkan fitur inti presensi (Absensi) dan manajemen Cuti Pegawai menggunakan komponen **Livewire** agar lebih modern dan cepat.

### 1. Modul Absensi (Kehadiran)
Tujuan utama modul ini adalah melihat rekap dan log presensi pegawai sehari-hari.
- **Model & Database**: Menggunakan tabel `pegawai_absen` (log presensi masuk/keluar) dan `jenis_absen`.
- **Fitur Utama**:
  - Halaman Index Absensi dengan Tabel Data.
  - Filter rentang waktu (Tanggal Awal - Tanggal Akhir).
  - Filter spesifik berdasarkan Nama / NIP Pegawai.
  - Tampilan modern dengan status "Masuk" (Hijau) / "Keluar" (Merah) yang jelas.

### 2. Modul Manajemen Cuti
Tujuan utama modul ini adalah mengelola pengajuan dan riwayat cuti.
- **Model & Database**: Menggunakan tabel `pengajuan_cuti`, `cuti`, `jenis_cuti`.
- **Fitur Utama**:
  - Halaman Index Pengajuan Cuti.
  - Fitur "Tambah Pengajuan Cuti" menggunakan Modal Pop-up (seperti pada modul Pegawai).
  - Aksi Persetujuan/Penolakan (Approve/Reject) jika diperlukan.

---

## User Review Required

> [!IMPORTANT]
> **Persetujuan Prioritas Pengerjaan**
> Karena Fase 3 ini lumayan besar, saya mengusulkan kita selesaikan **Modul Absensi** terlebih dahulu secara menyeluruh (Tabel & Filter Rentang Waktu), baru setelah itu beranjak ke **Modul Cuti**. Apakah Anda setuju dengan pendekatan ini?

> [!NOTE]
> Setelah Anda menyetujui rencana Fase 3 ini (klik tombol **Proceed/Lanjutkan**), saya akan langsung memulai pembuatan Model dan Livewire component untuk halaman **Absensi**.