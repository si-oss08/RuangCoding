<?php

namespace App\Http\Controllers\Penyelenggara;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyelenggara\ScoreRequest;
use App\Models\EventRegistration;
use App\Models\Score;
use App\Services\ScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ScoreController extends Controller
{
    public function __construct(private ScoringService $scoring) {}

    public function create(EventRegistration $registration): View
    {
        Gate::authorize('manage', $registration);
        abort_unless($registration->event->is_competition, 404);
        $registration->load(['event', 'user', 'submission', 'score']);

        return view('penyelenggara.skor.form', compact('registration'));
    }

    public function store(ScoreRequest $request, EventRegistration $registration): RedirectResponse
    {
        Gate::authorize('manage', $registration);
        abort_unless($registration->event->is_competition, 404);

        $total = $this->scoring->calculate(
            (int) $request->innovation,
            (int) $request->functionality,
            (int) $request->code_quality,
            (int) $request->presentation
        );

        Score::updateOrCreate(
            ['event_registration_id' => $registration->id],
            [
                'innovation' => (int) $request->innovation,
                'functionality' => (int) $request->functionality,
                'code_quality' => (int) $request->code_quality,
                'presentation' => (int) $request->presentation,
                'total' => $total, // dihitung server, bukan dari input
                'private_note' => $request->private_note,
                'participant_feedback' => $request->participant_feedback,
                'scored_by' => $request->user()->id,
            ]
        );

        return back()->with('status', "Skor karya tersimpan: {$total}");
    }
}
