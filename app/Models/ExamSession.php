<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\CarbonInterface;

class ExamSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelas_id', 'exam_code', 'duration_minutes', 'status',
        'opened_at', 'ends_at', 'late_threshold_minutes',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'ends_at' => 'datetime',
        'duration_minutes' => 'int',
        'late_threshold_minutes' => 'int',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class, 'exam_session_id');
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    /** Sisa waktu server untuk mahasiswa (termasuk extra menit per attempt). */
    public function remainingSecondsFor(?ExamAttempt $attempt): int
    {
        if (! $this->isOpen() || ! $this->ends_at) {
            return 0;
        }
        $ends = $this->ends_at->copy()->addMinutes($attempt?->extra_minutes ?? 0);
        return max(0, (int) now()->diffInSeconds($ends, false));
    }

    public function isLateNow(): bool
    {
        if (! $this->opened_at) {
            return false;
        }
        return now()->greaterThan($this->opened_at->copy()->addMinutes($this->late_threshold_minutes));
    }
}
