<?php

namespace App\Policies;

use App\Models\EventRegistration;
use App\Models\Score;
use App\Models\User;

class ScorePolicy
{
    /** Catatan privat juri: peserta tidak boleh melihat model Score utuh. */
    public function viewPrivate(User $user, Score $score): bool
    {
        return $user->isPenyelenggara() && $score->registration?->event?->penyelenggara_id === $user->id;
    }

    public function manage(User $user, Score $score): bool
    {
        return $user->isPenyelenggara() && $score->registration?->event?->penyelenggara_id === $user->id;
    }

    public function create(User $user, EventRegistration $registration): bool
    {
        return $user->isPenyelenggara() && $registration->event?->penyelenggara_id === $user->id;
    }
}
