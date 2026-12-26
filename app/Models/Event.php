<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    public const CATEGORIES = ['Seminar', 'Workshop', 'Hackathon', 'Kompetisi', 'Bootcamp', 'Meetup'];

    public const MODES = ['offline', 'online', 'hybrid'];

    public const STATUSES = ['draft', 'published', 'ongoing', 'completed', 'cancelled'];

    protected $fillable = [
        'penyelenggara_id', 'title', 'slug', 'category', 'description', 'venue', 'mode',
        'starts_at', 'ends_at', 'registration_deadline', 'quota', 'status', 'event_code',
        'is_competition', 'submission_deadline', 'is_result_published',
        'checkin_code', 'checkin_opened_at', 'checkin_closes_at', 'late_threshold_minutes',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'registration_deadline' => 'datetime',
        'submission_deadline' => 'datetime',
        'checkin_opened_at' => 'datetime',
        'checkin_closes_at' => 'datetime',
        'quota' => 'int',
        'is_competition' => 'bool',
        'is_result_published' => 'bool',
        'late_threshold_minutes' => 'int',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function penyelenggara(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penyelenggara_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function activeRegistrations(): HasMany
    {
        return $this->registrations()->where('status', 'confirmed');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->whereIn('status', ['published', 'ongoing', 'completed']);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereIn('status', ['published', 'ongoing'])->orderBy('starts_at');
    }

    public function isPubliclyVisible(): bool
    {
        return in_array($this->status, ['published', 'ongoing', 'completed'], true);
    }

    public function registrationOpen(): bool
    {
        return $this->status === 'published'
            && $this->registration_deadline !== null
            && now()->lessThanOrEqualTo($this->registration_deadline);
    }

    public function isCheckinOpen(): bool
    {
        return $this->checkin_code !== null
            && $this->checkin_closes_at !== null
            && now()->lessThanOrEqualTo($this->checkin_closes_at)
            && ! in_array($this->status, ['draft', 'cancelled', 'completed'], true);
    }

    public function remainingCheckinSeconds(): int
    {
        if (! $this->isCheckinOpen() || ! $this->checkin_closes_at) {
            return 0;
        }

        return max(0, (int) now()->diffInSeconds($this->checkin_closes_at, false));
    }

    public function isLateNow(): bool
    {
        if (! $this->checkin_opened_at) {
            return false;
        }

        return now()->greaterThan($this->checkin_opened_at->copy()->addMinutes($this->late_threshold_minutes));
    }

    public function canAcceptSubmission(): bool
    {
        return $this->is_competition
            && $this->submission_deadline !== null
            && now()->lessThanOrEqualTo($this->submission_deadline)
            && in_array($this->status, ['published', 'ongoing'], true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'published' => 'Pendaftaran Dibuka',
            'ongoing' => 'Sedang Berlangsung',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => 'Draft',
        };
    }

    public function modeLabel(): string
    {
        return match ($this->mode) {
            'online' => 'Online',
            'hybrid' => 'Hybrid',
            default => 'Offline',
        };
    }
}
