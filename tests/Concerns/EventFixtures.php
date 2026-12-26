<?php

namespace Tests\Concerns;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use App\Services\CodeService;
use Illuminate\Support\Facades\Hash;

trait EventFixtures
{
    private static int $fixtureCounter = 0;

    protected function makeUser(string $role = 'peserta', array $attrs = []): User
    {
        $n = ++self::$fixtureCounter;
        $defaults = [
            'name' => ucfirst($role).' '.$n,
            'email' => $role.$n.'@test.id',
            'password' => Hash::make('password123'),
        ];

        if ($role === 'peserta') {
            $defaults['npm'] = '2410511'.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
        }

        $user = User::create(array_merge($defaults, $attrs));
        $user->forceFill(['role' => $role, 'must_change_password' => false])->save();

        return $user->fresh();
    }

    protected function makeEvent(User $penyelenggara, array $attrs = []): Event
    {
        $n = ++self::$fixtureCounter;

        return Event::create(array_merge([
            'penyelenggara_id' => $penyelenggara->id,
            'title' => 'Hackathon Test '.$n,
            'slug' => 'hackathon-test-'.$n,
            'category' => 'Hackathon',
            'description' => 'Event kompetisi untuk pengujian aplikasi.',
            'venue' => 'Lab Komputer',
            'mode' => 'offline',
            'starts_at' => now()->addDays(7),
            'ends_at' => now()->addDays(8),
            'registration_deadline' => now()->addDays(5),
            'quota' => 10,
            'status' => 'published',
            'event_code' => 'EVT-TEST'.str_pad((string) $n, 2, '0', STR_PAD_LEFT),
            'is_competition' => true,
            'submission_deadline' => now()->addDays(8)->subHour(),
            'is_result_published' => false,
            'late_threshold_minutes' => 15,
        ], $attrs));
    }

    protected function makeRegistration(Event $event, User $user, array $attrs = []): EventRegistration
    {
        $codes = app(CodeService::class);

        do {
            $ticket = $codes->ticketCode();
        } while (EventRegistration::where('ticket_code', $ticket)->exists());

        return EventRegistration::create(array_merge([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'ticket_code' => $ticket,
            'status' => 'confirmed',
            'registered_at' => now(),
            'attendance_status' => 'belum_hadir',
        ], $attrs));
    }
}
