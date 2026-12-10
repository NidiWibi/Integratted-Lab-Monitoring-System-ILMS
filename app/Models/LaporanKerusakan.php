<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LaporanKerusakan extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kode_laporan',
        'nama_pelapor',
        'nim_nip',
        'kontak',
        'nama_lab',
        'nomor_perangkat',
        'kategori',
        'tingkat_urgensi',
        'deskripsi',
        'foto_kerusakan',
        'status',
        'catatan_petugas',
        'nama_petugas',
        'tanggal_selesai',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_selesai' => 'datetime',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function booted(): void
    {
        static::creating(function (LaporanKerusakan $laporan) {
            if (empty($laporan->kode_laporan)) {
                $laporan->kode_laporan = self::generateKodeLaporan();
            }
        });
    }

    /**
     * Generate unique report code: LAB-YYYYMMDD-XXXX
     */
    public static function generateKodeLaporan(): string
    {
        do {
            $code = 'LAB-'.date('Ymd').'-'.strtoupper(Str::random(4));
        } while (self::where('kode_laporan', $code)->exists());

        return $code;
    }

    /**
     * Predefined Labs list.
     *
     * @return list<string>
     */
    public static function listLaboratorium(): array
    {
        return [
            'Lab Komputer RPL 1',
            'Lab Komputer RPL 2',
            'Lab Jaringan & TKJ',
            'Lab Multimedia & Desain',
            'Lab Pemrograman Web',
            'Lab Hardware & IoT',
        ];
    }

    /**
     * Predefined Devices / PC numbers list grouped by category.
     *
     * @return array<string, list<string>>
     */
    public static function listPerangkat(): array
    {
        $pcs = [];
        for ($i = 1; $i <= 30; $i++) {
            $pcs[] = 'PC-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT);
        }

        return [
            'Komputer Lab (PC 01 - 30)' => $pcs,
            'Fasilitas & Jaringan' => [
                'Proyektor Utama',
                'Switch Rack 01',
                'Router Lab',
                'AC Ruang Lab',
                'Stop Kontak / Kelistrikan',
            ],
        ];
    }

    /**
     * Predefined Categories.
     *
     * @return array<string, string>
     */
    public static function listKategori(): array
    {
        return [
            'hardware' => 'Hardware / Perangkat Keras',
            'software' => 'Software / Sistem & Aplikasi',
            'jaringan' => 'Jaringan & Internet',
            'fasilitas' => 'Fasilitas & Elektrikal Lab',
        ];
    }

    /**
     * Predefined Urgency Levels.
     *
     * @return array<string, string>
     */
    public static function listUrgensi(): array
    {
        return [
            'rendah' => 'Rendah',
            'sedang' => 'Sedang',
            'tinggi' => 'Tinggi / Darurat',
        ];
    }

    /**
     * Predefined Statuses.
     *
     * @return array<string, string>
     */
    public static function listStatus(): array
    {
        return [
            'menunggu' => 'Menunggu Tindakan',
            'proses' => 'Sedang Diperbaiki',
            'selesai' => 'Selesai Diperbaiki',
            'ditolak' => 'Ditolak / Batal',
        ];
    }

    /**
     * Get readable category label.
     */
    public function getKategoriLabelAttribute(): string
    {
        return self::listKategori()[$this->kategori] ?? ucfirst($this->kategori);
    }

    /**
     * Get readable urgency label.
     */
    public function getUrgensiLabelAttribute(): string
    {
        return self::listUrgensi()[$this->tingkat_urgensi] ?? ucfirst($this->tingkat_urgensi);
    }

    /**
     * Get readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::listStatus()[$this->status] ?? ucfirst($this->status);
    }
}
