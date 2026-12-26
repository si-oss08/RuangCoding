<?php

namespace App\Services;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EventRegistrationService
{
    public function __construct(private CodeService $codes) {}

    public function register(Event $event, User $user): EventRegistration
    {
        if (! $event->registrationOpen()) {
            abort(422, 'Pendaftaran event sudah ditutup.');
        }

        if ($event->quota !== null && $event->activeRegistrations()->count() >= $event->quota) {
            abort(422, 'Kuota peserta event sudah penuh.');
        }

        $existing = $event->registrations()->where('user_id', $user->id)->first();
        if ($existing?->isActive()) {
            abort(422, 'Kamu sudah terdaftar di event ini.');
        }

        return DB::transaction(function () use ($event, $user, $existing) {
            $attrs = [
                'status' => 'confirmed',
                'ticket_code' => $this->uniqueTicketCode(),
                'registered_at' => now(),
                'cancelled_at' => null,
                'checked_in_at' => null,
                'attendance_status' => 'belum_hadir',
                'attendance_verified_at' => null,
            ];

            if ($existing) {
                $existing->update($attrs);

                return $existing->fresh();
            }

            return EventRegistration::create($attrs + [
                'event_id' => $event->id,
                'user_id' => $user->id,
            ]);
        });
    }

    public function cancel(EventRegistration $registration): void
    {
        if (! $registration->isActive()) {
            abort(422, 'Pendaftaran ini sudah dibatalkan.');
        }

        if ($registration->isCheckedIn()) {
            abort(422, 'Pendaftaran tidak dapat dibatalkan setelah check-in.');
        }

        if (now()->greaterThanOrEqualTo($registration->event->starts_at)
            || in_array($registration->event->status, ['ongoing', 'completed', 'cancelled'], true)) {
            abort(422, 'Pembatalan hanya dapat dilakukan sebelum event dimulai.');
        }

        $registration->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);
    }

    private function uniqueTicketCode(): string
    {
        do {
            $code = $this->codes->ticketCode();
        } while (EventRegistration::where('ticket_code', $code)->exists());

        return $code;
    }
}
