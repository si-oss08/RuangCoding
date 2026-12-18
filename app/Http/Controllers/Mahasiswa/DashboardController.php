<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ExamSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();
        $kelas = $user->kelas;

        $session = $kelas?->sessions()->where('status', 'open')->latest()->first();
        if (! $session) {
            $session = $kelas?->sessions()->latest()->first();
        }

        if ($session) {
            return redirect()->route('mahasiswa.ujian.show', $session);
        }

        return view('mahasiswa.dashboard', ['kelas' => $kelas, 'session' => null]);
    }
}
