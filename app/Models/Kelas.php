<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = ['dosen_id', 'name', 'subject', 'class_code', 'is_published'];

    protected $casts = ['is_published' => 'bool'];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function mahasiswa(): HasMany
    {
        return $this->hasMany(User::class, 'kelas_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ExamSession::class, 'kelas_id');
    }

    public function activeSession(): ?ExamSession
    {
        return $this->sessions()->where('status', 'open')->latest()->first();
    }
}
