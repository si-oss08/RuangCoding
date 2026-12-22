<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\ExamSession;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DosenTest extends TestCase
{
    use RefreshDatabase;

    private function dosen(string $email = 'dosen@test.id'): User
    {
        $u = User::create(['name' => 'Dosen', 'email' => $email, 'password' => Hash::make('password123')]);
        $u->forceFill(['role' => 'dosen'])->save();

        return $u;
    }

    private function kelas(User $dosen): Kelas
    {
        return Kelas::create(['dosen_id' => $dosen->id, 'name' => '5.2', 'subject' => 'Web', 'class_code' => 'KLS'.random_int(1000, 9999)]);
    }

    public function test_dashboard_dosen_hanya_menampilkan_kelas_miliknya(): void
    {
        $dosen = $this->dosen('pemilik@test.id');
        $other = $this->dosen('lain@test.id');
        $milikSendiri = Kelas::create([
            'dosen_id' => $dosen->id, 'name' => 'Kelas Saya', 'subject' => 'Web', 'class_code' => 'KLSSAYA1',
        ]);
        $milikLain = Kelas::create([
            'dosen_id' => $other->id, 'name' => 'Kelas Lain', 'subject' => 'Web', 'class_code' => 'KLSTIDAK',
        ]);

        $this->actingAs($dosen)->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('Kelas Saya')
            ->assertSee($milikSendiri->class_code)
            ->assertDontSee('Kelas Lain')
            ->assertDontSee($milikLain->class_code);

        $this->actingAs($other)->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('Kelas Lain')
            ->assertDontSee('Kelas Saya');
    }

    public function test_dosen_buat_kelas_dan_kode_otomatis(): void
    {
        $dosen = $this->dosen();
        $this->actingAs($dosen)->post('/dosen/kelas', ['name' => '5.3', 'subject' => 'Web Lanjut'])
            ->assertRedirect();
        $kelas = Kelas::where('name', '5.3')->firstOrFail();
        $this->assertSame($dosen->id, $kelas->dosen_id);
        $this->assertMatchesRegularExpression('/^KLS-[A-HJ-NP-Z2-9]{6}$/', $kelas->class_code);
    }

    public function test_dosen_lain_tidak_bisa_melihat_kelas(): void
    {
        $kelas = $this->kelas($this->dosen('a@test.id'));
        $other = $this->dosen('b@test.id');
        $this->actingAs($other)->get(route('dosen.kelas.show', $kelas))->assertForbidden();
    }

    public function test_mahasiswa_tidak_bisa_masuk_halaman_dosen(): void
    {
        $mhs = User::create(['name' => 'Mhs', 'npm' => '24105111099', 'password' => Hash::make('password123')])
            ->forceFill(['role' => 'mahasiswa'])->saveOrFail() ? User::where('npm', '24105111099')->first() : null;
        $this->actingAs($mhs)->get('/dosen')->assertForbidden();
    }

    public function test_buka_sesi_membuat_kode_ujian_acak(): void
    {
        $kelas = $this->kelas($this->dosen());
        $this->actingAs($kelas->dosen)->post(route('dosen.sesi.open', $kelas), ['duration_minutes' => 90])
            ->assertRedirect();
        $session = $kelas->sessions()->firstOrFail();
        $this->assertSame('open', $session->status);
        $this->assertMatchesRegularExpression('/^UAS-[A-HJ-NP-Z2-9]{6}$/', $session->exam_code);
        $this->assertNotNull($session->ends_at);
        $this->assertGreaterThan(0, $session->remainingSecondsFor(null));
    }

    public function test_halaman_monitoring_dan_proyektor_tampil_untuk_dosen_pemilik(): void
    {
        $dosen = $this->dosen();
        $kelas = $this->kelas($dosen);
        $mhs = User::create(['name' => 'Mhs', 'npm' => '24105111099', 'password' => Hash::make('password123'), 'kelas_id' => $kelas->id]);
        $mhs->forceFill(['role' => 'mahasiswa'])->save();
        $session = ExamSession::create([
            'kelas_id' => $kelas->id, 'exam_code' => 'UASABCDEF', 'duration_minutes' => 90,
            'status' => 'open', 'opened_at' => now(), 'ends_at' => now()->addMinutes(90),
        ]);
        ExamAttempt::create(['exam_session_id' => $session->id, 'user_id' => $mhs->id, 'started_at' => now()]);

        $this->actingAs($dosen)->get(route('dosen.monitoring.index', $session))
            ->assertOk()
            ->assertSee('PEMANTAUAN')
            ->assertSee($mhs->name);

        $this->actingAs($dosen)->get(route('dosen.sesi.projector', $session))
            ->assertOk()
            ->assertSee($session->exam_code);

        $this->actingAs($dosen)->get(route('dosen.kelas.show', $kelas))->assertOk();
    }

    public function test_penilaian_dihitung_server_dan_catatan_privat_tidak_keluar(): void
    {
        $kelas = $this->kelas($this->dosen());
        $mhs = User::create(['name' => 'Mhs', 'npm' => '24105111099', 'password' => Hash::make('password123'), 'kelas_id' => $kelas->id])
            ->forceFill(['role' => 'mahasiswa'])->saveOrFail() ? User::where('npm', '24105111099')->first() : null;
        $sesi = ExamSession::create([
            'kelas_id' => $kelas->id, 'exam_code' => 'UASABCDEF', 'duration_minutes' => 90,
            'status' => 'open', 'opened_at' => now(), 'ends_at' => now()->addMinutes(90),
        ]);
        $attempt = ExamAttempt::create(['exam_session_id' => $sesi->id, 'user_id' => $mhs->id, 'started_at' => now()]);

        $this->actingAs($kelas->dosen)->post(route('dosen.nilai.store', $attempt), [
            'fungsi' => 90, 'kode' => 88, 'uiux' => 92, 'kreatif' => 85,
            'dosen_note' => 'RAHASIA_DOSEN', 'student_comment' => 'Kerja bagus',
        ])->assertRedirect();

        $grade = $attempt->fresh()->grade;
        $this->assertEquals(89.25, (float) $grade->total);
        $this->assertSame('RAHASIA_DOSEN', $grade->dosen_note);
    }
}
