<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function view(User $user, Submission $submission): bool
    {
        if ($user->isPenyelenggara()) {
            return $submission->registration?->event?->penyelenggara_id === $user->id;
        }

        return $user->isPeserta() && $submission->registration?->user_id === $user->id;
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
        return $user->isPeserta()
            && $submission->registration?->user_id === $user->id
            && $submission->registration?->event?->canAcceptSubmission();
    }
}
