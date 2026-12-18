<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dosen\GradeRequest;
use App\Models\ExamAttempt;
use App\Models\Grade;
use App\Services\GradingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function __construct(private GradingService $grading) {}

    public function create(ExamAttempt $attempt): View
    {
        Gate::authorize('manage', $attempt);
        $attempt->load(['user', 'submission', 'grade']);
        return view('dosen.nilai.form', compact('attempt'));
    }

    public function store(GradeRequest $request, ExamAttempt $attempt): RedirectResponse
    {
        Gate::authorize('manage', $attempt);

        $total = $this->grading->calculate(
            (int) $request->fungsi, (int) $request->kode, (int) $request->uiux, (int) $request->kreatif
        );

        Grade::updateOrCreate(
            ['exam_attempt_id' => $attempt->id],
            [
                'fungsi' => (int) $request->fungsi,
                'kode' => (int) $request->kode,
                'uiux' => (int) $request->uiux,
                'kreatif' => (int) $request->kreatif,
                'total' => $total, // dihitung server, bukan dari input
                'dosen_note' => $request->dosen_note,
                'student_comment' => $request->student_comment,
                'graded_by' => $request->user()->id,
            ]
        );

        return back()->with('status', "Nilai tersimpan: {$total}");
    }
}
