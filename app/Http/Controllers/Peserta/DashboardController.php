<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Skor tidak dimuat di dashboard agar catatan privat juri tidak pernah ikut ke halaman peserta.
        $registrations = $user->registrations()
            ->with(['event', 'submission'])
            ->whereHas('event')
            ->orderByDesc('registered_at')
            ->get();

        $active = $registrations->where('status', 'confirmed')->sortBy(fn ($r) => $r->event->starts_at)->values();
        $registeredEventIds = $registrations->pluck('event_id');

        $recommended = Event::publiclyVisible()
            ->where('status', 'published')
            ->where('registration_deadline', '>=', now())
            ->whereNotIn('id', $registeredEventIds)
            ->withCount(['activeRegistrations as participants_count'])
            ->orderBy('starts_at')
            ->limit(3)
            ->get();

        return view('peserta.dashboard', compact('registrations', 'active', 'recommended'));
    }
}
