<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicEventController extends Controller
{
    public function home(): View
    {
        $featured = Event::publiclyVisible()
            ->with('penyelenggara')
            ->withCount(['activeRegistrations as participants_count'])
            ->orderByRaw("CASE WHEN status = 'ongoing' THEN 0 WHEN status = 'published' THEN 1 ELSE 2 END")
            ->orderBy('starts_at')
            ->limit(3)
            ->get();

        $stats = [
            'events' => Event::publiclyVisible()->count(),
            'participants' => EventRegistration::where('status', 'confirmed')->count(),
            'competitions' => Event::publiclyVisible()->where('is_competition', true)->count(),
        ];

        return view('landing', compact('featured', 'stats'));
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');

        $events = Event::publiclyVisible()
            ->with('penyelenggara')
            ->withCount(['activeRegistrations as participants_count'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('venue', 'like', "%{$q}%")
                        ->orWhere('category', 'like', "%{$q}%");
                });
            })
            ->when(in_array($category, Event::CATEGORIES, true), fn ($query) => $query->where('category', $category))
            ->orderByRaw("CASE WHEN status = 'ongoing' THEN 0 WHEN status = 'published' THEN 1 ELSE 2 END")
            ->orderBy('starts_at')
            ->get();

        return view('events.index', compact('events', 'q', 'category'));
    }

    public function show(Event $event): View
    {
        abort_unless($event->isPubliclyVisible(), 404);

        $event->load('penyelenggara')->loadCount(['activeRegistrations as participants_count']);

        $registration = auth()->check() && auth()->user()->isPeserta()
            ? $event->registrations()->where('user_id', auth()->id())->first()
            : null;

        $leaderboard = collect();
        if ($event->is_competition && $event->is_result_published) {
            $leaderboard = $event->registrations()
                ->where('status', 'confirmed')
                ->whereHas('score')
                ->with(['user:id,name,npm', 'score:id,event_registration_id,total'])
                ->get()
                ->sortByDesc(fn ($row) => (float) $row->score->total)
                ->values();
        }

        return view('events.show', compact('event', 'registration', 'leaderboard'));
    }
}
