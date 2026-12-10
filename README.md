# LabPulse — Sistem Pencatatan Kerusakan Lab (ILMS)

**LabPulse (Integrated Lab Monitoring System)** adalah aplikasi web berbasis **Laravel 12** untuk mencatat, memantau, dan menindaklanjuti laporan kerusakan perangkat serta fasilitas di laboratorium komputer secara terpusat.

Pelapor (mahasiswa/dosen/pengguna lab) dapat mengirim laporan kerusakan tanpa harus login dan langsung mendapatkan kode tiket unik, sedangkan teknisi/admin dapat masuk untuk memperbarui status penanganan, mengedit data laporan, serta mencetak rekap.

---

## Fitur Utama

### Akses Publik (Pelapor / Mahasiswa)
- **Daftar & Pencarian Laporan (`/`, `/laporan`):** Melihat ringkasan metrik laporan (`total`, `menunggu`, `proses`, `selesai`, `ditolak`, `urgent`) serta mencari dan memfilter laporan berdasarkan kata kunci, status, kategori, laboratorium, dan tingkat urgensi.
- **Form Pelaporan Kerusakan (`/laporan/create`):** Mengirim laporan kerusakan lengkap dengan:
  - Identitas pelapor (`nama_pelapor`, serta opsional `nim_nip` dan `kontak`).
  - Lokasi lab (`Lab Komputer RPL 1`, `Lab Komputer RPL 2`, `Lab Jaringan & TKJ`, `Lab Multimedia & Desain`, `Lab Pemrograman Web`, `Lab Hardware & IoT`).
  - Nomor perangkat (`PC-01` s.d. `PC-30`, atau fasilitas seperti `Proyektor Utama`, `Switch Rack 01`, `Router Lab`, `AC Ruang Lab`, `Stop Kontak / Kelistrikan`).
  - Kategori (`hardware`, `software`, `jaringan`, `fasilitas`) dan tingkat urgensi (`rendah`, `sedang`, `tinggi`).
  - Unggahan foto bukti kerusakan (`.jpg`, `.jpeg`, `.png`, `.webp`, maksimal **4 MB**).
- **Kode Tiket Otomatis:** Setiap laporan baru otomatis mendapat kode unik berformat `LAB-YYYYMMDD-XXXX`.
- **Denah Visual Lab (`/denah`):** Tampilan denah interaktif unit perangkat lab (`PC-01` s.d. `PC-30`) untuk memantau kondisi dan riwayat kerusakan per unit.
- **Detail Laporan (`/laporan/{id}`):** Halaman detail informasi laporan, foto kerusakan, serta catatan tindak lanjut petugas.

### Akses Teknisi / Admin (Wajib Login)
- **Autentikasi (`/login`, `/logout`):** Proteksi fitur pengelolaan menggunakan middleware `auth`.
- **Manajemen Status & Tindak Lanjut:** Mengubah status laporan (`menunggu`, `proses`, `selesai`, `ditolak`), menambahkan catatan petugas, dan mencatat tanggal selesai.
- **Edit & Hapus Laporan:** Memperbarui detail laporan atau menghapus laporan yang tidak valid.
- **Cetak Rekap Laporan (`/laporan/cetak`):** Tampilan ringkasan laporan kerusakan yang siap dicetak.

---

## Teknologi yang Digunakan

- **Backend:** PHP ^8.2, Laravel ^12.0
- **Frontend:** Blade Templates, Tailwind CSS ^4.0, Vite ^7.0
- **Database:** SQLite (default) atau MySQL
- **Testing:** Pest ^3.8 (`pestphp/pest-plugin-laravel`)

---

## Prasyarat

Pastikan perangkat Anda sudah terpasang:
- **PHP >= 8.2** (dengan ekstensi umum Laravel dan ekstensi `gd` aktif jika ingin menjalankan test upload gambar)
- **Composer**
- **Node.js & npm**

---

## Cara Instalasi & Menjalankan Lokal

1. **Clone repository:**
   ```bash
   git clone https://github.com/NidiWibi/Integratted-Lab-Monitoring-System-ILMS.git
   cd Integratted-Lab-Monitoring-System-ILMS
   ```

