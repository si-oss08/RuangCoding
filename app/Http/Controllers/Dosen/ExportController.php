<?php

namespace App\Http\Controllers\Dosen;

use App\Exports\RekapKelasExport;
use App\Http\Controllers\Controller;
use App\Models\ExamSession;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function export(ExamSession $session): BinaryFileResponse
    {
        Gate::authorize('manage', $session);
        $name = 'Nilai-Ujian-Kelas-'.str_replace(' ', '-', $session->kelas->name).'-Sesi-'.$session->id.'.xlsx';
        return Excel::download(new RekapKelasExport($session), $name);
    }
}
