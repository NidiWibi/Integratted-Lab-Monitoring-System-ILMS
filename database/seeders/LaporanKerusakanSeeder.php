<?php

namespace Database\Seeders;

use App\Models\LaporanKerusakan;
use Illuminate\Database\Seeder;

// [Anggota 3 | dev-anggota3] Task: Seeder 9 data contoh laporan kerusakan lab
class LaporanKerusakanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sampleReports = [
            [
                'kode_laporan' => 'LAB-20261020-0001',
                'nama_pelapor' => 'Ahmad Fauzi',
                'nim_nip' => '2205011024',
                'kontak' => '081234567890',
                'nama_lab' => 'Lab Komputer RPL 1',
                'nomor_perangkat' => 'PC-04',
                'kategori' => 'hardware',
                'tingkat_urgensi' => 'tinggi',
                'deskripsi' => 'Layar monitor berkedip-kedip dan tiba-tiba blank hitam setelah 5 menit dinyalakan. Kabel HDMI sudah dicoba kencangkan tapi tetap sama.',
                'status' => 'proses',
                'nama_petugas' => 'Rian Hidayat (Teknisi)',
                'catatan_petugas' => 'Kabel HDMI sudah diganti baru, sedang dalam pengujian kestabilan GPU.',
                'created_at' => now()->subHours(5),
            ],
            [
                'kode_laporan' => 'LAB-20261020-0008',
                'nama_pelapor' => 'Rizky Ramadhan',
                'nim_nip' => '2205011050',
                'kontak' => '082211334455',
                'nama_lab' => 'Lab Komputer RPL 1',
                'nomor_perangkat' => 'PC-01',
                'kategori' => 'hardware',
                'tingkat_urgensi' => 'tinggi',
                'deskripsi' => 'CPU mati total tidak mau menyala saat tombol power ditekan. Kipas power supply tidak berputar.',
                'status' => 'menunggu',
                'nama_petugas' => null,
                'catatan_petugas' => null,
                'created_at' => now()->subHours(1),
            ],
            [
                'kode_laporan' => 'LAB-20261020-0009',
                'nama_pelapor' => 'Anisa Rahma',
                'nim_nip' => '2205011077',
                'kontak' => '085811223399',
                'nama_lab' => 'Lab Komputer RPL 1',
                'nomor_perangkat' => 'PC-06',
                'kategori' => 'software',
                'tingkat_urgensi' => 'sedang',
                'deskripsi' => 'Windows error boot loop setelah update otomatis.',
                'status' => 'selesai',
                'nama_petugas' => 'Dimas Pratama',
                'catatan_petugas' => 'Sudah dilakukan startup repair dan rollback update Windows. Sistem kembali normal.',
                'tanggal_selesai' => now()->subHours(3),
                'created_at' => now()->subDay(),
            ],
            [
                'kode_laporan' => 'LAB-20261020-0002',
                'nama_pelapor' => 'Siti Nurhaliza',
                'nim_nip' => '2205011088',
                'kontak' => '085712345678',
                'nama_lab' => 'Lab Jaringan & TKJ',
                'nomor_perangkat' => 'PC-12',
                'kategori' => 'jaringan',
                'tingkat_urgensi' => 'sedang',
                'deskripsi' => 'Konektor RJ-45 longgar, indikator LAN di belakang CPU sering mati sendiri dan IP address sering Unidentified Network.',
                'status' => 'menunggu',
                'nama_petugas' => null,
                'catatan_petugas' => null,
                'created_at' => now()->subHours(2),
            ],
            [
                'kode_laporan' => 'LAB-20261020-0003',
                'nama_pelapor' => 'Budi Santoso',
                'nim_nip' => '2205011045',
                'kontak' => '082198765432',
                'nama_lab' => 'Lab Multimedia & Desain',
                'nomor_perangkat' => 'PC-08',
                'kategori' => 'software',
                'tingkat_urgensi' => 'tinggi',
                'deskripsi' => 'Aplikasi Adobe Illustrator dan Blender force-close setiap kali melakukan rendering 3D. Muncul notifikasi "Out of Memory Exception".',
                'status' => 'proses',
                'nama_petugas' => 'Dimas Pratama',
                'catatan_petugas' => 'Sedang dilakukan pengecekan alokasi Virtual Memory dan update driver GPU Nvidia.',
                'created_at' => now()->subHours(8),
            ],
            [
                'kode_laporan' => 'LAB-20261020-0004',
                'nama_pelapor' => 'Dwi Astuti',
                'nim_nip' => '2205011033',
                'kontak' => '087811223344',
                'nama_lab' => 'Lab Pemrograman Web',
                'nomor_perangkat' => 'PC-19',
                'kategori' => 'hardware',
                'tingkat_urgensi' => 'rendah',
                'deskripsi' => 'Tombol spasi dan huruf "E" pada keyboard wireless macet / terasa keras saat ditekan.',
                'status' => 'selesai',
                'nama_petugas' => 'Rian Hidayat (Teknisi)',
                'catatan_petugas' => 'Keyboard dibersihkan dari debu dan kotoran, keycaps sudah responsif normal kembali.',
                'tanggal_selesai' => now()->subHours(1),
                'created_at' => now()->subDay(),
            ],
            [
                'kode_laporan' => 'LAB-20261020-0005',
                'nama_pelapor' => 'Dr. Hendra Saputra, M.Kom',
                'nim_nip' => '198503152010121002',
                'kontak' => '081399887766',
                'nama_lab' => 'Lab Komputer RPL 2',
                'nomor_perangkat' => 'Proyektor Utama',
                'kategori' => 'fasilitas',
                'tingkat_urgensi' => 'tinggi',
                'deskripsi' => 'Lampu proyektor ruang lab redup dan berubah warna kekuningan, mengganggu proses perkuliahan presentasi materi.',
                'status' => 'menunggu',
                'nama_petugas' => null,
                'catatan_petugas' => null,
                'created_at' => now()->subMinutes(30),
            ],
            [
                'kode_laporan' => 'LAB-20261020-0006',
                'nama_pelapor' => 'Kevin Sanjaya',
                'nim_nip' => '2205011099',
                'kontak' => '089612344321',
                'nama_lab' => 'Lab Hardware & IoT',
                'nomor_perangkat' => 'PC-02',
                'kategori' => 'software',
                'tingkat_urgensi' => 'sedang',
                'deskripsi' => 'Driver Arduino IDE dan USB-to-Serial CH340 tidak terdeteksi saat board ESP32 dihubungkan ke port USB depan.',
                'status' => 'selesai',
                'nama_petugas' => 'Dimas Pratama',
                'catatan_petugas' => 'Driver CH340 dan CP210x sudah diinstal ulang, port USB depan bekerja normal.',
                'tanggal_selesai' => now()->subHours(6),
                'created_at' => now()->subDays(2),
            ],
            [
                'kode_laporan' => 'LAB-20261020-0007',
                'nama_pelapor' => 'Maya Indah',
                'nim_nip' => '2205011012',
                'kontak' => '081255667788',
                'nama_lab' => 'Lab Jaringan & TKJ',
                'nomor_perangkat' => 'Switch Rack 01',
                'kategori' => 'fasilitas',
                'tingkat_urgensi' => 'rendah',
                'deskripsi' => 'Kipas exhaust pendingin rack server berbunyi sangat bising dan bergetar.',
                'status' => 'ditolak',
                'nama_petugas' => 'Rian Hidayat (Teknisi)',
                'catatan_petugas' => 'Bukan kerusakan perangkat, getaran wajar karena fan speed otomatis naik saat suhu ruangan tinggi. AC lab sudah disetel ke 20 derajat.',
                'created_at' => now()->subDays(3),
            ],
        ];

        foreach ($sampleReports as $report) {
            LaporanKerusakan::create($report);
        }
    }
}
