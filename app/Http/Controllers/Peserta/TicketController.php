<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\CheckinRequest;
use App\Models\EventRegistration;
use App\Services\CheckinService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class TicketController extends Controller
{
    public function __construct(private CheckinService $checkin) {}

    public function show(EventRegistration $registration): View
    {
        Gate::authorize('view', $registration);
        $registration->load(['event.penyelenggara', 'submission']);

        // Skor hanya dimuat bila hasil sudah dipublikasikan; private_note tidak pernah diambil.
        if ($registration->event->is_competition && $registration->event->is_result_published) {
            $registration->load([
                'score' => fn ($query) => $query->select(
                    'id', 'event_registration_id', 'innovation', 'functionality',
                    'code_quality', 'presentation', 'total', 'participant_feedback'
                ),
            ]);
        }

        return view('peserta.tiket.show', compact('registration'));
    }

    public function status(EventRegistration $registration): JsonResponse
    {
        Gate::authorize('view', $registration);
        $event = $registration->event;

        return response()->json([
            'status' => $event->status,
            'checkin_open' => $event->isCheckinOpen(),
            'remaining_seconds' => $event->remainingCheckinSeconds(),
            'checked_in' => $registration->isCheckedIn(),
            'attendance' => $registration->attendanceLabel(),
            'can_submit' => $registration->isActive() && $event->canAcceptSubmission(),
        ])->header('Cache-Control', 'no-store');
    }

    public function checkIn(CheckinRequest $request, EventRegistration $registration): RedirectResponse
    {
        Gate::authorize('updateOwn', $registration);
        $request->ensureNotTooManyAttempts();

        try {
            $this->checkin->checkIn($registration, $request->checkin_code);
        } catch (HttpExceptionInterface $e) {
            return back()->withErrors(['checkin_code' => $e->getMessage()]);
        }

        return back()->with('status', 'Check-in berhasil. Selamat menikmati event!');
    }
}
