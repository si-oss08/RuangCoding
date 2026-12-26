<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_registration_id', 'innovation', 'functionality', 'code_quality', 'presentation',
        'total', 'private_note', 'participant_feedback', 'scored_by',
    ];

    protected $casts = [
        'innovation' => 'int',
        'functionality' => 'int',
        'code_quality' => 'int',
        'presentation' => 'int',
        'total' => 'decimal:2',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(EventRegistration::class, 'event_registration_id');
    }

    public function scorer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scored_by');
    }
}
