<?php

namespace Tests\Feature;

use App\Models\Score;
use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\EventFixtures;
use Tests\TestCase;

class SubmissionScoringTest extends TestCase
{
    use EventFixtures, RefreshDatabase;

    private function competitionSetup(array $eventAttrs = []): array
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, $eventAttrs);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);

        return [$org, $event, $peserta, $reg];
    }

    public function test_peserta_mengirim_karya_dan_zip_disimpan_privat_dengan_nama_acak(): void
    {
        Storage::fake('local');
        [, , $peserta, $reg] = $this->competitionSetup();
        $zip = UploadedFile::fake()->create('karya-saya.zip', 128, 'application/zip');

        $this->actingAs($peserta)->post(route('peserta.karya.store', $reg), [
            'title' => 'Biodata Interaktif',
            'description' => 'Karya demo',
            'live_url' => 'https://biodata.example.com',
            'repo_url' => 'https://github.com/peserta/biodata',
            'zip_file' => $zip,
        ])->assertRedirect();

        $submission = $reg->fresh()->submission;
        $this->assertNotNull($submission);
        $this->assertSame('Biodata Interaktif', $submission->title);
        $this->assertSame('karya-saya.zip', $submission->zip_original_name);
        $this->assertStringStartsWith('submissions/zip/', $submission->zip_path);
        $this->assertMatchesRegularExpression('#^submissions/zip/[A-Za-z0-9]{40}\.zip$#', $submission->zip_path);
        $this->assertStringNotContainsString('karya-saya', $submission->zip_path);
        Storage::disk('local')->assertExists($submission->zip_path);
    }

    public function test_pengiriman_ulang_memperbarui_karya_tanpa_duplikat(): void
    {
        Storage::fake('local');
        [, , $peserta, $reg] = $this->competitionSetup();

        $this->actingAs($peserta)->post(route('peserta.karya.store', $reg), [
            'title' => 'Versi Satu',
            'live_url' => 'https://satu.example.com',
            'repo_url' => 'https://github.com/a/satu',
        ])->assertRedirect();

        $this->actingAs($peserta)->post(route('peserta.karya.store', $reg), [
            'title' => 'Versi Dua',
            'live_url' => 'https://dua.example.com',
            'repo_url' => 'https://github.com/a/dua',
        ])->assertRedirect();

        $this->assertSame(1, Submission::where('event_registration_id', $reg->id)->count());
        $this->assertSame('Versi Dua', $reg->fresh()->submission->title);
    }

    public function test_pengumpulan_ditolak_setelah_batas_waktu(): void
    {
        Storage::fake('local');
        [, , $peserta, $reg] = $this->competitionSetup([
            'submission_deadline' => now()->subMinute(),
        ]);

        $this->actingAs($peserta)->post(route('peserta.karya.store', $reg), [
            'title' => 'Terlambat',
            'live_url' => 'https://telat.example.com',
            'repo_url' => 'https://github.com/a/telat',
        ])->assertStatus(422);

        $this->assertSame(0, Submission::count());
    }

    public function test_pengumpulan_ditolak_untuk_event_nonkompetisi(): void
    {
        [, , $peserta, $reg] = $this->competitionSetup(['is_competition' => false]);

        $this->actingAs($peserta)->post(route('peserta.karya.store', $reg), [
            'title' => 'Karya',
            'live_url' => 'https://a.example.com',
            'repo_url' => 'https://github.com/a/b',
        ])->assertStatus(422);

        $this->assertSame(0, Submission::count());
    }

    public function test_zip_lebih_dari_sepuluh_mb_dan_bukan_zip_ditolak(): void
    {
        Storage::fake('local');
        [, , $peserta, $reg] = $this->competitionSetup();

        $besar = UploadedFile::fake()->create('besar.zip', 10241, 'application/zip');
        $this->actingAs($peserta)->post(route('peserta.karya.store', $reg), [
            'title' => 'Karya',
            'live_url' => 'https://a.example.com',
            'repo_url' => 'https://github.com/a/b',
            'zip_file' => $besar,
        ])->assertSessionHasErrors('zip_file');

        $file = UploadedFile::fake()->create('virus.php', 10, 'application/x-php');
        $this->actingAs($peserta)->post(route('peserta.karya.store', $reg), [
            'title' => 'Karya',
            'live_url' => 'javascript:alert(1)',
            'repo_url' => 'https://github.com/a/b',
            'zip_file' => $file,
        ])->assertSessionHasErrors(['live_url', 'zip_file']);

        $this->assertSame(0, Submission::count());
    }

    public function test_peserta_lain_tidak_dapat_mengirim_karya_atau_mengunduh_zip(): void
    {
        Storage::fake('local');
        [, , $peserta, $reg] = $this->competitionSetup();
        $other = $this->makeUser('peserta');

        $this->actingAs($other)->post(route('peserta.karya.store', $reg), [
            'title' => 'Ambil alih',
            'live_url' => 'https://a.example.com',
            'repo_url' => 'https://github.com/a/b',
        ])->assertForbidden();

        Storage::disk('local')->put('submissions/zip/rahasia.zip', 'isi');
        $submission = Submission::create([
            'event_registration_id' => $reg->id,
            'title' => 'Karya', 'live_url' => 'https://a.example.com',
            'repo_url' => 'https://github.com/a/b', 'zip_path' => 'submissions/zip/rahasia.zip',
            'zip_original_name' => 'kode.zip', 'zip_size' => 3, 'submitted_at' => now(),
        ]);

        $this->actingAs($other)->get(route('peserta.zip.download', $submission))->assertForbidden();
        $this->actingAs($peserta)->get(route('peserta.zip.download', $submission))->assertOk();
    }

    public function test_zip_dapat_diunduh_penyelenggara_pemilik_tetapi_bukan_penyelenggara_lain(): void
    {
        Storage::fake('local');
        [$org, , , $reg] = $this->competitionSetup();
        $otherOrg = $this->makeUser('penyelenggara');
        Storage::disk('local')->put('submissions/zip/rahasia.zip', 'isi');
        $submission = Submission::create([
            'event_registration_id' => $reg->id,
            'title' => 'Karya', 'live_url' => 'https://a.example.com',
            'repo_url' => 'https://github.com/a/b', 'zip_path' => 'submissions/zip/rahasia.zip',
            'zip_original_name' => 'kode.zip', 'zip_size' => 3, 'submitted_at' => now(),
        ]);

        $this->actingAs($org)->get(route('peserta.zip.download', $submission))->assertOk();
        $this->actingAs($otherOrg)->get(route('peserta.zip.download', $submission))->assertForbidden();
    }

    public function test_form_penilaian_hanya_dapat_dibuka_penyelenggara_pemilik(): void
    {
        [$org, , , $reg] = $this->competitionSetup();
        $other = $this->makeUser('penyelenggara');

        $this->actingAs($org)->get(route('penyelenggara.skor.create', $reg))
            ->assertOk()
            ->assertSee('PENILAIAN_JURI');

        $this->actingAs($other)->get(route('penyelenggara.skor.create', $reg))->assertForbidden();
        $this->actingAs($other)->post(route('penyelenggara.skor.store', $reg), [
            'innovation' => 80, 'functionality' => 80, 'code_quality' => 80, 'presentation' => 80,
        ])->assertForbidden();
    }

    public function test_validasi_komponen_skor_wajib_dan_rentang_nol_sampai_seratus(): void
    {
        [$org, , , $reg] = $this->competitionSetup();

        $this->actingAs($org)->post(route('penyelenggara.skor.store', $reg), [
            'innovation' => 101, 'functionality' => 80, 'code_quality' => 80, 'presentation' => 80,
        ])->assertSessionHasErrors('innovation');

        $this->actingAs($org)->post(route('penyelenggara.skor.store', $reg), [
            'innovation' => 80, 'functionality' => 80, 'presentation' => 80,
        ])->assertSessionHasErrors('code_quality');

        $this->assertSame(0, Score::count());
    }

    public function test_skor_dihitung_server_dan_update_menimpa_skor_lama(): void
    {
        [$org, , , $reg] = $this->competitionSetup();

        $this->actingAs($org)->post(route('penyelenggara.skor.store', $reg), [
            'innovation' => 90, 'functionality' => 88, 'code_quality' => 86, 'presentation' => 92,
            'private_note' => 'Catatan awal', 'participant_feedback' => 'Bagus',
        ])->assertRedirect();

        $score = $reg->fresh()->score;
        $this->assertEquals(88.90, (float) $score->total);
        $this->assertSame('Catatan awal', $score->private_note);

        $this->actingAs($org)->post(route('penyelenggara.skor.store', $reg), [
            'innovation' => 80, 'functionality' => 80, 'code_quality' => 80, 'presentation' => 80,
            'private_note' => 'Catatan revisi', 'participant_feedback' => 'Lebih baik',
        ])->assertRedirect();

        $this->assertSame(1, Score::where('event_registration_id', $reg->id)->count());
        $score->refresh();
        $this->assertEquals(80.00, (float) $score->total);
        $this->assertSame('Catatan revisi', $score->private_note);
    }

    public function test_hasil_peserta_terkunci_sebelum_dipublikasikan_dan_catatan_privat_tidak_bocor(): void
    {
        [$org, $event, $peserta, $reg] = $this->competitionSetup();
        $teman = $this->makeUser('peserta');
        $regTeman = $this->makeRegistration($event, $teman);
        Score::create([
            'event_registration_id' => $reg->id,
            'innovation' => 90, 'functionality' => 88, 'code_quality' => 86, 'presentation' => 92,
            'total' => 88.90, 'private_note' => 'RAHASIA_JURI', 'participant_feedback' => 'Kerja bagus',
            'scored_by' => $org->id,
        ]);
        Score::create([
            'event_registration_id' => $regTeman->id,
            'innovation' => 70, 'functionality' => 70, 'code_quality' => 70, 'presentation' => 70,
            'total' => 70.00, 'private_note' => 'RAHASIA_TEMAN', 'participant_feedback' => 'Cukup',
            'scored_by' => $org->id,
        ]);

        $this->actingAs($peserta)->get(route('peserta.tiket.show', $reg))
            ->assertOk()
            ->assertSee('HASIL MASIH TERKUNCI')
            ->assertDontSee('RAHASIA_JURI')
            ->assertDontSee('88.90');

        $this->actingAs($peserta)->get(route('peserta.hasil.index'))
            ->assertOk()
            ->assertSee('Belum ada hasil yang dipublikasikan')
            ->assertDontSee('RAHASIA_JURI');

        $event->update(['is_result_published' => true]);

        $this->actingAs($peserta)->get(route('peserta.tiket.show', $reg))
            ->assertOk()
            ->assertSee('88.90')
            ->assertSee('Kerja bagus')
            ->assertDontSee('RAHASIA_JURI');

        $this->actingAs($peserta)->get(route('peserta.hasil.index'))
            ->assertOk()
            ->assertSee('88.90')
            ->assertSee('Kerja bagus')
            ->assertSee($teman->name)
            ->assertSee($teman->npm)
            ->assertDontSee('RAHASIA_JURI')
            ->assertDontSee('RAHASIA_TEMAN');
    }

    public function test_papan_peringkat_publik_terurut_menurun_setelah_hasil_dipublikasikan(): void
    {
        [$org, $event, $peserta, $reg] = $this->competitionSetup();
        $teman = $this->makeUser('peserta');
        $regTeman = $this->makeRegistration($event, $teman);
        Score::create([
            'event_registration_id' => $reg->id,
            'innovation' => 90, 'functionality' => 88, 'code_quality' => 86, 'presentation' => 92,
            'total' => 88.90, 'private_note' => 'RAHASIA_JURI', 'scored_by' => $org->id,
        ]);
        Score::create([
            'event_registration_id' => $regTeman->id,
            'innovation' => 95, 'functionality' => 95, 'code_quality' => 95, 'presentation' => 95,
            'total' => 95.00, 'private_note' => 'RAHASIA_TEMAN', 'scored_by' => $org->id,
        ]);
        $event->update(['is_result_published' => true]);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSeeInOrder([$teman->name, $peserta->name])
            ->assertDontSee('RAHASIA_JURI')
            ->assertDontSee('RAHASIA_TEMAN');
    }

    public function test_tiket_polling_menampilkan_status_dan_kemampuan_kirim_karya(): void
    {
        [$org, $event, $peserta, $reg] = $this->competitionSetup();
        $event->update([
            'status' => 'ongoing',
            'checkin_code' => 'CHK-ABCDEF',
            'checkin_opened_at' => now(),
            'checkin_closes_at' => now()->addMinutes(20),
        ]);

        $this->actingAs($peserta)->getJson(route('peserta.tiket.status', $reg))
            ->assertOk()
            ->assertJson([
                'status' => 'ongoing',
                'checkin_open' => true,
                'checked_in' => false,
                'can_submit' => true,
            ]);
    }
}
