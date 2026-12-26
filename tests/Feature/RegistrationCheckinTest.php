<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\EventFixtures;
use Tests\TestCase;

class RegistrationCheckinTest extends TestCase
{
    use EventFixtures, RefreshDatabase;

    public function test_peserta_mendaftar_event_dan_mendapat_tiket_unik(): void
    {
        $event = $this->makeEvent($this->makeUser('penyelenggara'));
        $peserta = $this->makeUser('peserta');

        $response = $this->actingAs($peserta)->post(route('peserta.event.register', $event));
        $response->assertRedirect();

        $registration = $event->registrations()->where('user_id', $peserta->id)->firstOrFail();
        $this->assertSame('confirmed', $registration->status);
        $this->assertMatchesRegularExpression('/^TIX-[A-HJ-NP-Z2-9]{8}$/', $registration->ticket_code);
        $this->assertSame('belum_hadir', $registration->attendance_status);
    }

    public function test_pendaftaran_ganda_event_yang_sama_ditolak(): void
    {
        $event = $this->makeEvent($this->makeUser('penyelenggara'));
        $peserta = $this->makeUser('peserta');
        $this->makeRegistration($event, $peserta);

        $this->actingAs($peserta)->from(route('events.show', $event))
            ->post(route('peserta.event.register', $event))
            ->assertSessionHasErrors('registration');

        $this->assertSame(1, $event->registrations()->count());
    }

    public function test_pendaftaran_ditolak_saat_ditutup_atau_kuota_penuh(): void
    {
        $org = $this->makeUser('penyelenggara');
        $closed = $this->makeEvent($org, ['slug' => 'ditutup', 'registration_deadline' => now()->subMinute()]);
        $full = $this->makeEvent($org, ['slug' => 'penuh', 'quota' => 1]);
        $this->makeRegistration($full, $this->makeUser('peserta'));
        $peserta = $this->makeUser('peserta');

        $this->actingAs($peserta)->from(route('events.show', $closed))
            ->post(route('peserta.event.register', $closed))
            ->assertSessionHasErrors('registration');

        $this->actingAs($peserta)->from(route('events.show', $full))
            ->post(route('peserta.event.register', $full))
            ->assertSessionHasErrors('registration');

        $this->assertDatabaseMissing('event_registrations', ['event_id' => $closed->id, 'user_id' => $peserta->id]);
        $this->assertDatabaseMissing('event_registrations', ['event_id' => $full->id, 'user_id' => $peserta->id]);
    }

    public function test_peserta_dapat_membatalkan_sebelum_event_dimulai(): void
    {
        $event = $this->makeEvent($this->makeUser('penyelenggara'), ['starts_at' => now()->addDays(2)]);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);

        $this->actingAs($peserta)->delete(route('peserta.registration.cancel', $reg))
            ->assertRedirect(route('peserta.dashboard'));

