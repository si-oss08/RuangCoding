<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\ExamAttempt;
use App\Models\ExamSession;
use App\Models\Grade;
use App\Models\Kelas;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MonitoringTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{0: User, 1: Kelas, 2: User, 3: ExamSession} */
    private function setupExam(): array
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

        $session = ExamSession::create([
            'kelas_id' => $kelas->id, 'exam_code' => 'UASABCDEF', 'duration_minutes' => 60,
            'status' => 'open', 'opened_at' => now(), 'ends_at' => now()->addMinutes(60),
        ]);

        return [$dosen->fresh(), $kelas, $mhs->fresh(), $session];
    }

    public function test_sesi_open_ganda_pada_kelas_yang_sama_ditolak(): void
    {
        [$dosen, $kelas] = $this->setupExam();

        $this->actingAs($dosen)
            ->from(route('dosen.kelas.show', $kelas))
            ->post(route('dosen.sesi.open', $kelas), ['duration_minutes' => 60])
            ->assertSessionHasErrors('session');

        $this->assertSame(1, $kelas->sessions()->where('status', 'open')->count());
    }

    public function test_perpanjang_durasi_sesi_menambah_menit_dan_ends_at(): void
    {
        [$dosen, , , $session] = $this->setupExam();

        $beforeDuration = $session->duration_minutes;
        $beforeEndsAt = $session->ends_at->copy();

        $this->actingAs($dosen)
            ->post(route('dosen.sesi.extend', $session), ['minutes' => 15])
            ->assertRedirect();

        $session->refresh();
        $this->assertSame($beforeDuration + 15, $session->duration_minutes);
        $this->assertTrue($session->ends_at->equalTo($beforeEndsAt->copy()->addMinutes(15)));
    }

    public function test_rotasi_kode_ujian_mengganti_kode_dan_mencatat_audit(): void
    {
        [$dosen, , , $session] = $this->setupExam();
        $old = $session->exam_code;

        $this->actingAs($dosen)
            ->post(route('dosen.sesi.rotate', $session))
            ->assertRedirect();

        $session->refresh();
        $this->assertNotSame($old, $session->exam_code);
        $this->assertMatchesRegularExpression('/^UAS-[A-HJ-NP-Z2-9]{6}$/', $session->exam_code);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $dosen->id,
            'action' => 'session.code_rotated',
            'auditable_id' => $session->id,
        ]);
    }

    public function test_tutup_sesi_mengubah_status_menjadi_closed(): void
    {
        [$dosen, $kelas, , $session] = $this->setupExam();

        $this->actingAs($dosen)
            ->post(route('dosen.sesi.close', $session))
            ->assertRedirect(route('dosen.kelas.show', $kelas));

        $this->assertSame('closed', $session->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'session.closed', 'auditable_id' => $session->id]);
    }

    public function test_dosen_mengubah_kehadiran_dan_verifikasi_tidak_mengubah_status(): void
    {
        [$dosen, , $mhs, $session] = $this->setupExam();
        $attempt = ExamAttempt::create([
            'exam_session_id' => $session->id, 'user_id' => $mhs->id,
            'started_at' => now(), 'attendance_status' => 'hadir',
        ]);

        $this->actingAs($dosen)->patch(route('dosen.attempt.attendance', $attempt), [
            'attendance_status' => 'izin_sakit',
            'verified' => 1,
        ])->assertRedirect();

        $attempt->refresh();
        $this->assertSame('izin_sakit', $attempt->attendance_status);
        $this->assertNotNull($attempt->attendance_verified_at);

        $this->actingAs($dosen)->post(route('dosen.attempt.verify', $attempt))->assertRedirect();
        $attempt->refresh();
        $this->assertSame('izin_sakit', $attempt->attendance_status);
        $this->assertNull($attempt->attendance_verified_at);
    }

    public function test_tambah_extra_time_untuk_seluruh_kelas_termasuk_belum_mulai(): void
    {
        [$dosen, $kelas, $mhs, $session] = $this->setupExam();

        $other = User::create([
            'name' => 'Mahasiswa Dua', 'npm' => '24105111098',
            'password' => Hash::make('password123'), 'kelas_id' => $kelas->id,
        ]);
        $other->forceFill(['role' => 'mahasiswa'])->save();

        $a1 = ExamAttempt::create(['exam_session_id' => $session->id, 'user_id' => $mhs->id]);
        $a2 = ExamAttempt::create(['exam_session_id' => $session->id, 'user_id' => $other->id, 'started_at' => now()]);

        $this->actingAs($dosen)
            ->post(route('dosen.monitoring.extra-class', $session), ['minutes' => 10])
            ->assertRedirect();

        $this->assertSame(10, $a1->fresh()->extra_minutes);
        $this->assertSame(10, $a2->fresh()->extra_minutes);
    }

    public function test_polling_status_sesi_menampilkan_jumlah_mulai_kirim_dan_nilai(): void
    {
        [$dosen, , $mhs, $session] = $this->setupExam();
        $attempt = ExamAttempt::create([
            'exam_session_id' => $session->id, 'user_id' => $mhs->id, 'started_at' => now(),
        ]);
        Submission::create([
            'exam_attempt_id' => $attempt->id, 'title' => 'Web', 'live_url' => 'https://a.test',
            'repo_url' => 'https://b.test', 'submitted_at' => now(),
        ]);
        Grade::create([
            'exam_attempt_id' => $attempt->id, 'fungsi' => 90, 'kode' => 80, 'uiux' => 70, 'kreatif' => 60,
            'total' => 80.5, 'graded_by' => $dosen->id,
        ]);

        $this->actingAs($dosen)
            ->getJson(route('dosen.sesi.status', $session))
            ->assertOk()
            ->assertJsonPath('status', 'open')
            ->assertJsonPath('counts.started', 1)
            ->assertJsonPath('counts.submitted', 1)
            ->assertJsonPath('counts.graded', 1)
            ->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_dosen_lain_tidak_dapat_mengelola_sesi_dosen_pemilik(): void
    {
        [$dosen, , , $session] = $this->setupExam();

        $other = User::create(['name' => 'Dosen Lain', 'email' => 'lain@test.id', 'password' => Hash::make('password123')]);
        $other->forceFill(['role' => 'dosen'])->save();

        $this->actingAs($other)->post(route('dosen.sesi.extend', $session), ['minutes' => 15])->assertForbidden();
        $this->actingAs($other)->post(route('dosen.sesi.close', $session))->assertForbidden();
        $this->actingAs($other)->getJson(route('dosen.sesi.status', $session))->assertForbidden();
        $this->assertSame(0, AuditLog::where('actor_id', $other->id)->count());
    }
}
