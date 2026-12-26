<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_registration_id', 'title', 'description', 'live_url', 'repo_url',
        'zip_path', 'zip_original_name', 'zip_size', 'submitted_at',
    ];

    protected $casts = ['submitted_at' => 'datetime'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(EventRegistration::class, 'event_registration_id');
    }
}
