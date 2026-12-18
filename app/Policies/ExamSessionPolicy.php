<?php

namespace App\Policies;

use App\Models\ExamSession;
use App\Models\User;

class ExamSessionPolicy
{
    public function view(User $user, ExamSession $session): bool
    {
        if ($user->isDosen()) {
            return $session->kelas?->dosen_id === $user->id;
        }
        return $user->isMahasiswa() && $session->kelas_id === $user->kelas_id;
    }

    public function manage(User $user, ExamSession $session): bool
    {
        return $user->isDosen() && $session->kelas?->dosen_id === $user->id;
    }

    public function start(User $user, ExamSession $session): bool
    {
        return $user->isMahasiswa() && $session->kelas_id === $user->kelas_id;
    }
}
