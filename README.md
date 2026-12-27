# Poliklinik App

Aplikasi manajemen klinik berbasis web dengan Laravel 13. Mendukung tiga role: **Admin**, **Dokter**, dan **Pasien**.

## Fitur & Menu

### Admin
- **Dashboard Admin:** halaman utama untuk mengakses fitur pengelolaan klinik.
- **Manajemen Poli:** menambah, melihat, mengubah, dan menghapus data poli.
- **Manajemen Dokter:** mengelola data dokter dan menetapkan poli tempat dokter bertugas.
- **Manajemen Pasien:** mengelola data pasien.
- **Manajemen Obat:** mengelola data obat, termasuk nama, kemasan, stok, dan harga.
- **Export Data:** mengunduh daftar dokter, pasien, dan obat dalam format Excel atau PDF.
- **Profil:** melihat informasi akun dan mengganti password.

### Dokter
- **Dashboard Dokter:** halaman utama untuk dokter.
- **Jadwal Periksa:** mengatur jadwal praktik berdasarkan hari dan jam.
- **Periksa Pasien:** melihat pasien yang terdaftar, mencatat hasil pemeriksaan, dan memberikan resep obat.
- **Riwayat Pasien:** melihat riwayat pemeriksaan serta detail pemeriksaan pasien.
- **Profil:** melihat informasi akun dan mengganti password.

### Pasien
- **Dashboard Pasien:** halaman utama untuk pasien.
- **Pendaftaran Periksa:** memilih poli dan jadwal dokter untuk mendaftar pemeriksaan.
- **Riwayat Pendaftaran:** melihat pendaftaran milik sendiri, urut dari yang terbaru, beserta nomor antrian dan status pemeriksaan. Detail pemeriksaan yang sudah selesai memuat catatan dokter, obat, dan total biaya.
- **Profil:** melihat informasi akun dan mengganti password.

## Progres UAS Capstone

### A. Riwayat Pendaftaran Poli — Selesai

- **Rute:** `routes/web.php` mendaftarkan `pasien.riwayat.index` (`GET /pasien/riwayat`) dan `pasien.riwayat.show` (`GET /pasien/riwayat/{id}`) di dalam grup `auth` dan `role:pasien`.
- **Controller:** `app/Http/Controllers/Pasien/RiwayatPoliController.php` mengambil pendaftaran berdasarkan ID pasien yang sedang login dan mengurutkannya berdasarkan waktu pendaftaran terbaru. Controller memuat relasi jadwal, dokter, poli, dan pemeriksaan untuk halaman riwayat.
- **Halaman riwayat:** `resources/views/pasien/riwayat/index.blade.php` menampilkan nama poli, dokter, hari/jam jadwal, waktu pendaftaran, nomor antrian, serta status pemeriksaan. Tombol **Detail** hanya muncul untuk pendaftaran yang sudah diperiksa.
- **Halaman detail:** `resources/views/pasien/riwayat/show.blade.php` menampilkan informasi pendaftaran, catatan dokter, daftar obat, dan total biaya.
- **Pembatasan akses:** pencarian detail dibatasi pada pendaftaran milik pasien yang login. Jika pendaftaran belum diperiksa, pasien diarahkan kembali ke halaman riwayat dengan pesan error.
- **Pengujian:** `tests/Feature/Pasien/RiwayatPoliTest.php` menguji urutan dan kepemilikan riwayat, detail pemeriksaan selesai, serta penolakan akses ke detail yang belum diperiksa atau milik pasien lain.

### B. Export Excel dan PDF — Selesai

