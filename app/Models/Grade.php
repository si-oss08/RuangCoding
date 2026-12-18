<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_attempt_id', 'fungsi', 'kode', 'uiux', 'kreatif', 'total',
        'dosen_note', 'student_comment', 'graded_by',
    ];

    protected $casts = [
        'fungsi' => 'int', 'kode' => 'int', 'uiux' => 'int', 'kreatif' => 'int',
        'total' => 'decimal:2',
    ];

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    public function grader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }
}
