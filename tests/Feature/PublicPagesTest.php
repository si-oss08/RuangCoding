<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private function mahasiswa(): User
    {
        $dosen = User::create(['name' => 'Dosen', 'email' => 'dosen@test.id', 'password' => Hash::make('password123')]);
        $dosen->forceFill(['role' => 'dosen'])->save();
        $kelas = Kelas::create([
            'dosen_id' => $dosen->id, 'name' => '5.2', 'subject' => 'Web', 'class_code' => 'KLSABC123',
        ]);

        $mhs = User::create([
            'name' => 'Mahasiswa', 'npm' => '24105111099',
            'password' => Hash::make('password123'), 'kelas_id' => $kelas->id,
        ]);
        $mhs->forceFill(['role' => 'mahasiswa'])->save();

        return $mhs->fresh();
    }

    public function test_beranda_publik_tampil_dengan_informasi_ujian(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('RUANG NGODING')
            ->assertSee('EMPAT ASPEK')
            ->assertSee('Masuk ke Portal');
    }

    public function test_halaman_login_dan_register_dapat_diakses_guest(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke RUANG NGODING');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('DAFTAR MAHASISWA');
    }

    public function test_guest_diarahkan_ke_login_dari_area_terproteksi(): void
    {
        $this->get('/dosen')->assertRedirect(route('login'));
        $this->get('/mahasiswa')->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_pengguna_terautentikasi_dialihkan_dari_halaman_guest(): void
    {
        $mhs = $this->mahasiswa();

        $this->actingAs($mhs)->get(route('login'))->assertRedirect(route('dashboard'));
        $this->actingAs($mhs)->get(route('register'))->assertRedirect(route('dashboard'));
    }

    public function test_halaman_tidak_dikenal_menampilkan_404(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('TIDAK DITEMUKAN');
    }

    public function test_halaman_403_memiliki_tampilan_konsisten(): void
    {
        $mhs = $this->mahasiswa();

        $this->actingAs($mhs)->get('/dosen')
            ->assertForbidden()
            ->assertSee('AKSES DITOLAK');
    }

    public function test_halaman_error_500_memiliki_tampilan_konsisten(): void
    {
        $this->view('errors.500')
            ->assertSee('GANGGUAN SERVER')
            ->assertSee('Kembali ke Beranda');
    }
}
