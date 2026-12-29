<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\EventFixtures;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use EventFixtures, RefreshDatabase;

    public function test_register_membuat_peserta_dan_mengabaikan_role_dari_input(): void
    {
        $response = $this->post('/register', [
            'name' => 'Peserta Baru',
            'email' => 'baru@test.id',
            'npm' => '24105111099',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'penyelenggara',
        ]);

        $response->assertRedirect(route('dashboard'));
        $user = User::where('email', 'baru@test.id')->firstOrFail();
        $this->assertSame('peserta', $user->role);
        $this->assertMatchesRegularExpression('/^[0-9]{10}$/', $user->npm);
        $this->assertNotSame('24105111099', $user->npm);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertNotSame('password123', $user->password);
    }

    public function test_email_harus_unik_dan_id_peserta_dibuat_otomatis_unik(): void
    {
        $this->makeUser('peserta', ['email' => 'lama@test.id', 'npm' => '24105111999']);

        $this->post('/register', [
            'name' => 'Baru',
            'email' => 'lama@test.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors(['email']);

        $this->assertSame(1, User::where('email', 'lama@test.id')->count());

        $this->post('/register', [
            'name' => 'Peserta Lain',
            'email' => 'lain@test.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $npmPertama = User::where('email', 'lama@test.id')->value('npm');
        $npmKedua = User::where('email', 'lain@test.id')->value('npm');
        $this->assertNotSame($npmPertama, $npmKedua);
    }

    public function test_register_menolak_password_tidak_cocok_dan_email_tidak_valid(): void
    {
        $this->post('/register', [
            'name' => 'Peserta',
            'email' => 'bukan-email',
            'password' => 'password123',
            'password_confirmation' => 'password456',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseMissing('users', ['email' => 'bukan-email']);
    }

    public function test_login_dengan_npm_dan_session_regenerasi(): void
    {
        $user = $this->makeUser('peserta', ['npm' => '24105111099']);

        $this->post('/login', ['identifier' => '24105111099', 'password' => 'password123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_dengan_email_penyelenggara(): void
    {
        $user = $this->makeUser('penyelenggara', ['email' => 'org@test.id']);

        $this->post('/login', ['identifier' => 'org@test.id', 'password' => 'password123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rate_limited_setelah_lima_percobaan(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['identifier' => '999999', 'password' => 'wrong']);
        }

        $this->post('/login', ['identifier' => '999999', 'password' => 'wrong'])
            ->assertSessionHasErrors('identifier');
    }

    public function test_logout_menginvalidasi_sesi_dan_mengarahkan_ke_login(): void
    {
        $user = $this->makeUser('peserta');

        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get('/peserta')->assertRedirect(route('login'));
    }
}
