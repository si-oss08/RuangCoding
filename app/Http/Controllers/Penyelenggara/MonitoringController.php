<?php

namespace App\Http\Controllers\Penyelenggara;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyelenggara\AttendanceRequest;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function index(Event $event): View
    {
        Gate::authorize('manage', $event);

        $registrations = $event->registrations()
            ->where('status', 'confirmed')
            ->with(['user', 'submission', 'score'])
            ->orderBy('registered_at')
            ->get();

        return view('penyelenggara.monitoring.index', compact('event', 'registrations'));
    }

    public function status(Event $event): JsonResponse
    {
        Gate::authorize('manage', $event);

        return response()->json([
            'status' => $event->status,
            'checkin_open' => $event->isCheckinOpen(),
            'closed' => ! $event->isCheckinOpen(),
            'remaining_seconds' => $event->remainingCheckinSeconds(),
            'counts' => [
                'registered' => $event->activeRegistrations()->count(),
                'checked_in' => $event->registrations()->whereNotNull('checked_in_at')->count(),
                'submitted' => $event->registrations()->whereHas('submission')->count(),
                'scored' => $event->registrations()->whereHas('score')->count(),
            ],
        ])->header('Cache-Control', 'no-store');
    }

    public function setAttendance(AttendanceRequest $request, EventRegistration $registration): RedirectResponse
    {
        Gate::authorize('manage', $registration);

        // Penyelenggara boleh mengubah status kehadiran secara eksplisit.
        // Verifikasi sengaja tidak disentuh di sini (lihat endpoint verify).
        $status = $request->attendance_status;
        $checkedIn = in_array($status, ['hadir', 'terlambat'], true);

        $registration->update([
            'attendance_status' => $status,
            'checked_in_at' => $checkedIn ? ($registration->checked_in_at ?? now()) : null,
        ]);

        return back()->with('status', 'Kehadiran peserta diperbarui.');
    }

    /** VERIFIKASI SAJA: tidak mengubah status (tidak menciptakan "Hadir" palsu). */
    public function verify(EventRegistration $registration): RedirectResponse
    {
        Gate::authorize('manage', $registration);
        $registration->update([
            'attendance_verified_at' => $registration->attendance_verified_at ? null : now(),
        ]);

        return back()->with('status', 'Status verifikasi diperbarui.');
    }

    public function removeRegistration(EventRegistration $registration): RedirectResponse
    {
        Gate::authorize('manage', $registration);
        $registration->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return back()->with('status', 'Pendaftaran peserta dibatalkan.');
    }
}
