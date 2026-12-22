<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\ExamSession;
use App\Models\Grade;
use App\Models\Kelas;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GradingTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{0: User, 1: Kelas, 2: User, 3: ExamSession, 4: ExamAttempt} */
    private function setupAttempt(): array
    {
        $dosen = User::create(['name' => 'Dosen', 'email' => 'dosen@test.id', 'password' => Hash::make('password123')]);
        $dosen->forceFill(['role' => 'dosen'])->save();

        $kelas = Kelas::create([
            'dosen_id' => $dosen->id, 'name' => '5.2', 'subject' => 'Web', 'class_code' => 'KLSABC123',
        ]);

        $mhs = User::create([
            'name' => 'Mahasiswa Satu', 'npm' => '24105111099',
            'password' => Hash::make('password123'), 'kelas_id' => $kelas->id,
        ]);
        $mhs->forceFill(['role' => 'mahasiswa'])->save();

        $session = ExamSession::create([
            'kelas_id' => $kelas->id, 'exam_code' => 'UASABCDEF', 'duration_minutes' => 60,
            'status' => 'open', 'opened_at' => now(), 'ends_at' => now()->addMinutes(60),
        ]);

        $attempt = ExamAttempt::create([
            'exam_session_id' => $session->id, 'user_id' => $mhs->id, 'started_at' => now(),
        ]);

        return [$dosen->fresh(), $kelas, $mhs->fresh(), $session, $attempt];
    }

    public function test_form_penilaian_hanya_dapat_dibuka_dosen_pemilik(): void
    {
        [$dosen, , , , $attempt] = $this->setupAttempt();

        $this->actingAs($dosen)
            ->get(route('dosen.nilai.create', $attempt))
            ->assertOk()
            ->assertSee('FORM_PENILAIAN_DOSEN');

        $other = User::create(['name' => 'Dosen Lain', 'email' => 'lain@test.id', 'password' => Hash::make('password123')]);
        $other->forceFill(['role' => 'dosen'])->save();

        $this->actingAs($other)->get(route('dosen.nilai.create', $attempt))->assertForbidden();
        $this->actingAs($other)->post(route('dosen.nilai.store', $attempt), [
            'fungsi' => 80, 'kode' => 80, 'uiux' => 80, 'kreatif' => 80,
        ])->assertForbidden();
    }

    public function test_validasi_komponen_nilai_wajib_dan_rentang_nol_sampai_seratus(): void
    {
        [$dosen, , , , $attempt] = $this->setupAttempt();

        $this->actingAs($dosen)->post(route('dosen.nilai.store', $attempt), [
            'fungsi' => 101, 'kode' => 80, 'uiux' => 80, 'kreatif' => 80,
        ])->assertSessionHasErrors('fungsi');

        $this->actingAs($dosen)->post(route('dosen.nilai.store', $attempt), [
            'fungsi' => 80, 'uiux' => 80, 'kreatif' => 80,
        ])->assertSessionHasErrors('kode');

        $this->assertSame(0, Grade::count());
    }

    public function test_nilai_dihitung_server_dan_update_menimpa_nilai_lama(): void
    {
        [$dosen, , , , $attempt] = $this->setupAttempt();

        $this->actingAs($dosen)->post(route('dosen.nilai.store', $attempt), [
            'fungsi' => 100, 'kode' => 50, 'uiux' => 50, 'kreatif' => 50,
            'dosen_note' => 'Catatan awal', 'student_comment' => 'Bagus',
        ])->assertRedirect();

        $grade = $attempt->fresh()->grade;
        $this->assertEquals(72.5, (float) $grade->total);

        $this->actingAs($dosen)->post(route('dosen.nilai.store', $attempt), [
            'fungsi' => 80, 'kode' => 80, 'uiux' => 80, 'kreatif' => 80,
            'dosen_note' => 'Catatan revisi', 'student_comment' => 'Lebih baik',
        ])->assertRedirect();

        $this->assertSame(1, Grade::where('exam_attempt_id', $attempt->id)->count());
        $this->assertEquals(80.0, (float) $attempt->fresh()->grade->total);
        $this->assertSame('Catatan revisi', $attempt->fresh()->grade->dosen_note);
    }

    public function test_publikasi_nilai_kelas_dapat_dinyalakan_dan_ditarik(): void
    {
        [$dosen, $kelas] = $this->setupAttempt();

        $this->actingAs($dosen)->post(route('dosen.kelas.publish', $kelas))->assertRedirect();
        $this->assertTrue($kelas->fresh()->is_published);

        $this->actingAs($dosen)->post(route('dosen.kelas.publish', $kelas))->assertRedirect();
        $this->assertFalse($kelas->fresh()->is_published);
    }

    public function test_mahasiswa_melihat_halaman_terkunci_sebelum_nilai_dipublikasikan(): void
    {
        [$dosen, , $mhs, , $attempt] = $this->setupAttempt();
        Grade::create([
            'exam_attempt_id' => $attempt->id, 'fungsi' => 90, 'kode' => 80, 'uiux' => 70, 'kreatif' => 60,
            'total' => 80.5, 'graded_by' => $dosen->id,
        ]);

        $this->actingAs($mhs)
            ->get(route('mahasiswa.nilai.index'))
            ->assertOk()
            ->assertSee('Nilai belum dipublikasikan oleh dosen.');
    }

    public function test_mahasiswa_melihat_nilai_pribadi_dan_daftar_kelas_tanpa_catatan_privat(): void
    {
        [$dosen, $kelas, $mhs, $session, $attempt] = $this->setupAttempt();
        $kelas->update(['is_published' => true]);

        $teman = User::create([
            'name' => 'Mahasiswa Dua', 'npm' => '24105111098',
            'password' => Hash::make('password123'), 'kelas_id' => $kelas->id,
        ]);
        $teman->forceFill(['role' => 'mahasiswa'])->save();
        $attemptTeman = ExamAttempt::create([
            'exam_session_id' => $session->id, 'user_id' => $teman->id, 'started_at' => now(),
        ]);

        Grade::create([
            'exam_attempt_id' => $attempt->id, 'fungsi' => 90, 'kode' => 80, 'uiux' => 70, 'kreatif' => 60,
            'total' => 80.5, 'dosen_note' => 'RAHASIA_DOSEN', 'student_comment' => 'Kerja bagus',
            'graded_by' => $dosen->id,
        ]);
        Grade::create([
            'exam_attempt_id' => $attemptTeman->id, 'fungsi' => 80, 'kode' => 80, 'uiux' => 80, 'kreatif' => 80,
            'total' => 80.0, 'graded_by' => $dosen->id,
        ]);

        $this->actingAs($mhs)
            ->get(route('mahasiswa.nilai.index'))
            ->assertOk()
            ->assertSee('80.50')
            ->assertSee('Kerja bagus')
            ->assertSee('Mahasiswa Dua')
            ->assertSee('24105111098')
            ->assertDontSee('RAHASIA_DOSEN');
    }

    public function test_export_excel_dapat_diunduh_dosen_pemilik(): void
    {
        [$dosen, , , $session] = $this->setupAttempt();

        $response = $this->actingAs($dosen)->get(route('dosen.export.xlsx', $session));

        $response->assertOk();
        $this->assertStringContainsString(
            'spreadsheetml',
            strtolower((string) $response->headers->get('content-type'))
        );
        $this->assertStringContainsString(
            '.xlsx',
            strtolower((string) $response->headers->get('content-disposition'))
        );
    }

    public function test_zip_dapat_diunduh_pemilik_dan_dosen_kelas_tetapi_bukan_mahasiswa_lain(): void
    {
        Storage::fake('local');
        [$dosen, $kelas, $mhs, $session, $attempt] = $this->setupAttempt();

        Storage::disk('local')->put('submissions/zip/rahasia.zip', 'isi-zip');
        $submission = Submission::create([
            'exam_attempt_id' => $attempt->id, 'title' => 'Karya', 'live_url' => 'https://a.test',
            'repo_url' => 'https://b.test', 'zip_path' => 'submissions/zip/rahasia.zip',
            'zip_original_name' => 'kode.zip', 'zip_size' => 7, 'submitted_at' => now(),
        ]);

        $this->actingAs($mhs)->get(route('mahasiswa.zip.download', $submission))->assertOk();
        $this->actingAs($dosen)->get(route('mahasiswa.zip.download', $submission))->assertOk();

        $other = User::create([
            'name' => 'Mahasiswa Lain', 'npm' => '24105111098',
            'password' => Hash::make('password123'), 'kelas_id' => $kelas->id,
        ]);
        $other->forceFill(['role' => 'mahasiswa'])->save();

        $this->actingAs($other)->get(route('mahasiswa.zip.download', $submission))->assertForbidden();
    }
}
