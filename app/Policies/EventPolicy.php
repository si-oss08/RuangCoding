<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isPenyelenggara();
    }

    public function view(User $user, Event $event): bool
    {
        return $user->isPenyelenggara() && $event->penyelenggara_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isPenyelenggara();
    }

    public function update(User $user, Event $event): bool
    {
        return $user->isPenyelenggara() && $event->penyelenggara_id === $user->id;
    }

    public function delete(User $user, Event $event): bool
    {
        return $user->isPenyelenggara() && $event->penyelenggara_id === $user->id;
    }

    public function manage(User $user, Event $event): bool
    {
        return $user->isPenyelenggara() && $event->penyelenggara_id === $user->id;
    }

    public function publishResult(User $user, Event $event): bool
    {
        return $user->isPenyelenggara() && $event->penyelenggara_id === $user->id;
    }

    public function export(User $user, Event $event): bool
    {
        return $user->isPenyelenggara() && $event->penyelenggara_id === $user->id;
    }
}
