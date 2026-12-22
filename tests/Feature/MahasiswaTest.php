<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\ExamSession;
use App\Models\Grade;
use App\Models\Kelas;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    private function setupExam(string $status = 'open', ?Carbon $endsAt = null): array
    {
        $dosen = User::create(['name' => 'Dosen', 'email' => 'dosen@test.id', 'password' => Hash::make('password123')]);
        $dosen->forceFill(['role' => 'dosen'])->save();
        $kelas = Kelas::create(['dosen_id' => $dosen->id, 'name' => '5.2', 'subject' => 'Web', 'class_code' => 'KLSABC123']);
        $mhs = User::create(['name' => 'Mhs', 'npm' => '24105111099', 'password' => Hash::make('password123'), 'kelas_id' => $kelas->id]);
        $mhs->forceFill(['role' => 'mahasiswa'])->save();
        $sesi = ExamSession::create([
            'kelas_id' => $kelas->id, 'exam_code' => 'UASABCDEF', 'duration_minutes' => 90,
            'status' => $status, 'opened_at' => now()->subMinutes(5),
            'ends_at' => $endsAt ?? now()->addMinutes(85),
        ]);

        return [$dosen, $kelas, $mhs, $sesi];
    }

    public function test_mahasiswa_mulai_dengan_kode_benar(): void
    {
        [, , $mhs, $sesi] = $this->setupExam();
        $this->actingAs($mhs)->post(route('mahasiswa.ujian.start', $sesi), ['exam_code' => 'UASABCDEF'])
            ->assertRedirect();
        $attempt = $sesi->attempts()->where('user_id', $mhs->id)->firstOrFail();
        $this->assertNotNull($attempt->started_at);
        $this->assertSame('hadir', $attempt->attendance_status);
    }

    public function test_kode_ujian_salah_ditolak(): void
    {
        [, , $mhs, $sesi] = $this->setupExam();
        $this->actingAs($mhs)->post(route('mahasiswa.ujian.start', $sesi), ['exam_code' => 'UAS-SALAH'])
            ->assertStatus(422);
        $this->assertSame(0, $sesi->attempts()->count());
    }

    public function test_tidak_bisa_mulai_setelah_waktu_habis(): void
    {
        [, , $mhs, $sesi] = $this->setupExam('open', now()->subMinute());
        $this->actingAs($mhs)->post(route('mahasiswa.ujian.start', $sesi), ['exam_code' => 'UASABCDEF'])
            ->assertStatus(422);
        $this->assertSame(0, $sesi->attempts()->count());
    }

    public function test_extra_time_sebelum_mulai_tidak_hilang(): void
    {
        [$dosen, , $mhs, $sesi] = $this->setupExam();
        $attempt = ExamAttempt::create(['exam_session_id' => $sesi->id, 'user_id' => $mhs->id, 'extra_minutes' => 30]);

        $this->actingAs($dosen)->post(route('dosen.attempt.extra', $attempt), ['minutes' => 15])->assertRedirect();
        $this->assertSame(45, $attempt->fresh()->extra_minutes);

        $this->actingAs($mhs)->post(route('mahasiswa.ujian.start', $sesi), ['exam_code' => 'UASABCDEF'])->assertRedirect();
        $this->assertSame(45, $attempt->fresh()->extra_minutes);
        $this->assertNotNull($attempt->fresh()->started_at);
    }

    public function test_terlambat_tetap_bisa_mulai_dan_ditandai_terlambat(): void
    {
        [, , $mhs, $sesi] = $this->setupExam('open', now()->addMinutes(60));
        $sesi->update(['opened_at' => now()->subMinutes(15), 'ends_at' => now()->addMinutes(60)]);
        $this->actingAs($mhs)->post(route('mahasiswa.ujian.start', $sesi), ['exam_code' => 'UASABCDEF'])->assertRedirect();
        $attempt = $sesi->attempts()->where('user_id', $mhs->id)->firstOrFail();
        $this->assertSame('terlambat', $attempt->attendance_status);
        $this->assertGreaterThan(0, $sesi->remainingSecondsFor($attempt));
    }

    public function test_pengumpulan_ditolak_setelah_waktu_habis(): void
    {
        [, , $mhs, $sesi] = $this->setupExam('open', now()->subMinute());
        $attempt = ExamAttempt::create(['exam_session_id' => $sesi->id, 'user_id' => $mhs->id, 'started_at' => now()->subMinutes(100)]);

        $this->actingAs($mhs)->post(route('mahasiswa.pengumpulan.store', $attempt), [
            'title' => 'Web Saya', 'live_url' => 'https://contoh.vercel.app', 'repo_url' => 'https://github.com/a/b',
        ])->assertStatus(422);
        $this->assertSame(0, Submission::count());
    }

    public function test_verifikasi_tidak_mengubah_status_kehadiran(): void
    {
        [$dosen, , $mhs, $sesi] = $this->setupExam();
        $attempt = ExamAttempt::create(['exam_session_id' => $sesi->id, 'user_id' => $mhs->id, 'attendance_status' => 'tidak_hadir']);

        $this->actingAs($dosen)->post(route('dosen.attempt.verify', $attempt))->assertRedirect();
        $this->assertSame('tidak_hadir', $attempt->fresh()->attendance_status);
        $this->assertNotNull($attempt->fresh()->attendance_verified_at);
    }

    public function test_mahasiswa_tidak_bisa_melihat_catatan_privat_dosen(): void
    {
        [$dosen, $kelas, $mhs, $sesi] = $this->setupExam();
        $kelas->update(['is_published' => true]);
        $attempt = ExamAttempt::create(['exam_session_id' => $sesi->id, 'user_id' => $mhs->id, 'started_at' => now()]);
        Grade::create([
            'exam_attempt_id' => $attempt->id, 'fungsi' => 90, 'kode' => 80, 'uiux' => 70, 'kreatif' => 60,
            'total' => 80.5, 'dosen_note' => 'RAHASIA_DOSEN', 'student_comment' => 'Publik', 'graded_by' => $dosen->id,
        ]);

        $response = $this->actingAs($mhs)->get(route('mahasiswa.nilai.index'))->assertOk();
        $response->assertSee('Publik')->assertDontSee('RAHASIA_DOSEN');
    }

    public function test_idor_zip_mahasiswa_lain_ditolak(): void
    {
        [, , $mhs, $sesi] = $this->setupExam();
        $other = User::create(['name' => 'Lain', 'npm' => '24105111098', 'password' => Hash::make('password123'), 'kelas_id' => $sesi->kelas_id]);
        $other->forceFill(['role' => 'mahasiswa'])->save();
        $attemptOther = ExamAttempt::create(['exam_session_id' => $sesi->id, 'user_id' => $other->id, 'started_at' => now()]);
        $sub = Submission::create([
            'exam_attempt_id' => $attemptOther->id, 'title' => 'Karya', 'live_url' => 'https://a.test',
            'repo_url' => 'https://b.test', 'zip_path' => 'submissions/zip/rahasia.zip', 'submitted_at' => now(),
        ]);

        $this->actingAs($mhs)->get(route('mahasiswa.zip.download', $sub))->assertForbidden();
    }

    public function test_status_polling_tampilkan_sisa_waktu_server(): void
    {
        [, , $mhs, $sesi] = $this->setupExam();
        $this->actingAs($mhs)->getJson(route('mahasiswa.ujian.status', $sesi))
            ->assertOk()->assertJson(['status' => 'open', 'started' => false]);
    }

    public function test_pengumpulan_berhasil_dan_zip_disimpan_privat_dengan_nama_acak(): void
    {
        Storage::fake('local');
        [, , $mhs, $sesi] = $this->setupExam();
        $attempt = ExamAttempt::create([
            'exam_session_id' => $sesi->id, 'user_id' => $mhs->id,
            'started_at' => now(), 'attendance_status' => 'hadir',
        ]);
        $zip = UploadedFile::fake()->create('karya-saya.zip', 128, 'application/zip');

        $this->actingAs($mhs)->post(route('mahasiswa.pengumpulan.store', $attempt), [
            'title' => 'Biodata Interaktif',
            'live_url' => 'https://biodata.vercel.app',
            'repo_url' => 'https://github.com/mhs/biodata',
            'zip_file' => $zip,
        ])->assertRedirect();

        $submission = $attempt->fresh()->submission;
        $this->assertNotNull($submission);
        $this->assertSame('Biodata Interaktif', $submission->title);
        $this->assertSame('karya-saya.zip', $submission->zip_original_name);
        $this->assertStringStartsWith('submissions/zip/', $submission->zip_path);
        $this->assertStringNotContainsString('karya-saya', $submission->zip_path);
        Storage::disk('local')->assertExists($submission->zip_path);
    }

    public function test_zip_lebih_dari_sepuluh_mb_ditolak(): void
    {
        Storage::fake('local');
        [, , $mhs, $sesi] = $this->setupExam();
        $attempt = ExamAttempt::create([
            'exam_session_id' => $sesi->id, 'user_id' => $mhs->id,
            'started_at' => now(), 'attendance_status' => 'hadir',
        ]);
        $zip = UploadedFile::fake()->create('besar.zip', 10241, 'application/zip');

        $this->actingAs($mhs)->post(route('mahasiswa.pengumpulan.store', $attempt), [
            'title' => 'Karya', 'live_url' => 'https://biodata.vercel.app',
            'repo_url' => 'https://github.com/mhs/biodata', 'zip_file' => $zip,
        ])->assertSessionHasErrors('zip_file');

        $this->assertSame(0, Submission::count());
    }

    public function test_zip_bukan_archive_dan_url_tidak_aman_ditolak(): void
    {
        Storage::fake('local');
        [, , $mhs, $sesi] = $this->setupExam();
        $attempt = ExamAttempt::create([
            'exam_session_id' => $sesi->id, 'user_id' => $mhs->id,
            'started_at' => now(), 'attendance_status' => 'hadir',
        ]);
        $file = UploadedFile::fake()->create('virus.php', 10, 'application/x-php');

        $this->actingAs($mhs)->post(route('mahasiswa.pengumpulan.store', $attempt), [
            'title' => 'Karya',
            'live_url' => 'javascript:alert(1)',
            'repo_url' => 'https://github.com/mhs/karya',
            'zip_file' => $file,
        ])->assertSessionHasErrors(['live_url', 'zip_file']);

        $this->assertSame(0, Submission::count());
    }
}
