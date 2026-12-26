<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HasilController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Pilih kolom EKSPLISIT: private_note TIDAK pernah dikirim ke peserta.
        $registrations = $user->registrations()
            ->where('status', 'confirmed')
            ->whereHas('event', fn ($q) => $q->where('is_competition', true)->where('is_result_published', true))
            ->with([
                'event',
                'score' => fn ($q) => $q->select(
                    'id', 'event_registration_id', 'innovation', 'functionality',
                    'code_quality', 'presentation', 'total', 'participant_feedback'
                ),
            ])
            ->get();

        $leaderboards = [];
        foreach ($registrations as $registration) {
            $event = $registration->event;
            $leaderboards[$event->id] = $event->registrations()
                ->where('status', 'confirmed')
                ->whereHas('score')
                ->with(['user:id,name,npm,email', 'score:id,event_registration_id,total'])
                ->get()
                ->sortByDesc(fn ($row) => (float) $row->score->total)
                ->values();
        }

        return view('peserta.hasil.index', compact('registrations', 'leaderboards'));
    }
}
