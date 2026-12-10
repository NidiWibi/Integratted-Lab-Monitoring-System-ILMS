<?php

use App\Models\LaporanKerusakan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

// [Anggota 3 | dev-anggota3] Task: Feature test Pest untuk CRUD, upload foto, filter, denah, & cetak laporan
uses(RefreshDatabase::class);

test('can render dashboard and see damage reports', function () {
    $report = LaporanKerusakan::factory()->create([
        'nomor_perangkat' => 'PC-99',
        'nama_pelapor' => 'Mahasiswa Test',
    ]);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('LabPulse');
    $response->assertSee('PC-99');
    $response->assertSee('Mahasiswa Test');
});

test('can render create report page', function () {
    $response = $this->get(route('laporan.create'));

    $response->assertStatus(200);
    $response->assertSee('Formulir Laporan Kerusakan');
    $response->assertSee('Data Diri Pelapor');
    $response->assertSee('PC-01');
    $response->assertSee('PC-30');
});

test('can store a new damage report', function () {
    Storage::fake('public');

    $payload = [
        'nama_pelapor' => 'Ahmad Test',
        'nim_nip' => '2205011999',
        'kontak' => '081234567890',
        'nama_lab' => 'Lab Komputer RPL 1',
        'nomor_perangkat' => 'PC-07',
        'kategori' => 'hardware',
        'tingkat_urgensi' => 'tinggi',
        'deskripsi' => 'Monitor tidak mau menyala dan keluar asap tipis.',
        'foto_kerusakan' => UploadedFile::fake()->image('monitor_rusak.jpg'),
    ];

    $response = $this->post(route('laporan.store'), $payload);

    $response->assertRedirect(route('laporan.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('laporan_kerusakans', [
        'nama_pelapor' => 'Ahmad Test',
        'nomor_perangkat' => 'PC-07',
        'kategori' => 'hardware',
        'tingkat_urgensi' => 'tinggi',
        'status' => 'menunggu',
    ]);

    $laporan = LaporanKerusakan::where('nomor_perangkat', 'PC-07')->first();
    expect($laporan)->not->toBeNull();
    expect($laporan->foto_kerusakan)->not->toBeNull();
    Storage::disk('public')->assertExists($laporan->foto_kerusakan);
});

test('validates required fields when storing a report', function () {
    $response = $this->post(route('laporan.store'), []);

    $response->assertSessionHasErrors([
        'nama_pelapor',
        'nama_lab',
        'nomor_perangkat',
        'kategori',
        'tingkat_urgensi',
        'deskripsi',
    ]);
});

test('can display detail page of a report', function () {
    $laporan = LaporanKerusakan::factory()->create([
        'nomor_perangkat' => 'PC-15',
        'deskripsi' => 'Keyboard tidak responsif tombol Enter',
    ]);

    $response = $this->get(route('laporan.show', $laporan));

    $response->assertStatus(200);
    $response->assertSee($laporan->kode_laporan);
    $response->assertSee('PC-15');
    $response->assertSee('Keyboard tidak responsif tombol Enter');
});

