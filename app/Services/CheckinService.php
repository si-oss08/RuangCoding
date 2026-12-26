<?php

namespace App\Services;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\DB;

class CheckinService
{
    public function __construct(private CodeService $codes) {}

    public function open(Event $event, int $durationMinutes, int $lateThresholdMinutes): Event
    {
        if (! in_array($event->status, ['published', 'ongoing'], true)) {
            abort(422, 'Check-in hanya dapat dibuka untuk event yang sudah diterbitkan.');
        }

        if ($event->isCheckinOpen()) {
            abort(422, 'Check-in event ini masih terbuka. Tutup terlebih dahulu sebelum membuka ulang.');
        }

        $event->update([
            'checkin_code' => $this->uniqueCheckinCode(),
            'checkin_opened_at' => now(),
            'checkin_closes_at' => now()->addMinutes($durationMinutes),
            'late_threshold_minutes' => $lateThresholdMinutes,
            'status' => 'ongoing',
        ]);

        return $event->fresh();
    }

    public function checkIn(EventRegistration $registration, string $enteredCode): EventRegistration
    {
        $event = $registration->event;

        if (! $registration->isActive()) {
            abort(422, 'Pendaftaran tidak aktif. Daftar ulang terlebih dahulu.');
        }

        if (! $event->isCheckinOpen()) {
            abort(422, 'Check-in belum dibuka atau sudah ditutup.');
        }

        if (! hash_equals(strtoupper((string) $event->checkin_code), strtoupper(trim($enteredCode)))) {
            abort(422, 'Kode check-in salah.');
        }

        if ($registration->isCheckedIn()) {
            return $registration;
        }

        return DB::transaction(function () use ($registration, $event) {
            $registration->update([
                'checked_in_at' => now(),
                'attendance_status' => $event->isLateNow() ? 'terlambat' : 'hadir',
            ]);

            return $registration->fresh();
        });
    }

    public function extend(Event $event, int $minutes): Event
    {
        if (! $event->isCheckinOpen()) {
            abort(422, 'Check-in tidak sedang dibuka.');
        }

        $event->update([
            'checkin_closes_at' => $event->checkin_closes_at->copy()->addMinutes($minutes),
        ]);

        return $event->fresh();
    }

    public function rotate(Event $event): Event
    {
        if (! $event->isCheckinOpen()) {
            abort(422, 'Check-in tidak sedang dibuka.');
        }

        $event->update(['checkin_code' => $this->uniqueCheckinCode()]);

        return $event->fresh();
    }

    public function close(Event $event): Event
    {
        $event->update([
            'checkin_code' => null,
            'checkin_closes_at' => now(),
        ]);

        return $event->fresh();
    }

    private function uniqueCheckinCode(): string
    {
        do {
            $code = $this->codes->checkinCode();
        } while (Event::where('checkin_code', $code)->exists());

        return $code;
    }
}
