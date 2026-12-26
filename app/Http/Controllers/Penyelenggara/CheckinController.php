<?php

namespace App\Http\Controllers\Penyelenggara;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyelenggara\OpenCheckinRequest;
use App\Models\AuditLog;
use App\Models\Event;
use App\Services\CheckinService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class CheckinController extends Controller
{
    public function __construct(private CheckinService $checkin) {}

    public function open(OpenCheckinRequest $request, Event $event): RedirectResponse
    {
        Gate::authorize('manage', $event);

        try {
            $event = $this->checkin->open(
                $event,
                (int) $request->duration_minutes,
                (int) ($request->late_threshold_minutes ?? 15)
            );
        } catch (HttpExceptionInterface $e) {
            return back()->withErrors(['checkin' => $e->getMessage()]);
        }

        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'checkin.opened',
            'auditable_type' => Event::class,
            'auditable_id' => $event->id,
            'meta' => [
                'event_id' => $event->id,
                'duration_minutes' => $request->duration_minutes,
                'late_threshold_minutes' => $event->late_threshold_minutes,
            ],
        ]);

        return redirect()->route('penyelenggara.checkin.projector', $event)
            ->with('status', "Check-in dibuka. Kode: {$event->checkin_code}");
    }

    public function projector(Event $event): View
    {
        Gate::authorize('manage', $event);
        $event->loadCount([
            'activeRegistrations as participants_count',
            'registrations as checked_in_count' => fn ($q) => $q->whereNotNull('checked_in_at'),
        ]);

        return view('penyelenggara.checkin.projector', compact('event'));
    }

    public function rotate(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('manage', $event);
        $old = $event->checkin_code;

        try {
            $event = $this->checkin->rotate($event);
        } catch (HttpExceptionInterface $e) {
            return back()->withErrors(['checkin' => $e->getMessage()]);
        }

        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'checkin.code_rotated',
            'auditable_type' => Event::class,
            'auditable_id' => $event->id,
            'meta' => ['old' => $old, 'new' => $event->checkin_code],
        ]);

        return back()->with('status', "Kode check-in diganti menjadi {$event->checkin_code}");
    }

    public function extend(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('manage', $event);
        $minutes = max(1, min(240, (int) $request->input('minutes', 15)));

        try {
            $this->checkin->extend($event, $minutes);
        } catch (HttpExceptionInterface $e) {
            return back()->withErrors(['checkin' => $e->getMessage()]);
        }

        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'checkin.extended',
            'auditable_type' => Event::class,
            'auditable_id' => $event->id,
            'meta' => ['minutes' => $minutes],
        ]);

        return back()->with('status', "Waktu check-in ditambah {$minutes} menit.");
    }

    public function close(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('manage', $event);
        $this->checkin->close($event);

        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'checkin.closed',
            'auditable_type' => Event::class,
            'auditable_id' => $event->id,
        ]);

        return redirect()->route('penyelenggara.event.show', $event)->with('status', 'Check-in ditutup.');
    }
}
