<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// [Anggota 3 | dev-anggota3] Task: Skema tabel laporan_kerusakans
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan_kerusakans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_laporan')->unique();
            $table->string('nama_pelapor');
            $table->string('nim_nip')->nullable();
            $table->string('kontak')->nullable();
            $table->string('nama_lab');
            $table->string('nomor_perangkat');
            $table->string('kategori'); // hardware, software, jaringan, fasilitas
            $table->string('tingkat_urgensi')->default('sedang'); // rendah, sedang, tinggi
            $table->text('deskripsi');
            $table->string('foto_kerusakan')->nullable();
            $table->string('status')->default('menunggu'); // menunggu, proses, selesai, ditolak
            $table->text('catatan_petugas')->nullable();
            $table->string('nama_petugas')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakans');
    }
};
