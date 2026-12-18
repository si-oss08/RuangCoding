<?php

namespace App\Services;

use App\Models\ExamAttempt;
use App\Models\ExamSession;
use Illuminate\Support\Facades\DB;

class ExamTimerService
{
    public function __construct(private ExamCodeService $codes) {}

    /**
     * Mulai ujian. Semua pengecekan memakai jam server.
     * Extra time yang sudah diberikan sebelum mulai TETAP dipakai.
     */
    public function start(ExamSession $session, $user, string $enteredCode): ExamAttempt
    {
        if (! $session->isOpen()) {
            abort(422, 'Ujian belum dibuka atau sudah ditutup.');
        }

        $expected = $session->exam_code;
        if (! hash_equals(strtoupper($expected), strtoupper(trim($enteredCode)))) {
            abort(422, 'Kode ujian salah.');
        }

        // Server-side lock: tidak bisa mulai setelah waktu habis (termasuk extra time yang sudah ada).
        $existing = $session->attempts()->where('user_id', $user->id)->first();
        if ($session->remainingSecondsFor($existing) <= 0) {
            abort(422, 'Waktu ujian sudah habis.');
        }

        return DB::transaction(function () use ($session, $user) {
            $attempt = $session->attempts()->firstOrCreate(
                ['user_id' => $user->id],
                ['attendance_status' => 'belum_mulai', 'extra_minutes' => 0]
            );

            if ($attempt->started_at) {
                return $attempt; // idempotent
            }

            $attempt->update([
                'started_at' => now(),
                'attendance_status' => $session->isLateNow() ? 'terlambat' : 'hadir',
            ]);

            return $attempt;
        });
    }

    /** Simpan/perbarui pengumpulan. Ditolak di server bila waktu habis atau sesi ditutup. */
    public function submit(ExamAttempt $attempt, array $data, ?string $zipPath): void
    {
        if (! $attempt->started_at || $attempt->session->remainingSecondsFor($attempt) <= 0 || ! $attempt->session->isOpen()) {
            abort(422, 'Waktu ujian sudah habis. Pengumpulan terkunci.');
        }

        DB::transaction(function () use ($attempt, $data, $zipPath) {
            $attrs = [
                'title' => $data['title'],
                'live_url' => $data['live_url'],
                'repo_url' => $data['repo_url'],
                'submitted_at' => now(),
            ];
            if ($zipPath !== null) {
                $attrs['zip_path'] = $zipPath;
                $attrs['zip_original_name'] = $data['zip_original_name'];
                $attrs['zip_size'] = $data['zip_size'];
            }
            $attempt->submission()->updateOrCreate(['exam_attempt_id' => $attempt->id], $attrs);
        });
    }

    /** Tambah waktu per mahasiswa, salad sebelum mahasiswa mulai. */
    public function addExtraTime(ExamAttempt $attempt, int $minutes): void
    {
        $attempt->increment('extra_minutes', $minutes);
    }
}