test('can update status and technician notes of a report', function () {
    $user = User::factory()->create(['name' => 'Teknisi Default']);
    $laporan = LaporanKerusakan::factory()->create([
        'status' => 'menunggu',
        'tanggal_selesai' => null,
    ]);

    $response = $this->actingAs($user)->patch(route('laporan.updateStatus', $laporan), [
        'status' => 'selesai',
        'nama_petugas' => 'Rian Teknisi',
        'catatan_petugas' => 'Sudah diganti sparepart baru dan berfungsi normal.',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $laporan->refresh();
    expect($laporan->status)->toBe('selesai');
    expect($laporan->nama_petugas)->toBe('Rian Teknisi');
    expect($laporan->catatan_petugas)->toBe('Sudah diganti sparepart baru dan berfungsi normal.');
    expect($laporan->tanggal_selesai)->not->toBeNull();
});

test('can edit and update full report details', function () {
    $user = User::factory()->create();
    $laporan = LaporanKerusakan::factory()->create([
        'nama_pelapor' => 'Pelapor Lama',
        'nomor_perangkat' => 'PC-01',
    ]);

    $response = $this->actingAs($user)->put(route('laporan.update', $laporan), [
        'nama_pelapor' => 'Pelapor Baru',
        'nim_nip' => '2205011000',
        'kontak' => '0899999999',
        'nama_lab' => 'Lab Jaringan & TKJ',
        'nomor_perangkat' => 'PC-01-REVISED',
        'kategori' => 'jaringan',
        'tingkat_urgensi' => 'sedang',
        'deskripsi' => 'Kabel LAN diganti baru.',
        'status' => 'proses',
        'nama_petugas' => 'Teknisi A',
        'catatan_petugas' => 'Sedang dicek.',
    ]);

    $response->assertRedirect(route('laporan.show', $laporan));
    $this->assertDatabaseHas('laporan_kerusakans', [
        'id' => $laporan->id,
        'nama_pelapor' => 'Pelapor Baru',
        'nomor_perangkat' => 'PC-01-REVISED',
    ]);
});

test('can delete a report and its photo', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $photoPath = 'kerusakan/sample.jpg';
    Storage::disk('public')->put($photoPath, 'dummy');

    $laporan = LaporanKerusakan::factory()->create([
        'foto_kerusakan' => $photoPath,
    ]);

    $response = $this->actingAs($user)->delete(route('laporan.destroy', $laporan));

    $response->assertRedirect(route('laporan.index'));
    $this->assertDatabaseMissing('laporan_kerusakans', [
        'id' => $laporan->id,
    ]);
    Storage::disk('public')->assertMissing($photoPath);
});

test('can filter reports by search keyword, lab, and status', function () {
    $report1 = LaporanKerusakan::factory()->create([
        'nomor_perangkat' => 'PC-SPECIAL-99',
        'status' => 'menunggu',
    ]);

    $report2 = LaporanKerusakan::factory()->create([
        'nomor_perangkat' => 'PC-OTHER-11',
        'status' => 'selesai',
    ]);

    $response = $this->get(route('laporan.index', ['search' => 'PC-SPECIAL-99']));
    $response->assertStatus(200);
    $response->assertSee('PC-SPECIAL-99');
    $response->assertDontSee('PC-OTHER-11');

    $responseStatus = $this->get(route('laporan.index', ['status' => 'selesai']));
    $responseStatus->assertStatus(200);
    $responseStatus->assertSee('PC-OTHER-11');
});

test('can render print summary document', function () {
    $user = User::factory()->create();
    $report = LaporanKerusakan::factory()->create([
        'nomor_perangkat' => 'PC-PRINT-TEST',
    ]);

    $response = $this->actingAs($user)->get(route('laporan.print'));

    $response->assertStatus(200);
    $response->assertSee('LAPORAN REKAPITULASI KERUSAKAN PERANGKAT LAB');
    $response->assertSee('PC-PRINT-TEST');
});

test('can render denah lab page and see pc layout with color indicators', function () {
    LaporanKerusakan::factory()->create([
        'nama_lab' => 'Lab Komputer RPL 1',
        'nomor_perangkat' => 'PC-04',
        'status' => 'menunggu',
    ]);

    LaporanKerusakan::factory()->create([
        'nama_lab' => 'Lab Komputer RPL 1',
        'nomor_perangkat' => 'PC-08',
        'status' => 'proses',
    ]);

    LaporanKerusakan::factory()->create([
        'nama_lab' => 'Lab Komputer RPL 1',
        'nomor_perangkat' => 'PC-12',
        'status' => 'selesai',
    ]);

    $response = $this->get(route('laporan.denah', ['lab' => 'Lab Komputer RPL 1']));

    $response->assertStatus(200);
    $response->assertSee('Denah Tata Letak Meja Komputer');
    $response->assertSee('Lab Komputer RPL 1');
    $response->assertSee('PC-04');
    $response->assertSee('PC-08');
    $response->assertSee('PC-12');
    $response->assertSee('RUSAK');
    $response->assertSee('DIPERBAIKI');
    $response->assertSee('SELESAI');
});
