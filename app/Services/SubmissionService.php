<?php

namespace App\Services;

use App\Models\EventRegistration;
use Illuminate\Support\Facades\DB;

class SubmissionService
{
    /** Simpan/perbarui karya. Batas waktu selalu dicek di server. */
    public function store(EventRegistration $registration, array $data, ?string $zipPath): void
    {
        $event = $registration->event;

        if (! $registration->isActive()) {
            abort(422, 'Pendaftaran tidak aktif. Karya tidak dapat dikirim.');
        }

        if (! $event->is_competition) {
            abort(422, 'Event ini tidak membuka pengumpulan karya.');
        }

        if (! $event->canAcceptSubmission()) {
            abort(422, 'Batas pengumpulan karya sudah lewat. Pengumpulan terkunci.');
        }

        DB::transaction(function () use ($registration, $data, $zipPath) {
            $attrs = [
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'live_url' => $data['live_url'],
                'repo_url' => $data['repo_url'],
                'submitted_at' => now(),
            ];

            if ($zipPath !== null) {
                $attrs['zip_path'] = $zipPath;
                $attrs['zip_original_name'] = $data['zip_original_name'];
                $attrs['zip_size'] = $data['zip_size'];
            }

            $registration->submission()->updateOrCreate(
                ['event_registration_id' => $registration->id],
                $attrs
            );
        });
    }
}
