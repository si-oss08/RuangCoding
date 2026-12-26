<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\SubmissionRequest;
use App\Models\EventRegistration;
use App\Models\Submission;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionController extends Controller
{
    public function __construct(private SubmissionService $submissions) {}

    public function store(SubmissionRequest $request, EventRegistration $registration): RedirectResponse
    {
        Gate::authorize('updateOwn', $registration);

        $event = $registration->event;

        // Cek dulu di server sebelum menyimpan file apa pun.
        abort_unless(
            $registration->isActive() && $event->is_competition && $event->canAcceptSubmission(),
            422,
            'Batas pengumpulan karya sudah lewat. Pengumpulan terkunci.'
        );

        $zipPath = null;
        $data = $request->only('title', 'description', 'live_url', 'repo_url');

        if ($request->hasFile('zip_file')) {
            $file = $request->file('zip_file');
            // Simpan PRIVAT: nama diacak, bukan di public.
            $stored = $file->storeAs('submissions/zip', Str::random(40).'.zip', 'local');
            $zipPath = $stored;
            $data['zip_original_name'] = $file->getClientOriginalName();
            $data['zip_size'] = $file->getSize();
        }

        $this->submissions->store($registration, $data, $zipPath);

        return back()->with('status', 'Karya berhasil terkirim.');
    }

    public function downloadZip(Submission $submission): StreamedResponse
    {
        Gate::authorize('downloadZip', $submission);
        abort_unless(Storage::disk('local')->exists($submission->zip_path), 404);

        return Storage::disk('local')->download(
            $submission->zip_path,
            $submission->zip_original_name ?? 'karya.zip'
        );
    }
}
