<?php

namespace App\Policies;

use App\Models\ExamAttempt;
use App\Models\User;

class ExamAttemptPolicy
{
    /** Dosen hanya attempt di kelasnya; mahasiswa hanya attempt miliknya. */
    public function view(User $user, ExamAttempt $attempt): bool
    {
        if ($user->isDosen()) {
            return $attempt->session?->kelas?->dosen_id === $user->id;
        }
        return $user->isMahasiswa() && $attempt->user_id === $user->id;
    }

    public function manage(User $user, ExamAttempt $attempt): bool
    {
        return $user->isDosen() && $attempt->session?->kelas?->dosen_id === $user->id;
    }

    public function updateOwn(User $user, ExamAttempt $attempt): bool
    {
        return $user->isMahasiswa() && $attempt->user_id === $user->id
            && $attempt->session?->isOpen();
    }
}
