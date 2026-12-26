<?php

namespace App\Policies;

use App\Models\EventRegistration;
use App\Models\User;

class EventRegistrationPolicy
{
    public function view(User $user, EventRegistration $registration): bool
    {
        if ($user->isPenyelenggara()) {
            return $registration->event?->penyelenggara_id === $user->id;
        }

        return $user->isPeserta() && $registration->user_id === $user->id;
    }

    public function manage(User $user, EventRegistration $registration): bool
    {
        return $user->isPenyelenggara() && $registration->event?->penyelenggara_id === $user->id;
    }

    public function updateOwn(User $user, EventRegistration $registration): bool
    {
        return $user->isPeserta() && $registration->user_id === $user->id;
    }
}
