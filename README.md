# SIMAS — Sistem Manajemen Kegiatan Sekolah

> Aplikasi manajemen kegiatan berbasis web menggunakan **Laravel 12** dengan fitur absensi QR Code, validasi GPS real-time, dan laporan kehadiran.

---

## Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 12.x |
| Database | MySQL 8.x |
| Styling | Tailwind CSS 3.x (via CDN) |
| QR Scanner | Html5QrcodeScanner (CDN) |
| Map | Leaflet.js (CDN) |
| Chart | Chart.js (CDN) |
| Alert | SweetAlert2 (CDN) |
| Icons | Material Symbols Outlined |
| QR Generate | simplesoftwareio/simple-qrcode |

---

## Fitur Utama

- **Multi-role**: Admin, Pengurus, Anggota
- **QR Code Absensi**: Generate otomatis saat kegiatan dibuat
- **Validasi GPS (Haversine)**: Cek radius lokasi saat absensi
- **Dashboard Dinamis**: Berbeda per role, data real dari database
- **Chart.js**: Tren kehadiran 7 hari & distribusi status kegiatan
- **Leaflet Map**: Picker lokasi saat buat/edit kegiatan
- **Export CSV**: Laporan absensi dengan filter lengkap
- **Responsive**: Mobile-first, sidebar hamburger

---

## Persyaratan Sistem

- PHP >= 8.2
- Composer >= 2.x
- MySQL >= 8.0
- Extension: `php-gd` atau `php-imagick` (untuk QR PNG, opsional — SVG tidak butuh ini)
- Extension: `php-mbstring`, `php-xml`, `php-zip`, `php-curl`

---

## Instalasi

### 1. Clone / Copy Project

```bash
# Jika dari Git:
git clone https://github.com/yourusername/simas.git
cd simas

# Atau langsung masuk ke folder project
cd simas
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
# Salin file .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simas_db       # Ganti dengan nama database Anda
DB_USERNAME=root            # Ganti dengan username MySQL Anda
DB_PASSWORD=                # Ganti dengan password MySQL Anda
```

Buat database di MySQL:

```sql
CREATE DATABASE simas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Jalankan Migration & Seeder

```bash
# Migration semua tabel
php artisan migrate

# Isi data dummy (demo accounts + kegiatan + absensi)
php artisan db:seed
```

### 6. Storage Link (untuk QR Code)

```bash
php artisan storage:link
```

### 7. Jalankan Server

```bash
php artisan serve
```

Akses di: **http://localhost:8000**

---

## Akun Demo

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@sekolah.id | password |
| Pengurus | pengurus1@sekolah.id | password |
| Anggota | anggota1@sekolah.id | password |

---

## Panduan Testing Fitur

### Login & Role
1. Buka `http://localhost:8000`
2. Gunakan tombol demo di halaman login atau isi manual
3. Perhatikan perbedaan tampilan dashboard per role

### Buat Kegiatan (Admin / Pengurus)
1. Login sebagai `pengurus1@sekolah.id`
2. Klik **Kegiatan** → **Buat Kegiatan**
3. Isi judul, tanggal, waktu
4. Klik peta untuk set lokasi (atau geser slider radius)
5. Set status ke **Aktif**
6. Submit → QR code otomatis di-generate

### Scan Absensi QR (Semua Role)
1. Login sebagai `anggota1@sekolah.id`
2. Buka **Scan Absensi**
3. Izinkan akses kamera dan lokasi GPS
4. Scan QR code dari halaman detail kegiatan (atau buka di tab terpisah)
5. Sistem validasi GPS otomatis

> **Tip testing local**: Di halaman detail kegiatan, salin URL link absensi dan buka di tab baru untuk simulasi scan tanpa kamera fisik.

### Uji Validasi GPS
- Jika lokasi di luar radius → muncul SweetAlert error dengan info jarak
- Jika sudah absen → muncul notifikasi "sudah absen"
- Jika di dalam radius → absensi berhasil + status hadir/terlambat

### Export Laporan (Admin / Pengurus)
1. Login sebagai `admin@sekolah.id`
2. Buka **Laporan**
3. Atur filter (kegiatan, status, range tanggal)
4. Klik **Export CSV**

### Manajemen User (Admin only)
1. Login sebagai `admin@sekolah.id`
2. Sidebar → **Manajemen User**
3. Tambah user baru via modal
4. Edit, nonaktifkan, atau hapus user

---

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/AuthController.php
│   │   ├── Admin/UserController.php
│   │   ├── KegiatanController.php
│   │   ├── AbsensiController.php
│   │   ├── DashboardController.php
│   │   └── LaporanController.php
│   ├── Middleware/
│   │   ├── RoleMiddleware.php
│   │   └── CheckKegiatanOwner.php
│   └── Requests/
│       ├── KegiatanRequest.php
│       └── AbsensiRequest.php
├── Models/
│   ├── User.php
│   ├── Kegiatan.php
│   ├── PesertaKegiatan.php
│   ├── Absensi.php
│   └── Tugas.php
└── Services/
    ├── QrCodeService.php
    ├── GeolocationService.php
    └── LaporanService.php

database/
├── migrations/
│   ├── ..._create_users_table.php
│   ├── ..._create_kegiatan_table.php
│   └── ..._create_supporting_tables.php
└── seeders/
    └── DatabaseSeeder.php

resources/views/
├── layouts/
│   ├── app.blade.php
│   └── auth.blade.php
├── auth/login.blade.php
├── dashboard/
│   ├── admin.blade.php
│   ├── pengurus.blade.php
│   └── anggota.blade.php
├── kegiatan/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── absensi/
│   ├── scan.blade.php
│   └── riwayat.blade.php
├── admin/users/
│   ├── index.blade.php
│   └── _form.blade.php
├── laporan/index.blade.php
└── errors/
    ├── 403.blade.php
    └── 404.blade.php
```

---

## Catatan Penting

### QR Code Generation
Package `simplesoftwareio/simple-qrcode` menggunakan format SVG secara default (tidak butuh GD extension). Jika ingin format PNG, pastikan `ext-gd` atau `ext-imagick` aktif di `php.ini`.

### GPS di Localhost
Browser modern memblokir Geolocation API di HTTP (non-HTTPS). Untuk testing lokal:
- Gunakan `localhost` (diizinkan browser)
- Atau gunakan Laravel Valet dengan HTTPS
- Atau gunakan `ngrok` untuk tunnel HTTPS

### Session Driver
Default session driver di `.env` adalah `database`. Pastikan sudah `php artisan migrate` sebelum login.

---

## Troubleshooting

| Masalah | Solusi |
|---------|--------|
| `SQLSTATE[HY000]` | Cek konfigurasi DB di `.env` |
| QR tidak muncul | Jalankan `php artisan storage:link` |
| GPS tidak aktif | Akses via `localhost` bukan `127.0.0.1` |
| `Class not found` | Jalankan `composer dump-autoload` |
| Error 500 | Cek `storage/logs/laravel.log`, pastikan `storage/` writable |
| Login gagal | Pastikan sudah `php artisan db:seed` |

---

## Lisensi

MIT License — dibuat untuk portofolio beasiswa internasional.
