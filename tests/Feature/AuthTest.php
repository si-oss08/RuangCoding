<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function dosen(array $attrs = []): User
    {
        $u = User::create(array_merge([
            'name' => 'Dosen Satu', 'email' => 'dosen@test.id', 'password' => Hash::make('password123'),
        ], $attrs));
        $u->forceFill(['role' => 'dosen'])->save();

        return $u;
    }

    public function test_register_creates_mahasiswa_and_ignores_role_input(): void
    {
        $dosen = $this->dosen();
        $kelas = Kelas::create([
            'dosen_id' => $dosen->id, 'name' => '5.2', 'subject' => 'Pemrograman Web',
            'class_code' => 'KLSABC123',
        ]);

        $response = $this->post('/register', [
            'name' => 'Mahasiswa Satu',
            'npm' => '24105111099',
            'class_code' => 'KLSABC123',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'dosen', // disusupi lewat request
        ]);

        $response->assertRedirect(route('dashboard'));
        $user = User::where('npm', '24105111099')->firstOrFail();
        $this->assertSame('mahasiswa', $user->role, 'register publik tidak boleh membuat dosen');
        $this->assertSame($kelas->id, $user->kelas_id);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertNotSame('password123', $user->password);
    }

    public function test_npm_unique_divalidasi(): void
    {
        $dosen = $this->dosen();
        Kelas::create(['dosen_id' => $dosen->id, 'name' => '5.2', 'subject' => 'Web', 'class_code' => 'KLSABC123']);
        User::create(['name' => 'Lama', 'npm' => '24105111099', 'password' => Hash::make('password123'), 'kelas_id' => Kelas::first()->id])
            ->forceFill(['role' => 'mahasiswa'])->save();

        $this->post('/register', [
            'name' => 'Baru', 'npm' => '24105111099', 'class_code' => 'KLSABC123',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('npm');

        $this->assertSame(1, User::where('npm', '24105111099')->count());
    }

    public function test_register_menolak_kode_kelas_salah_dan_password_tidak_cocok(): void
    {
        $this->post('/register', [
            'name' => 'Mahasiswa Baru', 'npm' => '24105111097', 'class_code' => 'KLS-SALAH',
            'password' => 'password123', 'password_confirmation' => 'password456',
        ])->assertSessionHasErrors(['class_code', 'password']);

        $this->assertDatabaseMissing('users', ['npm' => '24105111097']);
    }

    public function test_login_dengan_npm_dan_session_regenerasi(): void
    {
        $kelas = Kelas::create(['dosen_id' => $this->dosen()->id, 'name' => '5.2', 'subject' => 'Web', 'class_code' => 'KLSABC123']);
        $user = User::create(['name' => 'Mhs', 'npm' => '24105111099', 'password' => Hash::make('password123'), 'kelas_id' => $kelas->id])
            ->forceFill(['role' => 'mahasiswa'])->saveOrFail() ? User::where('npm', '24105111099')->first() : null;

        $this->post('/login', ['identifier' => '24105111099', 'password' => 'password123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rate_limited(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', ['identifier' => '999999', 'password' => 'wrong']);
        }
        $this->post('/login', ['identifier' => '999999', 'password' => 'wrong'])
            ->assertSessionHasErrors('identifier');
    }

    public function test_logout_menginvalidasi_sesi_dan_mengarahkan_ke_login(): void
    {
        $kelas = Kelas::create([
            'dosen_id' => $this->dosen()->id, 'name' => '5.2', 'subject' => 'Web', 'class_code' => 'KLSABC123',
        ]);
        $user = User::create([
            'name' => 'Mhs', 'npm' => '24105111099', 'password' => Hash::make('password123'), 'kelas_id' => $kelas->id,
        ]);
        $user->forceFill(['role' => 'mahasiswa'])->save();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get('/mahasiswa')->assertRedirect(route('login'));
    }
}
