<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\EventFixtures;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use EventFixtures, RefreshDatabase;

    public function test_peserta_tidak_bisa_masuk_area_penyelenggara_dan_sebaliknya(): void
    {
        $peserta = $this->makeUser('peserta');
        $org = $this->makeUser('penyelenggara');

        $this->actingAs($peserta)->get('/penyelenggara')->assertForbidden();
        $this->actingAs($peserta)->get(route('penyelenggara.event.create'))->assertForbidden();
        $this->actingAs($org)->get('/peserta')->assertForbidden();
        $this->actingAs($org)->get(route('peserta.hasil.index'))->assertForbidden();
    }

    public function test_peserta_tidak_dapat_mengakses_tiket_checkin_atau_pembatalan_milik_peserta_lain(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, [
            'checkin_code' => 'CHK-ABCDEF',
            'checkin_opened_at' => now(),
            'checkin_closes_at' => now()->addMinutes(30),
            'status' => 'ongoing',
        ]);
        $owner = $this->makeUser('peserta');
        $other = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $owner);

        $this->actingAs($other)->get(route('peserta.tiket.show', $reg))->assertForbidden();
        $this->actingAs($other)->getJson(route('peserta.tiket.status', $reg))->assertForbidden();
        $this->actingAs($other)->post(route('peserta.tiket.checkin', $reg), ['checkin_code' => 'CHK-ABCDEF'])->assertForbidden();
        $this->actingAs($other)->delete(route('peserta.registration.cancel', $reg))->assertForbidden();
        $this->assertSame('confirmed', $reg->fresh()->status);
        $this->assertNull($reg->fresh()->checked_in_at);
    }

    public function test_peserta_tidak_dapat_memberi_skor_atau_mengakses_route_penyelenggara(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);

        $this->actingAs($peserta)->post(route('penyelenggara.skor.store', $reg), [
            'innovation' => 100, 'functionality' => 100, 'code_quality' => 100, 'presentation' => 100,
        ])->assertForbidden();
        $this->actingAs($peserta)->get(route('penyelenggara.skor.create', $reg))->assertForbidden();
        $this->assertSame(0, $reg->score()->count());
    }

    public function test_kolom_role_tidak_mass_assignable(): void
    {
        $user = User::create([
            'name' => 'Coba',
            'email' => 'coba@test.id',
            'password' => Hash::make('password123'),
            'role' => 'penyelenggara',
        ]);

        $this->assertSame('peserta', $user->fresh()->role);
    }

    public function test_password_sementara_memaksa_ganti_password(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org);
        $peserta = $this->makeUser('peserta');
        $this->makeRegistration($event, $peserta);

        $this->actingAs($org)->post(route('penyelenggara.akun.reset', $peserta), ['npm' => $peserta->npm])
            ->assertRedirect();

        $fresh = $peserta->fresh();
        $this->assertTrue($fresh->must_change_password);
        $this->assertNotSame('123456', $fresh->password);

        $this->actingAs($fresh)->get(route('peserta.dashboard'))->assertRedirect(route('password.change'));
    }

    public function test_password_sementara_dapat_diganti_dengan_password_saat_ini_yang_benar(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org);
        $peserta = $this->makeUser('peserta');
        $this->makeRegistration($event, $peserta);
        $this->actingAs($org)->post(route('penyelenggara.akun.reset', $peserta), ['npm' => $peserta->npm]);

        $fresh = $peserta->fresh();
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

    public function test_header_keamanan_terpasang(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_penyelenggara_tidak_dapat_mengatur_checkin_event_lain(): void
    {
        $owner = $this->makeUser('penyelenggara');
        $other = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($owner, ['status' => 'draft', 'slug' => 'event-lain']);

        $this->actingAs($other)->post(route('penyelenggara.checkin.open', $event), ['duration_minutes' => 30])
            ->assertForbidden();
        $this->assertNull($event->fresh()->checkin_code);
    }
}
