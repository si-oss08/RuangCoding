<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function view(User $user, Submission $submission): bool
    {
        if ($user->isDosen()) {
            return $submission->attempt?->session?->kelas?->dosen_id === $user->id;
        }
        return $user->isMahasiswa() && $submission->attempt?->user_id === $user->id;
    }

    public function downloadZip(User $user, Submission $submission): bool
    {
        if (! $submission->zip_path) {
            return false;
        }
        return $this->view($user, $submission);
    }

    public function updateOwn(User $user, Submission $submission): bool
    {
        return $user->isMahasiswa() && $submission->attempt?->user_id === $user->id
            && $submission->attempt?->session?->isOpen();
    }
}