        $reg->refresh();
        $this->assertSame('cancelled', $reg->status);
        $this->assertNotNull($reg->cancelled_at);
    }

    public function test_pembatalan_ditolak_setelah_event_dimulai_atau_setelah_checkin(): void
    {
        $org = $this->makeUser('penyelenggara');
        $started = $this->makeEvent($org, ['slug' => 'mulai', 'starts_at' => now()->subMinute()]);
        $peserta = $this->makeUser('peserta');
        $regStarted = $this->makeRegistration($started, $peserta);

        $this->actingAs($peserta)->from(route('peserta.dashboard'))
            ->delete(route('peserta.registration.cancel', $regStarted))
            ->assertSessionHasErrors('registration');
        $this->assertSame('confirmed', $regStarted->fresh()->status);

        $upcoming = $this->makeEvent($org, ['slug' => 'upcoming', 'starts_at' => now()->addDays(2)]);
        $regChecked = $this->makeRegistration($upcoming, $this->makeUser('peserta'), [
            'attendance_status' => 'hadir', 'checked_in_at' => now(),
        ]);

        $this->actingAs($regChecked->user)->from(route('peserta.dashboard'))
            ->delete(route('peserta.registration.cancel', $regChecked))
            ->assertSessionHasErrors('registration');
    }

    public function test_buka_checkin_membuat_kode_dan_audit_serta_menolak_buka_ganda(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org);

        $this->actingAs($org)->post(route('penyelenggara.checkin.open', $event), [
            'duration_minutes' => 30,
            'late_threshold_minutes' => 10,
        ])->assertRedirect(route('penyelenggara.checkin.projector', $event));

        $event->refresh();
        $this->assertMatchesRegularExpression('/^CHK-[A-HJ-NP-Z2-9]{6}$/', $event->checkin_code);
        $this->assertTrue($event->isCheckinOpen());
        $this->assertSame('ongoing', $event->status);
        $this->assertSame(10, $event->late_threshold_minutes);
        $this->assertDatabaseHas('audit_logs', ['action' => 'checkin.opened', 'auditable_id' => $event->id]);

        $this->actingAs($org)->from(route('penyelenggara.event.show', $event))
            ->post(route('penyelenggara.checkin.open', $event), ['duration_minutes' => 30])
            ->assertSessionHasErrors('checkin');
    }

    public function test_checkin_kode_benar_menandai_hadir_dan_kode_salah_ditolak(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, [
            'checkin_code' => 'CHK-ABCDEF',
            'checkin_opened_at' => now(),
            'checkin_closes_at' => now()->addMinutes(30),
            'status' => 'ongoing',
        ]);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);

        $this->actingAs($peserta)->from(route('peserta.tiket.show', $reg))
            ->post(route('peserta.tiket.checkin', $reg), ['checkin_code' => 'CHK-SALAH'])
            ->assertSessionHasErrors('checkin_code');
        $this->assertNull($reg->fresh()->checked_in_at);

        $this->actingAs($peserta)->post(route('peserta.tiket.checkin', $reg), ['checkin_code' => 'chk-abcdef'])
            ->assertRedirect();
        $this->assertSame('hadir', $reg->fresh()->attendance_status);
        $this->assertNotNull($reg->fresh()->checked_in_at);
    }

    public function test_checkin_setelah_batas_terlambat_ditandai_terlambat(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, [
            'checkin_code' => 'CHK-ABCDEF',
            'checkin_opened_at' => now()->subMinutes(20),
            'checkin_closes_at' => now()->addMinutes(20),
            'late_threshold_minutes' => 10,
            'status' => 'ongoing',
        ]);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);

        $this->actingAs($peserta)->post(route('peserta.tiket.checkin', $reg), ['checkin_code' => 'CHK-ABCDEF'])
            ->assertRedirect();
        $this->assertSame('terlambat', $reg->fresh()->attendance_status);
    }

    public function test_checkin_ditolak_setelah_ditutup_atau_terlambat(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, [
            'checkin_code' => 'CHK-ABCDEF',
            'checkin_opened_at' => now()->subHour(),
            'checkin_closes_at' => now()->subMinute(),
            'status' => 'ongoing',
        ]);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);

        $this->actingAs($peserta)->from(route('peserta.tiket.show', $reg))
            ->post(route('peserta.tiket.checkin', $reg), ['checkin_code' => 'CHK-ABCDEF'])
            ->assertSessionHasErrors('checkin_code');
        $this->assertNull($reg->fresh()->checked_in_at);
    }

    public function test_rotasi_kode_membuat_kode_lama_tidak_berlaku_dan_tercatat_di_audit(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, [
            'checkin_code' => 'CHK-LAMA23',
            'checkin_opened_at' => now(),
            'checkin_closes_at' => now()->addMinutes(30),
            'status' => 'ongoing',
        ]);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);

        $this->actingAs($org)->post(route('penyelenggara.checkin.rotate', $event))->assertRedirect();
        $event->refresh();
        $this->assertNotSame('CHK-LAMA23', $event->checkin_code);
        $this->assertDatabaseHas('audit_logs', ['action' => 'checkin.code_rotated', 'auditable_id' => $event->id]);

        $this->actingAs($peserta)->from(route('peserta.tiket.show', $reg))
            ->post(route('peserta.tiket.checkin', $reg), ['checkin_code' => 'CHK-LAMA23'])
            ->assertSessionHasErrors('checkin_code');
    }

    public function test_perpanjang_dan_tutup_checkin(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, [
            'checkin_code' => 'CHK-ABCDEF',
            'checkin_opened_at' => now(),
            'checkin_closes_at' => now()->addMinutes(30),
            'status' => 'ongoing',
        ]);
        $before = $event->checkin_closes_at->copy();

        $this->actingAs($org)->post(route('penyelenggara.checkin.extend', $event), ['minutes' => 15])
            ->assertRedirect();
        $event->refresh();
        $this->assertTrue($event->checkin_closes_at->equalTo($before->copy()->addMinutes(15)));
        $this->assertDatabaseHas('audit_logs', ['action' => 'checkin.extended', 'auditable_id' => $event->id]);

        $this->actingAs($org)->post(route('penyelenggara.checkin.close', $event))
            ->assertRedirect(route('penyelenggara.event.show', $event));
        $event->refresh();
        $this->assertNull($event->checkin_code);
        $this->assertFalse($event->isCheckinOpen());
        $this->assertDatabaseHas('audit_logs', ['action' => 'checkin.closed', 'auditable_id' => $event->id]);
    }

    public function test_penyelenggara_mengubah_kehadiran_dan_verifikasi_tidak_mengubah_status(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);

        $this->actingAs($org)->patch(route('penyelenggara.registration.attendance', $reg), [
            'attendance_status' => 'izin',
        ])->assertRedirect();

        $reg->refresh();
        $this->assertSame('izin', $reg->attendance_status);
        $this->assertNull($reg->checked_in_at);
        $this->assertNull($reg->attendance_verified_at);

        $this->actingAs($org)->post(route('penyelenggara.registration.verify', $reg))->assertRedirect();
        $reg->refresh();
        $this->assertSame('izin', $reg->attendance_status);
        $this->assertNotNull($reg->attendance_verified_at);

        $this->actingAs($org)->post(route('penyelenggara.registration.verify', $reg))->assertRedirect();
        $this->assertNull($reg->fresh()->attendance_verified_at);

        $this->actingAs($org)->patch(route('penyelenggara.registration.attendance', $reg), [
            'attendance_status' => 'hadir',
        ])->assertRedirect();
        $reg->refresh();
        $this->assertSame('hadir', $reg->attendance_status);
        $this->assertNotNull($reg->checked_in_at);
    }

    public function test_monitoring_dan_polling_status_checkin(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, [
            'checkin_code' => 'CHK-ABCDEF',
            'checkin_opened_at' => now(),
            'checkin_closes_at' => now()->addMinutes(30),
            'status' => 'ongoing',
        ]);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);

        $this->actingAs($org)->get(route('penyelenggara.monitoring.index', $event))
            ->assertOk()
            ->assertSee('MONITORING_EVENT')
            ->assertSee($peserta->name);

        $this->actingAs($org)->get(route('penyelenggara.checkin.projector', $event))
            ->assertOk()
            ->assertSee('CHK-ABCDEF');

        $this->actingAs($org)->getJson(route('penyelenggara.event.status', $event))
            ->assertOk()
            ->assertJsonPath('checkin_open', true)
            ->assertJsonPath('counts.registered', 1)
            ->assertJsonPath('counts.checked_in', 0)
            ->assertHeader('Cache-Control', 'no-store, private');

        $this->actingAs($peserta)->getJson(route('peserta.tiket.status', $reg))
            ->assertOk()
            ->assertJsonPath('checkin_open', true)
            ->assertJsonPath('checked_in', false);
    }

    public function test_penyelenggara_lain_tidak_dapat_mengelola_checkin_dan_peserta(): void
    {
        $owner = $this->makeUser('penyelenggara');
        $other = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($owner, [
            'checkin_code' => 'CHK-ABCDEF',
            'checkin_opened_at' => now(),
            'checkin_closes_at' => now()->addMinutes(30),
            'status' => 'ongoing',
        ]);
        $reg = $this->makeRegistration($event, $this->makeUser('peserta'));

        $this->actingAs($other)->post(route('penyelenggara.checkin.extend', $event), ['minutes' => 15])->assertForbidden();
        $this->actingAs($other)->post(route('penyelenggara.checkin.close', $event))->assertForbidden();
        $this->actingAs($other)->getJson(route('penyelenggara.event.status', $event))->assertForbidden();
        $this->actingAs($other)->get(route('penyelenggara.monitoring.index', $event))->assertForbidden();
        $this->actingAs($other)->patch(route('penyelenggara.registration.attendance', $reg), ['attendance_status' => 'hadir'])->assertForbidden();
        $this->actingAs($other)->post(route('penyelenggara.registration.verify', $reg))->assertForbidden();
        $this->actingAs($other)->delete(route('penyelenggara.registration.remove', $reg))->assertForbidden();
        $this->assertSame(0, AuditLog::where('actor_id', $other->id)->count());
    }
}
