<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dosen\OpenSessionRequest;
use App\Models\AuditLog;
use App\Models\ExamSession;
use App\Models\Kelas;
use App\Services\ExamCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function __construct(private ExamCodeService $codes) {}

    public function open(OpenSessionRequest $request, Kelas $kelas): RedirectResponse
    {
        Gate::authorize('update', $kelas);

        if ($kelas->sessions()->where('status', 'open')->exists()) {
            return back()->withErrors(['session' => 'Masih ada ujian open untuk kelas ini. Tutup dulu sebelum membuka baru.']);
        }

        $duration = (int) $request->duration_minutes;
        $session = $kelas->sessions()->create([
            'exam_code' => $this->codes->generate('UAS', 6),
            'duration_minutes' => $duration,
            'status' => 'open',
            'opened_at' => now(),
            'ends_at' => now()->addMinutes($duration),
            'late_threshold_minutes' => 10,
        ]);

        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'session.open',
            'auditable_type' => ExamSession::class,
            'auditable_id' => $session->id,
            'meta' => ['kelas_id' => $kelas->id, 'duration_minutes' => $duration],
        ]);

        return redirect()->route('dosen.sesi.projector', $session)->with('status', "Ujian dibuka. Kode: {$session->exam_code}");
    }

    public function projector(ExamSession $session): View
    {
        Gate::authorize('manage', $session);
        $session->load('kelas');
        return view('dosen.sesi.projector', compact('session'));
    }

    public function rotate(Request $request, ExamSession $session): RedirectResponse
    {
        Gate::authorize('manage', $session);
        if (! $session->isOpen()) {
            return back()->withErrors(['session' => 'Ujian sudah ditutup.']);
        }
        $old = $session->exam_code;
        $session->update(['exam_code' => $this->codes->generate('UAS', 6)]);
        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'session.code_rotated',
            'auditable_type' => ExamSession::class,
            'auditable_id' => $session->id,
            'meta' => ['old' => $old, 'new' => $session->exam_code],
        ]);
        return back()->with('status', "Kode ujian diganti menjadi {$session->exam_code}");
    }

    public function extend(Request $request, ExamSession $session): RedirectResponse
    {
        Gate::authorize('manage', $session);
        $minutes = max(1, min(240, (int) $request->input('minutes', 15)));
        $session->update([
            'duration_minutes' => $session->duration_minutes + $minutes,
            'ends_at' => $session->ends_at->copy()->addMinutes($minutes),
        ]);
        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'session.extended',
            'auditable_type' => ExamSession::class,
            'auditable_id' => $session->id,
            'meta' => ['minutes' => $minutes],
        ]);
        return back()->with('status', "Durasi ujian ditambah {$minutes} menit.");
    }

    public function close(Request $request, ExamSession $session): RedirectResponse
    {
        Gate::authorize('manage', $session);
        $session->update(['status' => 'closed']);
        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => 'session.closed',
            'auditable_type' => ExamSession::class,
            'auditable_id' => $session->id,
        ]);
        return redirect()->route('dosen.kelas.show', $session->kelas)->with('status', 'Ujian ditutup.');
    }
}
