# SKAPAT SMART

Sistem Informasi Penilaian dan Manajemen Siswa Terintegrasi.

## Deskripsi

Aplikasi Laravel 12 + Filament Admin untuk manajemen siswa, nilai, absensi, pelanggaran, prestasi, BK, pengajuan izin, notifikasi real-time, dan audit logs.

## Fitur Utama

- Multi user role: Admin, Wali Kelas, Guru Mapel, Siswa, Guru BK
- Master data: siswa, kelas, jurusan, guru, mapel, tahun ajaran, semester, hak akses
- Penilaian otomatis dengan kategori nilai
- Absensi, izin, pelanggaran, prestasi, konseling BK
- Audit log dan notifikasi
- Export PDF dan Excel
- Dark mode / Light mode
- Dashboard statistik dan monitoring progres

## Struktur Database

Termasuk tabel inti:
- users
- roles
- permissions
- siswa
- guru
- jurusan
- kelas
- mapel
- nilai
- absensi
- pelanggaran
- prestasi
- izin
- penanganan_bk
- dokumentasi_bk
- surat
- audit_logs
- notifications

## Setup Lokal

1. Salin contoh lingkungan:
   ```bash
   cp .env.example .env
   ```
2. Install dependensi Composer:
   ```bash
   php "C:\xampp\php\composer" install
   ```
3. Generate kunci aplikasi:
   ```bash
   php artisan key:generate
   ```
4. Atur koneksi database di `.env`.
5. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

> Catatan: saat ini environment mungkin berada di belakang proxy. Pastikan `http_proxy` dan `https_proxy` sudah diatur atau jalankan `composer install` dengan akses internet.
