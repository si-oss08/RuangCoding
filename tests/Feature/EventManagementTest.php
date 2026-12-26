<?php

namespace Tests\Feature;

use App\Exports\RekapEventExport;
use App\Models\Event;
use App\Models\Score;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\EventFixtures;
use Tests\TestCase;

class EventManagementTest extends TestCase
{
    use EventFixtures, RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Workshop Baru',
            'category' => 'Workshop',
            'mode' => 'offline',
            'venue' => 'Lab 1',
            'description' => 'Deskripsi workshop.',
            'starts_at' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(10)->addHours(4)->format('Y-m-d\TH:i'),
            'registration_deadline' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'quota' => 30,
            'status' => 'draft',
            'is_competition' => 0,
        ], $overrides);
    }

    public function test_dashboard_penyelenggara_hanya_menampilkan_event_miliknya(): void
    {
        $owner = $this->makeUser('penyelenggara');
        $other = $this->makeUser('penyelenggara');
        $mine = $this->makeEvent($owner, ['title' => 'Event Saya', 'slug' => 'event-saya']);
        $theirs = $this->makeEvent($other, ['title' => 'Event Lain', 'slug' => 'event-lain']);

        $this->actingAs($owner)->get(route('penyelenggara.dashboard'))
            ->assertOk()
            ->assertSee($mine->title)
            ->assertSee($mine->event_code)
            ->assertDontSee($theirs->title)
            ->assertDontSee($theirs->event_code);

        $this->actingAs($other)->get(route('penyelenggara.dashboard'))
            ->assertOk()
            ->assertSee($theirs->title)
            ->assertDontSee($mine->title);
    }

    public function test_penyelenggara_membuat_event_dengan_slug_dan_kode_otomatis(): void
    {
        $org = $this->makeUser('penyelenggara');

        $this->actingAs($org)->post(route('penyelenggara.event.store'), $this->payload())
            ->assertRedirect();

        $event = Event::where('title', 'Workshop Baru')->firstOrFail();
        $this->assertSame($org->id, $event->penyelenggara_id);
        $this->assertSame('draft', $event->status);
        $this->assertSame('workshop-baru', $event->slug);
        $this->assertMatchesRegularExpression('/^EVT-[A-HJ-NP-Z2-9]{6}$/', $event->event_code);
        $this->assertFalse($event->is_competition);
    }

    public function test_validasi_event_wajib_dan_batas_pengumpulan_untuk_kompetisi(): void
    {
        $org = $this->makeUser('penyelenggara');

        $this->actingAs($org)->post(route('penyelenggara.event.store'), [
            'title' => '',
            'category' => 'Tidak Ada',
            'mode' => 'aneh',
            'venue' => '',
            'description' => '',
            'starts_at' => '',
            'ends_at' => '',
            'registration_deadline' => '',
            'status' => 'ongoing',
            'is_competition' => 1,
        ])->assertSessionHasErrors(['title', 'category', 'mode', 'venue', 'description', 'starts_at', 'ends_at', 'registration_deadline', 'submission_deadline']);

        $this->actingAs($org)->post(route('penyelenggara.event.store'), $this->payload([
            'starts_at' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'registration_deadline' => now()->addDays(12)->format('Y-m-d\TH:i'),
        ]))->assertSessionHasErrors(['ends_at', 'registration_deadline']);

        $this->assertSame(0, Event::count());
    }

    public function test_update_event_tidak_mengubah_slug_dan_kode_event(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, ['status' => 'draft', 'slug' => 'event-awal']);
        $code = $event->event_code;

        $this->actingAs($org)->put(route('penyelenggara.event.update', $event), $this->payload([
            'title' => 'Judul Diperbarui',
            'category' => 'Seminar',
            'is_competition' => 1,
            'submission_deadline' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'status' => 'published',
        ]))->assertRedirect(route('penyelenggara.event.show', $event));

        $event->refresh();
        $this->assertSame('Judul Diperbarui', $event->title);
        $this->assertSame('event-awal', $event->slug);
        $this->assertSame($code, $event->event_code);
        $this->assertSame('published', $event->status);
        $this->assertTrue($event->is_competition);
    }

    public function test_penyelenggara_lain_tidak_dapat_mengelola_event(): void
    {
        $owner = $this->makeUser('penyelenggara');
        $other = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($owner, ['slug' => 'event-pemilik']);

        $this->actingAs($other)->get(route('penyelenggara.event.show', $event))->assertForbidden();
        $this->actingAs($other)->get(route('penyelenggara.event.edit', $event))->assertForbidden();
        $this->actingAs($other)->put(route('penyelenggara.event.update', $event), $this->payload())->assertForbidden();
        $this->actingAs($other)->delete(route('penyelenggara.event.destroy', $event))->assertForbidden();
        $this->actingAs($other)->post(route('penyelenggara.event.publish', $event))->assertForbidden();
        $this->actingAs($other)->post(route('penyelenggara.event.publish-result', $event))->assertForbidden();
        $this->actingAs($other)->get(route('penyelenggara.export.xlsx', $event))->assertForbidden();
        $this->assertDatabaseHas('events', ['id' => $event->id]);
    }

    public function test_penyelenggara_menerbitkan_dan_menarik_event_dari_katalog(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, ['status' => 'draft']);

        $this->actingAs($org)->post(route('penyelenggara.event.publish', $event))->assertRedirect();
        $this->assertSame('published', $event->fresh()->status);

        $this->actingAs($org)->post(route('penyelenggara.event.publish', $event))->assertRedirect();
        $this->assertSame('draft', $event->fresh()->status);
    }

    public function test_event_berlangsung_tidak_dapat_dikembalikan_ke_draft(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, ['status' => 'ongoing']);

        $this->actingAs($org)->from(route('penyelenggara.event.show', $event))
            ->post(route('penyelenggara.event.publish', $event))
            ->assertSessionHasErrors('status');
        $this->assertSame('ongoing', $event->fresh()->status);
    }

    public function test_publikasi_hasil_kompetisi_dapat_dinyalakan_dan_ditarik(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, ['is_competition' => true]);

        $this->actingAs($org)->post(route('penyelenggara.event.publish-result', $event))->assertRedirect();
        $this->assertTrue($event->fresh()->is_result_published);

        $this->actingAs($org)->post(route('penyelenggara.event.publish-result', $event))->assertRedirect();
        $this->assertFalse($event->fresh()->is_result_published);

        $nonCompetition = $this->makeEvent($org, ['is_competition' => false, 'slug' => 'non-kompetisi']);
        $this->actingAs($org)->from(route('penyelenggara.event.show', $nonCompetition))
            ->post(route('penyelenggara.event.publish-result', $nonCompetition))
            ->assertSessionHasErrors('result');
    }

    public function test_penyelenggara_menghapus_event_miliknya(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org);

        $this->actingAs($org)->delete(route('penyelenggara.event.destroy', $event))
            ->assertRedirect(route('penyelenggara.dashboard'));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_export_excel_milik_sendiri_tidak_memuat_catatan_privat(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);
        Score::create([
            'event_registration_id' => $reg->id,
            'innovation' => 80, 'functionality' => 80, 'code_quality' => 80, 'presentation' => 80,
            'total' => 80, 'private_note' => 'RAHASIA_JURI', 'participant_feedback' => 'Umpan publik',
            'scored_by' => $org->id,
        ]);

        $response = $this->actingAs($org)->get(route('penyelenggara.export.xlsx', $event));
        $response->assertOk();
        $this->assertStringContainsString('spreadsheetml', strtolower((string) $response->headers->get('content-type')));
        $this->assertStringContainsString('.xlsx', strtolower((string) $response->headers->get('content-disposition')));

        $rows = (new RekapEventExport($event))->collection();
        $this->assertCount(1, $rows);
        $row = $rows->first();
        $this->assertContains('Umpan publik', $row);
        $this->assertNotContains('RAHASIA_JURI', $row);
    }

    public function test_reset_password_peserta_pada_event_miliknya_dan_tolak_event_lain(): void
    {
        $org = $this->makeUser('penyelenggara');
        $other = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org);
        $peserta = $this->makeUser('peserta');
        $this->makeRegistration($event, $peserta);
        $oldHash = $peserta->password;

        $this->actingAs($org)->post(route('penyelenggara.akun.reset', $peserta), ['npm' => $peserta->npm])
            ->assertRedirect();

        $peserta->refresh();
        $this->assertTrue($peserta->must_change_password);
        $this->assertNotSame($oldHash, $peserta->password);
        $this->assertDatabaseHas('audit_logs', ['action' => 'account.password_reset', 'auditable_id' => $peserta->id]);

        $this->actingAs($other)->post(route('penyelenggara.akun.reset', $peserta), ['npm' => $peserta->npm])
            ->assertForbidden();
    }

    public function test_akun_penyelenggara_hanya_dibuat_lewat_perintah_artisan(): void
    {
        $this->artisan('app:make-penyelenggara', [
            'email' => 'orgbaru@test.id',
            'name' => 'Penyelenggara Baru',
            '--password' => 'password123',
        ])->assertSuccessful();

        $this->assertDatabaseHas('users', [
            'email' => 'orgbaru@test.id',
            'name' => 'Penyelenggara Baru',
            'role' => 'penyelenggara',
        ]);
    }
}
