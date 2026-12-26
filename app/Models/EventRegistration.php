<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EventRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id', 'user_id', 'ticket_code', 'status', 'registered_at', 'cancelled_at',
        'checked_in_at', 'attendance_status', 'attendance_verified_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'checked_in_at' => 'datetime',
        'attendance_verified_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function submission(): HasOne
    {
        return $this->hasOne(Submission::class);
    }

    public function score(): HasOne
    {
        return $this->hasOne(Score::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isCheckedIn(): bool
    {
        return $this->checked_in_at !== null
            || in_array($this->attendance_status, ['hadir', 'terlambat'], true);
    }

    public function canBeCancelled(): bool
    {
        return $this->isActive()
            && ! $this->isCheckedIn()
            && $this->event !== null
            && now()->lessThan($this->event->starts_at)
            && ! in_array($this->event->status, ['ongoing', 'completed', 'cancelled'], true);
    }

    public function attendanceLabel(): string
    {
        return match ($this->attendance_status) {
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'tidak_hadir' => 'Tidak Hadir',
            'izin' => 'Izin',
            default => 'Belum Hadir',
        };
    }

    public function statusLabel(): string
    {
        return $this->status === 'cancelled' ? 'Dibatalkan' : 'Terkonfirmasi';
    }
}
