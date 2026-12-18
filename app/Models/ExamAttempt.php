<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExamAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_session_id', 'user_id', 'started_at', 'attendance_status',
        'attendance_verified_at', 'extra_minutes',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'attendance_verified_at' => 'datetime',
        'extra_minutes' => 'int',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(ExamSession::class, 'exam_session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function submission(): HasOne
    {
        return $this->hasOne(Submission::class);
    }

    public function grade(): HasOne
    {
        return $this->hasOne(Grade::class);
    }

    public function attendanceLabel(): string
    {
        return match ($this->attendance_status) {
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'tidak_hadir' => 'Tidak Hadir',
            'izin_sakit' => 'Izin/Sakit',
            default => 'Belum Mulai',
        };
    }
}
