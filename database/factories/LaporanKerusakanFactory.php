<?php

namespace Database\Factories;

use App\Models\LaporanKerusakan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LaporanKerusakan>
 */
// [Anggota 3 | dev-anggota3] Task: Factory data dummy laporan kerusakan untuk testing
class LaporanKerusakanFactory extends Factory
{
    protected $model = LaporanKerusakan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $labs = LaporanKerusakan::listLaboratorium();
        $categories = array_keys(LaporanKerusakan::listKategori());
        $urgencies = array_keys(LaporanKerusakan::listUrgensi());
        $statuses = array_keys(LaporanKerusakan::listStatus());

        $status = fake()->randomElement($statuses);
        $isResolved = $status === 'selesai';

        return [
            'kode_laporan' => LaporanKerusakan::generateKodeLaporan(),
            'nama_pelapor' => fake()->name(),
            'nim_nip' => fake()->optional(0.8)->numerify('2205####'),
            'kontak' => fake()->optional(0.8)->phoneNumber(),
            'nama_lab' => fake()->randomElement($labs),
            'nomor_perangkat' => 'PC-'.str_pad((string) fake()->numberBetween(1, 30), 2, '0', STR_PAD_LEFT),
            'kategori' => fake()->randomElement($categories),
            'tingkat_urgensi' => fake()->randomElement($urgencies),
            'deskripsi' => fake()->sentence(12),
            'foto_kerusakan' => null,
            'status' => $status,
            'catatan_petugas' => $status !== 'menunggu' ? fake()->sentence(8) : null,
            'nama_petugas' => $status !== 'menunggu' ? fake()->name() : null,
            'tanggal_selesai' => $isResolved ? now()->subHours(fake()->numberBetween(1, 48)) : null,
        ];
    }
}
