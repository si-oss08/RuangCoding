<?php

namespace App\Policies;

use App\Models\ExamAttempt;
use App\Models\Grade;
use App\Models\User;

class GradePolicy
{
    /** Catatan privat dosen: mahasiswa tidak boleh melihat model Grade utuh. */
    public function viewPrivate(User $user, Grade $grade): bool
    {
        return $user->isDosen() && $grade->attempt?->session?->kelas?->dosen_id === $user->id;
    }

    public function manage(User $user, Grade $grade): bool
    {
        return $user->isDosen() && $grade->attempt?->session?->kelas?->dosen_id === $user->id;
    }

    public function create(User $user, ExamAttempt $attempt): bool
    {
        return $user->isDosen() && $attempt->session?->kelas?->dosen_id === $user->id;
    }
}
