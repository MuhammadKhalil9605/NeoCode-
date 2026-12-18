<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_halaman_masuk_dan_daftar_dapat_diakses_tamu(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Selamat datang kembali')
            ->assertSee('Username')
            ->assertSee('Mode gelap')
            ->assertSee('tooltip-login-username')
            ->assertDontSee('nama@email.com');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat akun baru')
            ->assertSee('Username')
            ->assertSee('Konfirmasi kata sandi')
            ->assertSee('tooltip-register-username')
            ->assertSee('1 huruf besar (A-Z)')
            ->assertDontSee('nama@email.com');
    }

    public function test_pengguna_dapat_mendaftar_dengan_username_dan_diarahkan_ke_halaman_masuk(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => '  Saffiyah   Yahya  ',
            'npm' => '1402022001',
            'username' => '  Saffiyah.01  ',
            'password' => 'SandiAman!1',
            'password_confirmation' => 'SandiAman!1',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Pendaftaran berhasil. Silakan masuk menggunakan username dan kata sandi Anda.');
        $response->assertSessionHasInput('username', 'saffiyah.01');
        $this->assertGuest();

        $user = User::where('username', 'saffiyah.01')->first();
        $this->assertNotNull($user);
        $this->assertSame('Saffiyah Yahya', $user->name);
        $this->assertSame('1402022001', $user->npm);
        $this->assertNull($user->email);
        $this->assertTrue(Hash::check('SandiAman!1', $user->password));
    }

    public function test_pendaftaran_menolak_username_dan_npm_duplikat(): void
    {
        User::factory()->create([
            'npm' => '1402022001',
            'username' => 'mahasiswa01',
        ]);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Mahasiswa Baru',
            'npm' => '1402022001',
            'username' => 'MAHASISWA01',
            'password' => 'SandiAman!1',
            'password_confirmation' => 'SandiAman!1',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['npm', 'username']);
        $this->assertGuest();
    }

    public function test_pendaftaran_menolak_kata_sandi_yang_tidak_memenuhi_syarat_keamanan(): void
    {
        $weakPasswords = [
            'sandiaman!1',
            'SANDIAMAN!1',
            'SandiAman!!',
            'SandiAman12',
            'Sa!1',
        ];

        foreach ($weakPasswords as $weakPassword) {
            $response = $this->from(route('register'))->post(route('register.store'), [
                'name' => 'Mahasiswa Baru',
                'npm' => '1402022099',
                'username' => 'mahasiswabaru',
                'password' => $weakPassword,
                'password_confirmation' => $weakPassword,
            ]);

            $response->assertRedirect(route('register'));
            $response->assertSessionHasErrors(['password']);
            $this->assertGuest();
        }
    }

    public function test_pendaftaran_menolak_konfirmasi_kata_sandi_tidak_cocok(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Mahasiswa Baru',
            'npm' => '1402022099',
            'username' => 'mahasiswabaru',
            'password' => 'SandiAman!1',
            'password_confirmation' => 'BerbedaAman!1',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['password']);
        $this->assertGuest();
    }

    public function test_pengguna_dapat_masuk_dengan_username_dan_kata_sandi_valid(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'npm' => '1402022010',
            'username' => 'budi.santoso',
            'password' => 'Rahasia!123',
        ]);

        $response = $this->post(route('login.store'), [
            'username' => 'BUDI.SANTOSO',
            'password' => 'Rahasia!123',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('missions.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('Budi Santoso', session('student_name'));
    }

    public function test_masuk_gagal_menampilkan_pesan_seragam_tanpa_enumerasi_akun(): void
    {
        User::factory()->create([
            'username' => 'akunada',
            'password' => 'Rahasia!123',
        ]);

        $wrongPasswordResponse = $this->from(route('login'))->post(route('login.store'), [
            'username' => 'akunada',
            'password' => 'SalahSandi!1',
        ]);

        $unknownUserResponse = $this->from(route('login'))->post(route('login.store'), [
            'username' => 'tidakada',
            'password' => 'SalahSandi!1',
        ]);

        $wrongPasswordResponse->assertSessionHasErrors([
            'username' => 'Username atau kata sandi tidak sesuai.',
        ]);
        $unknownUserResponse->assertSessionHasErrors([
            'username' => 'Username atau kata sandi tidak sesuai.',
        ]);
        $this->assertGuest();
    }

    public function test_masuk_dibatasi_setelah_lima_kali_percobaan_gagal(): void
    {
        User::factory()->create([
            'username' => 'akunthrottle',
            'password' => 'Rahasia!123',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'username' => 'akunthrottle',
                'password' => 'SalahTerus!1',
            ]);
        }

        $lockedResponse = $this->from(route('login'))->post(route('login.store'), [
            'username' => 'akunthrottle',
            'password' => 'Rahasia!123',
        ]);

        $lockedResponse->assertRedirect(route('login'));
        $lockedResponse->assertSessionHasErrors('username');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk.',
            session('errors')->first('username')
        );
        $this->assertGuest();
    }

    public function test_tamu_dialihkan_ke_halaman_masuk_saat_mengakses_misi(): void
    {
        $this->get(route('missions.index'))
            ->assertRedirect(route('login'));
    }

    public function test_pengguna_terautentikasi_dialihkan_dari_halaman_masuk_dan_daftar(): void
    {
        $user = User::factory()->create([
            'username' => 'sudahmasuk',
        ]);

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('missions.index'));

        $this->actingAs($user)
            ->get(route('register'))
            ->assertRedirect(route('missions.index'));
    }

    public function test_pengguna_dapat_keluar_dan_sesi_dihapus(): void
    {
        $user = User::factory()->create([
            'username' => 'akunkeluar',
        ]);

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Anda telah keluar dari akun.');
        $this->assertGuest();
    }
}
