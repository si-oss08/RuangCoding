<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\SubmissionRequest;
use App\Models\ExamAttempt;
use App\Models\Submission;
use App\Services\ExamTimerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengumpulanController extends Controller
{
    public function __construct(private ExamTimerService $timer) {}

    public function store(SubmissionRequest $request, ExamAttempt $attempt): RedirectResponse
    {
        Gate::authorize('updateOwn', $attempt);

        // Cek dulu di server sebelum menyimpan file apa pun.
        abort_unless(
            $attempt->started_at && $attempt->session->isOpen() && $attempt->session->remainingSecondsFor($attempt) > 0,
            422,
            'Waktu ujian sudah habis. Pengumpulan terkunci.'
        );

        $zipPath = null;
        $data = $request->only('title', 'live_url', 'repo_url');

        if ($request->hasFile('zip_file')) {
            $file = $request->file('zip_file');
            // Simpan PRIVAT: nama diacak, bukan di public.
            $stored = $file->storeAs('submissions/zip', Str::random(40).'.zip', 'local');
            $zipPath = $stored;
            $data['zip_original_name'] = $file->getClientOriginalName();
            $data['zip_size'] = $file->getSize();
        }

        $this->timer->submit($attempt, $data, $zipPath);

        return back()->with('status', 'Karya berhasil terkirim.');
    }

    public function downloadZip(Submission $submission): StreamedResponse
    {
        Gate::authorize('downloadZip', $submission);
        abort_unless(Storage::disk('local')->exists($submission->zip_path), 404);

        return Storage::disk('local')->download(
            $submission->zip_path,
            $submission->zip_original_name ?? 'kode.zip'
        );
    }
}
