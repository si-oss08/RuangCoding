<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StartExamRequest;
use App\Models\ExamSession;
use App\Services\ExamTimerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UjianController extends Controller
{
    public function __construct(private ExamTimerService $timer) {}

    public function show(ExamSession $session): View
    {
        Gate::authorize('view', $session);
        $attempt = $session->attempts()->where('user_id', auth()->id())->first();
        $session->load('kelas');
        return view('mahasiswa.ujian.show', compact('session', 'attempt'));
    }

    public function start(StartExamRequest $request, ExamSession $session): RedirectResponse
    {
        Gate::authorize('start', $session);
        $request->ensureNotTooManyAttempts();

        $this->timer->start($session, $request->user(), $request->exam_code);

        return redirect()->route('mahasiswa.ujian.show', $session)->with('status', 'Ujian dimulai. Selamat mengerjakan.');
    }

    /** Polling ringan: status sesi dan sisa waktu dihitung server. */
    public function status(ExamSession $session): JsonResponse
    {
        Gate::authorize('view', $session);
        $attempt = $session->attempts()->where('user_id', auth()->id())->first();
        return response()->json([
            'status' => $session->status,
            'remaining_seconds' => $session->remainingSecondsFor($attempt),
            'started' => (bool) $attempt?->started_at,
            'submitted' => (bool) $attempt?->submission,
            'attendance' => $attempt?->attendanceLabel(),
        ])->header('Cache-Control', 'no-store');
    }
}
