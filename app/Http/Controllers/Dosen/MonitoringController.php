<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dosen\AttendanceRequest;
use App\Http\Requests\Dosen\ExtraTimeRequest;
use App\Models\ExamAttempt;
use App\Models\ExamSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function index(ExamSession $session): View
    {
        Gate::authorize('manage', $session);
        $session->load(['kelas', 'attempts.user', 'attempts.submission', 'attempts.grade']);
        return view('dosen.monitoring.index', compact('session'));
    }

    public function status(ExamSession $session): JsonResponse
    {
        Gate::authorize('manage', $session);
        return response()->json([
            'status' => $session->status,
            'remaining_seconds' => $session->remainingSecondsFor(null),
            'counts' => [
                'started' => $session->attempts()->whereNotNull('started_at')->count(),
                'submitted' => $session->attempts()->whereHas('submission')->count(),
                'graded' => $session->attempts()->whereHas('grade')->count(),
            ],
        ])->header('Cache-Control', 'no-store');
    }

    public function setAttendance(AttendanceRequest $request, ExamAttempt $attempt): RedirectResponse
    {
        Gate::authorize('manage', $attempt);
        // Dosen boleh mengubah status kehadiran secara eksplisit.
        $attempt->update([
            'attendance_status' => $request->attendance_status,
            'attendance_verified_at' => $request->boolean('verified') ? now() : null,
        ]);
        return back()->with('status', 'Kehadiran diperbarui.');
    }

    /** VERIFIKASI SAJA: tidak mengubah status (tidak menciptakan "Hadir" palsu). */
    public function verify(Request $request, ExamAttempt $attempt): RedirectResponse
    {
        Gate::authorize('manage', $attempt);
        $attempt->update([
            'attendance_verified_at' => $attempt->attendance_verified_at ? null : now(),
        ]);
        return back()->with('status', 'Status verifikasi diperbarui.');
    }

    public function extraTime(ExtraTimeRequest $request, ExamAttempt $attempt): RedirectResponse
    {
        Gate::authorize('manage', $attempt);
        $attempt->increment('extra_minutes', (int) $request->minutes); // aman juga sebelum mulai
        return back()->with('status', "Tambah {$request->minutes} menit diberikan.");
    }

    /** Tambah waktu untuk seluruh kelas pada sesi ini (termasuk yang belum mulai). */
    public function extraTimeClass(ExtraTimeRequest $request, ExamSession $session): RedirectResponse
    {
        Gate::authorize('manage', $session);
        foreach ($session->attempts as $attempt) {
            $attempt->increment('extra_minutes', (int) $request->minutes);
        }
        return back()->with('status', "Tambah {$request->minutes} menit untuk seluruh kelas.");
    }
}
