<?php

namespace Tests\Feature;

use App\Models\ExamSession;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, array $attrs = []): User
    {
        $u = User::create(array_merge([
            'name' => ucfirst($role), 'password' => Hash::make('password123'),
        ], $attrs));
        $u->forceFill(['role' => $role])->save();

        return $u->fresh();
    }

    private function sessionFor(Kelas $kelas): ExamSession
    {
        return ExamSession::create([
            'kelas_id' => $kelas->id, 'exam_code' => 'UASABCDEF', 'duration_minutes' => 90,
            'status' => 'open', 'opened_at' => now(), 'ends_at' => now()->addMinutes(90),
        ]);
    }

    public function test_dosen_tidak_bisa_monitoring_kelas_dosen_lain(): void
    {
        $owner = $this->user('dosen', ['email' => 'owner@test.id']);
        $other = $this->user('dosen', ['email' => 'other@test.id']);
        $kelas = Kelas::create(['dosen_id' => $owner->id, 'name' => '5.2', 'subject' => 'Web', 'class_code' => 'KLSABCDEF']);
        $session = $this->sessionFor($kelas);

        $this->actingAs($other)->get(route('dosen.monitoring.index', $session))->assertForbidden();
        $this->actingAs($other)->get(route('dosen.export.xlsx', $session))->assertForbidden();
    }

    public function test_mahasiswa_tidak_bisa_melihat_sesi_kelas_lain(): void
    {
        $dosen = $this->user('dosen', ['email' => 'd@test.id']);
        $kelasA = Kelas::create(['dosen_id' => $dosen->id, 'name' => 'A', 'subject' => 'Web', 'class_code' => 'KLSAAAAAA']);
        $kelasB = Kelas::create(['dosen_id' => $dosen->id, 'name' => 'B', 'subject' => 'Web', 'class_code' => 'KLSBBBBBB']);
        $sessionB = $this->sessionFor($kelasB);
        $mhs = $this->user('mahasiswa', ['npm' => '24105111099', 'kelas_id' => $kelasA->id]);

        $this->actingAs($mhs)->get(route('mahasiswa.ujian.show', $sessionB))->assertForbidden();
        $this->actingAs($mhs)->post(route('mahasiswa.ujian.start', $sessionB), ['exam_code' => 'UASABCDEF'])->assertForbidden();
    }

    public function test_mahasiswa_tidak_bisa_menulis_nilai(): void
    {
        $dosen = $this->user('dosen', ['email' => 'd@test.id']);
        $kelas = Kelas::create(['dosen_id' => $dosen->id, 'name' => 'A', 'subject' => 'Web', 'class_code' => 'KLSAAAAAA']);
        $mhs = $this->user('mahasiswa', ['npm' => '24105111099', 'kelas_id' => $kelas->id]);
        $session = $this->sessionFor($kelas);
        $attempt = $mhs->attempts()->create(['exam_session_id' => $session->id, 'started_at' => now()]);

        $this->actingAs($mhs)->post(route('dosen.nilai.store', $attempt), [
            'fungsi' => 100, 'kode' => 100, 'uiux' => 100, 'kreatif' => 100,
        ])->assertForbidden();
        $this->assertSame(0, $attempt->grade()->count());
    }

    public function test_password_sementara_memaksa_ganti_password(): void
    {
        $dosen = $this->user('dosen', ['email' => 'd@test.id']);
        $kelas = Kelas::create(['dosen_id' => $dosen->id, 'name' => 'A', 'subject' => 'Web', 'class_code' => 'KLSAAAAAA']);
        $mhs = $this->user('mahasiswa', ['npm' => '24105111099', 'kelas_id' => $kelas->id]);

        $this->actingAs($dosen)->post(route('dosen.akun.reset', $mhs), ['npm' => $mhs->npm])->assertRedirect();
        $fresh = $mhs->fresh();
        $this->assertTrue($fresh->must_change_password);
        $this->assertNotSame('123456', $fresh->password);

        $this->actingAs($fresh)->get(route('mahasiswa.dashboard'))->assertRedirect(route('password.change'));
    }

    public function test_header_keamanan_terpasang(): void
    {
        $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_password_sementara_dapat_diganti_dengan_password_saat_ini_yang_benar(): void
    {
        $dosen = $this->user('dosen', ['email' => 'd@test.id']);
        $kelas = Kelas::create(['dosen_id' => $dosen->id, 'name' => 'A', 'subject' => 'Web', 'class_code' => 'KLSAAAAAA']);
        $mhs = $this->user('mahasiswa', ['npm' => '24105111099', 'kelas_id' => $kelas->id]);
        $this->actingAs($dosen)->post(route('dosen.akun.reset', $mhs), ['npm' => $mhs->npm])->assertRedirect();
        $fresh = $mhs->fresh();
        $temporary = 'sementara123';
        $fresh->update(['password' => Hash::make($temporary), 'must_change_password' => true]);

        $this->actingAs($fresh)->post(route('password.change.store'), [
            'current_password' => 'password123',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($fresh)->post(route('password.change.store'), [
            'current_password' => $temporary,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect(route('dashboard'));

        $fresh->refresh();
        $this->assertFalse($fresh->must_change_password);
        $this->assertTrue(Hash::check('passwordbaru123', $fresh->password));
    }
}
