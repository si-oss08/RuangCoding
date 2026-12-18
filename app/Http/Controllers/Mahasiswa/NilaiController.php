<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();
        /** @var Kelas|null $kelas */
        $kelas = $user->kelas()->first();

        if (! $kelas || ! $kelas->is_published) {
            return view('mahasiswa.nilai.locked', compact('kelas'));
        }

        // Pilih kolom EKSPLISIT: dosen_note TIDAK pernah dikirim ke mahasiswa.
        $myGrade = $kelas->sessions()
            ->join('exam_attempts', 'exam_attempts.exam_session_id', '=', 'exam_sessions.id')
            ->join('grades', 'grades.exam_attempt_id', '=', 'exam_attempts.id')
            ->where('exam_attempts.user_id', $user->id)
            ->select('grades.fungsi', 'grades.kode', 'grades.uiux', 'grades.kreatif', 'grades.total', 'grades.student_comment')
            ->latest('exam_sessions.id')
            ->first();

        // Daftar nilai hanya teman sekelas (nama, NPM, nilai akhir).
        $classmates = $kelas->mahasiswa()
            ->leftJoin('exam_attempts', function ($join) use ($kelas) {
                $join->on('exam_attempts.user_id', '=', 'users.id')
                    ->whereIn('exam_attempts.exam_session_id', function ($q) use ($kelas) {
                        $q->select('id')->from('exam_sessions')->where('kelas_id', $kelas->id);
                    });
            })
            ->leftJoin('grades', 'grades.exam_attempt_id', '=', 'exam_attempts.id')
            ->select('users.name', 'users.npm', 'grades.total')
            ->orderByDesc('grades.total')
            ->get();

        return view('mahasiswa.nilai.index', compact('kelas', 'myGrade', 'classmates'));
    }
}
