# LabPulse — Sistem Pencatatan Kerusakan Lab (ILMS)

Aplikasi web berbasis **Laravel 12** untuk pencatatan, pemantauan, dan pengelolaan laporan kerusakan perangkat di laboratorium komputer (**Integrated Lab Monitoring System**).

## Fitur Utama

- **Pelaporan Kerusakan Publik:** Mahasiswa atau pelapor dapat mengirimkan laporan kerusakan perangkat (PC/Monitor/Keyboard/Mouse/Jaringan/dll.) lengkap dengan tingkat urgensi dan unggahan foto bukti.
- **Kode Tiket Otomatis:** Setiap laporan otomatis menghasilkan kode tiket unik dengan format `LAB-YYYYMMDD-XXXX`.
- **Denah Visual Lab (`/denah`):** Tampilan denah interaktif perangkat lab (PC 01–30) untuk memantau kondisi dan riwayat kerusakan per unit.
- **Autentikasi Teknisi / Admin (`/login` & `/logout`):** Proteksi halaman dan aksi pengelolaan laporan (ubah status, edit, hapus, dan cetak rekap) menggunakan middleware `auth`.
- **Cetak Rekap Laporan (`/laporan/cetak`):** Halaman ringkasan laporan kerusakan siap cetak.

## Teknologi yang Digunakan

- **Backend:** PHP ^8.2, Laravel ^12.0
- **Frontend:** Blade Templates, Tailwind CSS ^4.0, Vite ^7.0
- **Database:** SQLite (default) / MySQL
- **Testing:** Pest ^3.8 (`pestphp/pest-plugin-laravel`)

## Struktur Branch Tim

| Branch | Fokus Pekerjaan |
| --- | --- |
| `main` | Branch utama hasil integrasi seluruh fitur |
| `dev-anggota3` | Migrasi database, factory, seeder, autentikasi teknisi (`User`, `AuthController`), dan Pest feature tests |
| `dev-anggota2` | Model `LaporanKerusakan`, generator kode tiket, controller CRUD, validasi, upload foto, dan tampilan cetak |
| `dev-anggota1` | Antarmuka Blade (`layouts/app`, `login`, CRUD views) dan denah visual perangkat (`/denah`) |

## Cara Instalasi & Menjalankan Lokal

1. **Clone repository:**
   ```bash
   git clone https://github.com/NidiWibi/Integratted-Lab-Monitoring-System-ILMS.git
   cd Integratted-Lab-Monitoring-System-ILMS
   ```

2. **Install dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Migrasi & Seeding database:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Build aset & jalankan server:**
   ```bash
   npm run build
   php artisan serve
   ```
   Atau jalankan mode development sekaligus (`serve`, `queue`, `pail`, `vite`):
   ```bash
   composer run dev
   ```

## Akun Teknisi Default

Hasil dari `AdminUserSeeder`:
- **Email:** `teknisi@labpulse.test`
- **Password:** `password`

## Menjalankan Pengujian

```bash
php artisan test
```

> **Catatan:** Pastikan ekstensi PHP `gd` aktif jika menjalankan test yang membuat gambar tiruan (`UploadedFile::fake()->image(...)`).
