<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Score;
use App\Models\Submission;
use App\Models\User;
use App\Services\CodeService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Data demo HANYA untuk lingkungan lokal/pengujian.
 * Ditolak jika dijalankan di production.
 */
class DemoLocalSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('DemoLocalSeeder tidak boleh dijalankan di production.');
        }

        $codes = app(CodeService::class);

        $penyelenggara = User::firstOrNew(['email' => 'penyelenggara@eventruangcoding.test']);
        $penyelenggara->forceFill([
            'name' => 'Hendra Wijaya',
            'email' => 'penyelenggara@eventruangcoding.test',
            'npm' => null,
            'password' => Hash::make('penyelenggara123'),
            'role' => 'penyelenggara',
            'must_change_password' => false,
        ])->save();

        $peserta = User::firstOrNew(['npm' => '24105111001']);
        $peserta->forceFill([
            'name' => 'Peserta Demo',
            'email' => 'peserta@eventruangcoding.test',
            'npm' => '24105111001',
            'password' => Hash::make('peserta123'),
            'role' => 'peserta',
            'must_change_password' => false,
        ])->save();

        $pesertaDua = User::firstOrNew(['npm' => '24105111002']);
        $pesertaDua->forceFill([
            'name' => 'Rani Pratama',
            'email' => 'rani@eventruangcoding.test',
            'npm' => '24105111002',
            'password' => Hash::make('peserta123'),
            'role' => 'peserta',
            'must_change_password' => false,
        ])->save();

        $hackathon = $this->seedEvent($penyelenggara, $codes, [
            'title' => 'Hackathon RuangCoding 2026',
            'category' => 'Hackathon',
            'mode' => 'hybrid',
            'venue' => 'Innovation Lab Kampus + Zoom',
            'description' => 'Hackathon 48 jam untuk membangun solusi digital bertema edukasi dan produktivitas. Peserta bekerja dalam tim maupun individu, lalu mempresentasikan karya di hadapan juri.',
            'starts_at' => now()->addDays(14)->setTime(9, 0),
            'ends_at' => now()->addDays(16)->setTime(17, 0),
            'registration_deadline' => now()->addDays(10)->setTime(23, 59),
            'quota' => 100,
            'status' => 'published',
            'is_competition' => true,
            'submission_deadline' => now()->addDays(16)->setTime(15, 0),
            'is_result_published' => false,
        ]);

        $workshop = $this->seedEvent($penyelenggara, $codes, [
            'title' => 'Workshop Laravel 13 & Alpine.js',
            'category' => 'Workshop',
            'mode' => 'offline',
            'venue' => 'Lab Komputer 3',
            'description' => 'Belajar membangun aplikasi web modern dengan Laravel 13, Blade, Tailwind CSS 4, dan Alpine.js langsung bersama mentor praktisi.',
            'starts_at' => now()->addDays(7)->setTime(9, 0),
            'ends_at' => now()->addDays(7)->setTime(15, 0),
            'registration_deadline' => now()->addDays(5)->setTime(23, 59),
            'quota' => 40,
            'status' => 'published',
            'is_competition' => false,
            'submission_deadline' => null,
            'is_result_published' => false,
        ]);

        $this->seedEvent($penyelenggara, $codes, [
            'title' => 'Tech Talk: Karier Developer 2026',
            'category' => 'Seminar',
            'mode' => 'online',
            'venue' => 'Zoom Meeting',
            'description' => 'Diskusi santai bersama engineer tentang peta karier developer, portofolio, dan peluang kerja di industri teknologi.',
            'starts_at' => now()->subDays(5)->setTime(19, 0),
            'ends_at' => now()->subDays(5)->setTime(21, 0),
            'registration_deadline' => now()->subDays(6)->setTime(23, 59),
            'quota' => 200,
            'status' => 'completed',
            'is_competition' => false,
            'submission_deadline' => null,
            'is_result_published' => false,
        ]);

        $battle = $this->seedEvent($penyelenggara, $codes, [
            'title' => 'UI/UX Battle 2026',
            'category' => 'Kompetisi',
            'mode' => 'online',
            'venue' => 'Online Submission',
            'description' => 'Kompetisi desain antarmuka untuk menjawab tantangan nyata pengguna. Karya dinilai oleh juri dari sisi inovasi, fungsionalitas, kualitas, dan presentasi.',
            'starts_at' => now()->subDays(12)->setTime(9, 0),
            'ends_at' => now()->subDays(8)->setTime(23, 59),
            'registration_deadline' => now()->subDays(14)->setTime(23, 59),
            'quota' => 50,
            'status' => 'completed',
            'is_competition' => true,
            'submission_deadline' => now()->subDays(8)->setTime(20, 0),
            'is_result_published' => true,
        ]);

        $this->seedRegistration($hackathon, $peserta, $codes);
        $regWorkshop = $this->seedRegistration($workshop, $peserta, $codes, 'hadir');
        $regBattle = $this->seedRegistration($battle, $peserta, $codes, 'hadir');
        $regBattleDua = $this->seedRegistration($battle, $pesertaDua, $codes, 'hadir');

        Submission::updateOrCreate(
            ['event_registration_id' => $regBattle->id],
            [
                'title' => 'EduTask — Papan Tugas Kolaboratif',
                'description' => 'Aplikasi manajemen tugas tim dengan tampilan papan kanban yang sederhana.',
                'live_url' => 'https://edutask.example.com',
                'repo_url' => 'https://github.com/example/edutask',
                'submitted_at' => now()->subDays(9),
            ]
        );
        Submission::updateOrCreate(
            ['event_registration_id' => $regBattleDua->id],
            [
                'title' => 'KantinKu — Pesan Makanan Kampus',
                'description' => 'Prototype pemesanan makanan kantin dengan estimasi waktu tunggu.',
                'live_url' => 'https://kantinku.example.com',
                'repo_url' => 'https://github.com/example/kantinku',
                'submitted_at' => now()->subDays(9),
            ]
        );

        Score::updateOrCreate(
            ['event_registration_id' => $regBattle->id],
            [
                'innovation' => 90, 'functionality' => 88, 'code_quality' => 86, 'presentation' => 92,
                'total' => 88.90, 'private_note' => 'Alur pengguna rapi, perlu sedikit penyempurnaan aksesibilitas.',
                'participant_feedback' => 'Karya yang sangat rapi dan mudah dipahami. Pertahankan kualitas presentasi!',
                'scored_by' => $penyelenggara->id,
            ]
        );
        Score::updateOrCreate(
            ['event_registration_id' => $regBattleDua->id],
            [
                'innovation' => 84, 'functionality' => 90, 'code_quality' => 85, 'presentation' => 80,
                'total' => 85.50, 'private_note' => 'Fitur estimasi waktu sangat berguna.',
                'participant_feedback' => 'Solusi praktis dengan eksekusi yang baik.',
                'scored_by' => $penyelenggara->id,
            ]
        );

        $this->command?->info('=== AKUN DEMO LOKAL ===');
        $this->command?->info('Penyelenggara : penyelenggara@eventruangcoding.test / penyelenggara123');
        $this->command?->info('Peserta       : NPM 24105111001 / peserta123 (atau peserta@eventruangcoding.test)');
        $this->command?->info('Event         : '.$hackathon->title.' — Kode Event: '.$hackathon->event_code);
        $this->command?->info('Tiket Demo    : '.$regWorkshop->ticket_code.' (Workshop)');
    }

    private function seedEvent(User $penyelenggara, CodeService $codes, array $attrs): Event
    {
        $event = Event::firstOrNew(['slug' => Str::slug($attrs['title'])]);

        if (! $event->exists) {
            $event->event_code = $codes->eventCode();
        }

        $event->fill($attrs + [
            'penyelenggara_id' => $penyelenggara->id,
            'slug' => Str::slug($attrs['title']),
        ])->save();

        return $event->fresh();
    }

    private function seedRegistration(Event $event, User $user, CodeService $codes, ?string $attendance = null): EventRegistration
    {
        $registration = EventRegistration::firstOrNew([
            'event_id' => $event->id,
            'user_id' => $user->id,
        ]);

        if (! $registration->exists) {
            $registration->ticket_code = $codes->ticketCode();
        }

        $registration->fill([
            'status' => 'confirmed',
            'registered_at' => $registration->registered_at ?? now()->subDays(3),
            'cancelled_at' => null,
            'attendance_status' => $attendance ?? 'belum_hadir',
            'checked_in_at' => $attendance === 'hadir' ? now()->subDays(8) : null,
            'attendance_verified_at' => $attendance === 'hadir' ? now()->subDays(8) : null,
        ])->save();

        return $registration->fresh();
    }
}