- **Halaman admin:** halaman manajemen dokter, pasien, dan obat menyediakan tombol ekspor Excel dan PDF.
- **Excel:** memakai `maatwebsite/excel` (Laravel Excel 4) melalui kelas di `app/Exports/` untuk menghasilkan file `.xlsx`.
- **PDF:** memakai `barryvdh/laravel-dompdf` untuk merender tabel melalui template `resources/views/admin/exports/table.blade.php` dan mengunduhnya sebagai PDF.
- **Data dan akses:** rute ekspor di `routes/web.php` dibatasi untuk admin; data dokter, pasien, dan obat diekspor sesuai kolom manajemen. Ekspor obat mencakup stok dan harga.
- **Stok obat:** kolom `stok` didefinisikan pada `database/migrations/2026_09_29_040004_create_obat_table.php` dengan nilai awal `0`; stok dapat diatur pada form tambah/edit obat.
- **Pengujian:** `tests/Feature/AdminExportTest.php` mencakup unduhan enam format/jenis data, pembatasan akses, dan validasi penyimpanan stok.

### C. Ganti Password Tiap Role — Selesai

- **Rute:** `routes/web.php` menyediakan `profile.edit` (`GET /profile`) dan `profile.password.update` (`PUT /profile/password`) untuk semua pengguna yang sudah login.
- **Controller:** `app/Http/Controllers/ProfileController.php` memvalidasi password lama, password baru minimal 6 karakter, serta konfirmasi password baru. Password hanya disimpan jika password lama benar dan konfirmasi cocok; penyimpanannya menggunakan cast `hashed` di `app/Models/User.php`.
- **Halaman profil:** `resources/views/profile/edit.blade.php` menampilkan nama, email, role, dan form dengan tiga kolom password. Pesan validasi ditampilkan di bawah kolom terkait, sedangkan pesan sukses ditampilkan oleh `resources/views/components/layouts/app.blade.php`.
- **Navigasi:** `resources/views/components/partials/sidebar.blade.php` menyediakan tautan Profil untuk setiap role dan tetap menampilkan menu sesuai role ketika halaman profil dibuka.
- **Pengujian:** `tests/Feature/ProfileControllerTest.php` menguji akses semua role, pergantian password, validasi password lama, panjang dan konfirmasi password baru, serta akses tanpa login.

## Tech Stack

- PHP ^8.3 + Laravel ^13
- Tailwind CSS v4 + DaisyUI v5
- SQLite (default) / MySQL
- Vite

## Instalasi

```bash
git clone https://github.com/username/poliklinik-app.git
cd poliklinik-app

composer install
cp .env.example .env
php artisan key:generate

# Buat file SQLite (skip jika pakai MySQL)
New-Item -ItemType File -Path database/database.sqlite  # Windows
# touch database/database.sqlite                        # Linux/macOS

php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Atau pakai shortcut Composer:

```bash
composer run setup  # install + migrate + build
composer run dev    # jalankan PHP server + Vite
```

## Akun Default

| Role   | Email              | Password |
|--------|--------------------|----------|
| Admin  | admin@gmail.com    | admin    |
| Dokter | dokter@gmail.com   | dokter   |
| Pasien | pasien@gmail.com   | pasien   |

> Ganti semua password sebelum deploy ke production.

## Struktur Role

```
/admin/*   → role: admin   → redirect ke /admin/dashboard
/dokter/*  → role: dokter  → redirect ke /dokter/dashboard
/pasien/*  → role: pasien  → redirect ke /pasien/dashboard
```

Akses di luar role akan menghasilkan **403 Unauthorized**.

## MySQL (opsional)

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=poliklinik_db
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan ulang: `php artisan migrate --seed`

## Pengujian

```bash
php artisan test
# Atau jalankan test spesifik fitur riwayat pasien:
php artisan test --filter=RiwayatPoliTest
# Pengujian fitur ganti password:
php artisan test --filter=ProfileControllerTest
# Pengujian ekspor admin dan stok obat:
php artisan test --filter=AdminExportTest
```

## Catatan Dev

- Seluruh link sidebar untuk role **Admin**, **Dokter**, dan **Pasien** sudah terdaftar di `routes/web.php`.
- Field nama pengguna di DB adalah `nama`, bukan `name` (default Laravel).
- Biaya pemeriksaan pada `PeriksaPasienController` otomatis menambahkan jasa pemeriksaan sebesar `Rp 150.000` ke total harga obat.

## Lisensi

[MIT](https://opensource.org/licenses/MIT)
