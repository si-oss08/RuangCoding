<?php

namespace App\Policies;

use App\Models\Kelas;
use App\Models\User;

class KelasPolicy
{
    public function viewAny(User $user): bool { return $user->isDosen(); }

    public function view(User $user, Kelas $kelas): bool
    {
        return $user->isDosen() ? $kelas->dosen_id === $user->id
            : ($user->isMahasiswa() && $kelas->id === $user->kelas_id);
    }

    public function create(User $user): bool { return $user->isDosen(); }

    public function update(User $user, Kelas $kelas): bool
    {
        return $user->isDosen() && $kelas->dosen_id === $user->id;
    }

    public function delete(User $user, Kelas $kelas): bool
    {
        return $user->isDosen() && $kelas->dosen_id === $user->id;
    }

    public function publish(User $user, Kelas $kelas): bool
    {
        return $user->isDosen() && $kelas->dosen_id === $user->id;
    }

    public function export(User $user, Kelas $kelas): bool
    {
        return $user->isDosen() && $kelas->dosen_id === $user->id;
    }
}
