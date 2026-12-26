<?php

namespace Tests\Feature;

use App\Models\Score;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\EventFixtures;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use EventFixtures, RefreshDatabase;

    public function test_beranda_publik_tampil_dengan_branding_event(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('EVENT RUANGCODING')
            ->assertSee('TEMUKAN')
            ->assertSee('Jelajahi Katalog Event')
            ->assertDontSee('RUANG NGODING')
            ->assertDontSee('EMPAT ASPEK');
    }

    public function test_halaman_login_dan_register_dapat_diakses_guest(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke EventRuangCoding');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('DAFTAR PESERTA');
    }

    public function test_katalog_hanya_menampilkan_event_publik_dan_bisa_difilter(): void
    {
        $org = $this->makeUser('penyelenggara');
        $seminar = $this->makeEvent($org, ['title' => 'Seminar Publik', 'slug' => 'seminar-publik', 'category' => 'Seminar', 'is_competition' => false]);
        $draft = $this->makeEvent($org, ['title' => 'Event Draft', 'slug' => 'event-draft', 'status' => 'draft']);
        $this->makeEvent($org, ['title' => 'Event Dibatalkan', 'slug' => 'event-batal', 'status' => 'cancelled']);

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee($seminar->title)
            ->assertDontSee($draft->title)
            ->assertDontSee('Event Dibatalkan');

        $this->get(route('events.index', ['q' => 'Seminar', 'category' => 'Seminar']))
            ->assertOk()
            ->assertSee('Seminar Publik')
            ->assertDontSee('Event Dibatalkan');

        $this->get(route('events.index', ['category' => 'Workshop']))
            ->assertOk()
            ->assertSee('Event tidak ditemukan');
    }

    public function test_detail_event_publik_dan_leaderboard_hanya_setelah_hasil_dipublikasikan(): void
    {
        $org = $this->makeUser('penyelenggara');
        $event = $this->makeEvent($org, ['title' => 'Kompetisi Publik', 'slug' => 'kompetisi-publik']);
        $peserta = $this->makeUser('peserta');
        $reg = $this->makeRegistration($event, $peserta);
        Score::create([
            'event_registration_id' => $reg->id,
            'innovation' => 80, 'functionality' => 80, 'code_quality' => 80, 'presentation' => 80,
            'total' => 80, 'private_note' => 'RAHASIA_JURI', 'participant_feedback' => 'Bagus',
            'scored_by' => $org->id,
        ]);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Kompetisi Publik')
            ->assertDontSee('Papan Peringkat')
            ->assertDontSee('80.00');

        $event->update(['is_result_published' => true]);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Papan Peringkat')
            ->assertSee($peserta->name)
            ->assertSee('80.00')
            ->assertDontSee('RAHASIA_JURI');
    }

    public function test_event_draft_tidak_bisa_diakses_publik(): void
    {
        $event = $this->makeEvent($this->makeUser('penyelenggara'), ['status' => 'draft', 'slug' => 'rahasia-draft']);

        $this->get(route('events.show', $event))->assertNotFound();
    }

    public function test_guest_diarahkan_ke_login_dari_area_terproteksi(): void
    {
        $this->get('/penyelenggara')->assertRedirect(route('login'));
        $this->get('/peserta')->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_pengguna_terautentikasi_dialihkan_dari_halaman_guest(): void
    {
        $peserta = $this->makeUser('peserta');

        $this->actingAs($peserta)->get(route('login'))->assertRedirect(route('dashboard'));
        $this->actingAs($peserta)->get(route('register'))->assertRedirect(route('dashboard'));
    }

    public function test_halaman_tidak_dikenal_menampilkan_404(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('TIDAK DITEMUKAN');
    }

    public function test_halaman_403_memiliki_tampilan_konsisten(): void
    {
        $peserta = $this->makeUser('peserta');

        $this->actingAs($peserta)->get('/penyelenggara')
            ->assertForbidden()
            ->assertSee('AKSES DITOLAK');
    }

    public function test_halaman_error_500_memiliki_tampilan_konsisten(): void
    {
        $this->view('errors.500')
            ->assertSee('GANGGUAN SERVER')
            ->assertSee('Kembali ke Beranda')
            ->assertDontSee('dosen');
    }
}
