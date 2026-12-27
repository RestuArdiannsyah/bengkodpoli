# Poliklinik App

Aplikasi manajemen klinik berbasis web dengan Laravel 13. Mendukung tiga role: **Admin**, **Dokter**, dan **Pasien**.

## Fitur & Menu

### Admin
| Menu | Fitur | Status |
|------|-------|--------|
| Dashboard | Ringkasan data klinik | ✅ |
| Poli | CRUD data poli / spesialisasi | ✅ |
| Dokter | CRUD data dokter + assign poli | ✅ |
| Pasien | CRUD data pasien | ✅ |
| Obat | CRUD data obat + harga | ✅ |

### Dokter
| Menu | Fitur | Status |
|------|-------|--------|
| Dashboard | Halaman sambutan dokter | ✅ |
| Jadwal Periksa | CRUD jadwal praktik per hari | ✅ |
| Periksa Pasien | Input hasil pemeriksaan + resep obat | ✅ |
| Riwayat Pasien | Histori pemeriksaan & detail pasien | ✅ |

### Pasien
| Menu | Fitur | Status |
|------|-------|--------|
| Dashboard | Halaman sambutan pasien | ✅ |
| Pendaftaran Periksa | Pendaftaran ke poli & jadwal dokter | ✅ |
| Riwayat Pendaftaran | Histori pendaftaran (urut terbaru), status, & detail pemeriksaan (catatan, obat, total biaya) | ✅ |

> ✅ Sudah tersedia &nbsp;|&nbsp; 🚧 Belum diimplementasikan

## Progres UAS Capstone

### A. Riwayat Pendaftaran Poli — Selesai

- **Rute:** `routes/web.php` mendaftarkan `pasien.riwayat.index` (`GET /pasien/riwayat`) dan `pasien.riwayat.show` (`GET /pasien/riwayat/{id}`) di dalam grup `auth` dan `role:pasien`.
- **Controller:** `app/Http/Controllers/Pasien/RiwayatPoliController.php` mengambil pendaftaran berdasarkan ID pasien yang sedang login dan mengurutkannya berdasarkan waktu pendaftaran terbaru. Controller memuat relasi jadwal, dokter, poli, dan pemeriksaan untuk halaman riwayat.
- **Halaman riwayat:** `resources/views/pasien/riwayat/index.blade.php` menampilkan nama poli, dokter, hari/jam jadwal, waktu pendaftaran, nomor antrian, serta status pemeriksaan. Tombol **Detail** hanya muncul untuk pendaftaran yang sudah diperiksa.
- **Halaman detail:** `resources/views/pasien/riwayat/show.blade.php` menampilkan informasi pendaftaran, catatan dokter, daftar obat, dan total biaya.
- **Pembatasan akses:** pencarian detail dibatasi pada pendaftaran milik pasien yang login. Jika pendaftaran belum diperiksa, pasien diarahkan kembali ke halaman riwayat dengan pesan error.
- **Pengujian:** `tests/Feature/Pasien/RiwayatPoliTest.php` menguji urutan dan kepemilikan riwayat, detail pemeriksaan selesai, serta penolakan akses ke detail yang belum diperiksa atau milik pasien lain.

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
```

## Catatan Dev

- Seluruh link sidebar untuk role **Admin**, **Dokter**, dan **Pasien** sudah terdaftar di `routes/web.php`.
- Field nama pengguna di DB adalah `nama`, bukan `name` (default Laravel).
- Biaya pemeriksaan pada `PeriksaPasienController` otomatis menambahkan jasa pemeriksaan sebesar `Rp 150.000` ke total harga obat.

## Lisensi

[MIT](https://opensource.org/licenses/MIT)
