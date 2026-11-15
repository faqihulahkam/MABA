# SIM-Pondok — Sistem Informasi Manajemen Pondok Pesantren

Aplikasi web berbasis **Laravel 12 + Livewire 4 + Flux UI** untuk manajemen pondok pesantren secara menyeluruh.

---

## 🌐 Akses Lokal

| Info | Nilai |
|------|-------|
| URL  | **http://maba_2026.test** |
| Email Admin | `admin@pondok.id` |
| Password | `password` |

Akun demo lainnya (semua password: `password`):

| Peran | Email |
|-------|-------|
| Ustaz | `ustaz.muhaimin@pondok.id` |
| Ustaz | `ustaz.ridwan@pondok.id` |
| Wali Santri | `wali.bambang@pondok.id` |

---

## ✨ Fitur & Modul

| Modul | URL | Deskripsi |
|-------|-----|-----------|
| Dashboard | `/dashboard` | Statistik, setoran tahfidz terbaru, kapasitas kamar |
| Data Santri | `/santri` | CRUD santri, filter status/kelas, alokasi kamar |
| Kamar & Asrama | `/kamar` | Manajemen kamar, kapasitas, alokasi santri |
| Pendaftaran (PSB) | `/pendaftaran` | Pendaftaran santri baru, seleksi, ubah status |
| Tahfidz Qur'an | `/tahfidz` | Rekam setoran hafalan, filter per santri/surah |
| Jadwal & KBM | `/akademik` | Jadwal pelajaran, mata pelajaran, input nilai |
| Presensi Santri | `/absensi` | Absensi harian per kegiatan (grid semua santri) |
| Keuangan & SPP | `/keuangan` | Tagihan, verifikasi pembayaran, filter status |
| Kedisiplinan & BK | `/kedisiplinan` | Catat pelanggaran, tindak pembinaan |
| Pengumuman & Berita | `/informasi` | Kelola pengumuman, berita, dan publikasi |

---

## 🛠️ Stack Teknologi

- **Backend:** Laravel 12, PHP 8.4
- **Frontend:** Livewire 4 (Volt SFC), Flux UI, Alpine.js, Tailwind CSS v4
- **Database:** MySQL (88 tabel)
- **Auth:** Laravel Fortify + Passkeys
- **Testing:** Pest PHP (58 tests)

---

## 🚀 Setup Lokal

```bash
# Install dependencies
composer install
npm install

# Environment
cp .env.example .env
php artisan key:generate

# Database
php artisan migrate --seed

# Tambah data demo (opsional)
php artisan db:seed --class=DemoDataSeeder

# Build assets
npm run build

# Atau mode development
composer run dev
```

---

## 🧪 Testing

```bash
# Jalankan semua test
php artisan test --compact

# Filter test spesifik
php artisan test --filter=PondokPages
```

---

## 📁 Struktur Utama

```
app/
├── Http/Controllers/DashboardController.php
├── Livewire/Actions/Logout.php
└── Models/                          # 31 model Eloquent

database/
├── migrations/                      # 22 migrasi
└── seeders/
    ├── DatabaseSeeder.php           # Data awal
    └── DemoDataSeeder.php           # Data demo tambahan

resources/views/pages/pondok/
├── ⚡santri.blade.php
├── ⚡kamar.blade.php
├── ⚡pendaftaran.blade.php
├── ⚡tahfidz.blade.php
├── ⚡akademik.blade.php
├── ⚡absensi.blade.php
├── ⚡keuangan.blade.php
├── ⚡kedisiplinan.blade.php
└── ⚡informasi.blade.php

routes/web.php                       # Route Livewire semua modul
```

---

## 📝 Catatan Pengembangan

- Semua halaman modul dilindungi middleware `auth` + `verified`
- Komponen Livewire menggunakan format **Single-File Component (SFC)** (Volt-style anonymous class)
- Format kode diatur dengan **Laravel Pint**
- Data santri demo: **10 santri aktif**, 3 kamar, 3 kelas, 5 pendaftar PSB

