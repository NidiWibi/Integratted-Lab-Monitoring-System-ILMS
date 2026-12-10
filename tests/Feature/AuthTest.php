<?php

use App\Models\LaporanKerusakan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

// [Anggota 3 | dev-anggota3] Task: Feature test Pest untuk login/logout Teknisi & proteksi guest
uses(RefreshDatabase::class);

test('can render technician login page', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
    $response->assertSee('Login Teknisi / Admin');
});

test('technician can login with valid credentials and logout', function () {
    $user = User::factory()->create([
        'name' => 'Teknisi Lab',
        'email' => 'teknisi@labpulse.test',
        'password' => 'password',
    ]);

    $loginResponse = $this->post(route('login.attempt'), [
        'email' => 'teknisi@labpulse.test',
        'password' => 'password',
    ]);

    $loginResponse->assertRedirect(route('laporan.index'));
    $this->assertAuthenticatedAs($user);

    $logoutResponse = $this->post(route('logout'));

    $logoutResponse->assertRedirect(route('laporan.index'));
    $this->assertGuest();
});

test('technician cannot login with invalid credentials', function () {
    User::factory()->create([
        'email' => 'teknisi@labpulse.test',
        'password' => 'password',
    ]);

    $response = $this->from(route('login'))->post(route('login.attempt'), [
        'email' => 'teknisi@labpulse.test',
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('guests are redirected to login when accessing protected admin actions', function () {
    $laporan = LaporanKerusakan::factory()->create();

    $this->get(route('laporan.print'))->assertRedirect(route('login'));
    $this->get(route('laporan.edit', $laporan))->assertRedirect(route('login'));
    $this->put(route('laporan.update', $laporan), [])->assertRedirect(route('login'));
    $this->patch(route('laporan.updateStatus', $laporan), ['status' => 'proses'])->assertRedirect(route('login'));
    $this->delete(route('laporan.destroy', $laporan))->assertRedirect(route('login'));
});

test('guests do not see sensitive reporter details or technician action forms', function () {
    $laporan = LaporanKerusakan::factory()->create([
        'nama_pelapor' => 'Mahasiswa Rahasia',
        'nim_nip' => '2205019999',
        'kontak' => '081299998888',
    ]);

    $indexResponse = $this->get(route('laporan.index'));
    $indexResponse->assertStatus(200);
    $indexResponse->assertSee('Mahasiswa Rahasia');
    $indexResponse->assertDontSee('2205019999');
    $indexResponse->assertDontSee('081299998888');
    $indexResponse->assertSee('Login Teknisi');

    $showResponse = $this->get(route('laporan.show', $laporan));
    $showResponse->assertStatus(200);
    $showResponse->assertSee('Mahasiswa Rahasia');
    $showResponse->assertDontSee('2205019999');
    $showResponse->assertDontSee('081299998888');
    $showResponse->assertDontSee('Hapus Laporan Ini');
    $showResponse->assertSee('Area Teknisi / Admin');
});

test('authenticated technician defaults nama_petugas to their own name when updating status', function () {
    $user = User::factory()->create(['name' => 'Budi Teknisi']);
    $laporan = LaporanKerusakan::factory()->create([
        'status' => 'menunggu',
        'nama_petugas' => null,
    ]);

    $response = $this->actingAs($user)->patch(route('laporan.updateStatus', $laporan), [
        'status' => 'proses',
        'nama_petugas' => '',
        'catatan_petugas' => 'Sedang dicek teknisi.',
    ]);

    $response->assertRedirect();
    $laporan->refresh();

    expect($laporan->status)->toBe('proses');
    expect($laporan->nama_petugas)->toBe('Budi Teknisi');
});