2. **Install dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment & application key:**
   - Linux/macOS:
     ```bash
     cp .env.example .env
     ```
   - Windows (PowerShell):
     ```powershell
     Copy-Item .env.example .env
     ```
   Lalu generate key:
   ```bash
   php artisan key:generate
   ```
   > **Catatan Database:** Secara default `.env` menggunakan SQLite. Pastikan file `database/database.sqlite` tersedia (jika belum ada, buat file kosong tersebut) atau ubah konfigurasi `DB_*` di `.env` jika menggunakan MySQL.

4. **Jalankan migrasi, seeder, dan symbolic link storage:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
   Perintah `storage:link` diperlukan agar foto bukti kerusakan di `storage/app/public` dapat diakses dari browser.

5. **Jalankan aplikasi:**
   - **Mode development** (menjalankan `serve`, `queue`, `pail`, dan `vite` sekaligus):
     ```bash
     composer run dev
     ```
   - **Mode manual / produksi lokal:**
     ```bash
     npm run build
     php artisan serve
     ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Akun Teknisi Default

Seeder `AdminUserSeeder` membuat satu akun teknisi default untuk login di `/login`:

| Field | Nilai |
| --- | --- |
| **Email** | `teknisi@labpulse.test` |
| **Password** | `password` |

---

## Ringkasan Route Utama

| Method | URI | Akses | Fungsi |
| --- | --- | --- | --- |
| `GET` | `/` atau `/laporan` | Publik | Daftar laporan, filter, dan metrik |
| `GET` | `/denah` | Publik | Denah visual perangkat lab |
| `GET` | `/laporan/create` | Publik | Form buat laporan baru |
| `POST` | `/laporan` | Publik | Simpan laporan baru |
| `GET` | `/laporan/{laporan}` | Publik | Detail laporan kerusakan |
| `GET` / `POST` | `/login` | Guest | Halaman & proses login teknisi |
| `POST` | `/logout` | Auth | Logout teknisi |
| `GET` | `/laporan/cetak` | Auth | Halaman cetak rekap laporan |
| `PATCH` | `/laporan/{laporan}/status` | Auth | Ubah status penanganan laporan |
| `GET` / `PUT` / `PATCH` | `/laporan/{laporan}/edit` | Auth | Edit data laporan |
| `DELETE` | `/laporan/{laporan}` | Auth | Hapus laporan |

---

## Struktur Direktori Penting

- `app/Models/LaporanKerusakan.php` — Model utama laporan, generator kode tiket `LAB-YYYYMMDD-XXXX`, serta daftar lab, perangkat, kategori, urgensi, dan status.
- `app/Http/Controllers/LaporanKerusakanController.php` — Logika CRUD, filter, upload foto, denah, ubah status, dan cetak rekap.
- `app/Http/Controllers/AuthController.php` — Autentikasi teknisi/admin.
- `database/migrations/` — Skema tabel `users` dan `laporan_kerusakans`.
- `database/seeders/` — `AdminUserSeeder` dan `LaporanKerusakanSeeder`.
- `resources/views/` — Tampilan Blade (layout, login, daftar/form/detail/cetak laporan, dan denah).
- `tests/` — Pengujian fitur dan unit menggunakan Pest.

---

## Menjalankan Pengujian

Jalankan seluruh test suite dengan perintah:

```bash
php artisan test
```

> **Catatan:** Pastikan ekstensi PHP `gd` aktif jika menjalankan test yang membuat gambar tiruan (`UploadedFile::fake()->image(...)`).

---

## Struktur Branch Tim

| Branch | Fokus Pekerjaan |
| --- | --- |
| `main` | Branch utama hasil integrasi seluruh fitur |
| `dev-anggota3` | Migrasi database, factory, seeder, autentikasi teknisi (`User`, `AuthController`), dan Pest feature tests |
| `dev-anggota2` | Model `LaporanKerusakan`, generator kode tiket, controller CRUD, validasi, upload foto, dan tampilan cetak |
| `dev-anggota1` | Antarmuka Blade (`layouts/app`, `login`, CRUD views) dan denah visual perangkat (`/denah`) |
