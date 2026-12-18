<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class StartExamRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isMahasiswa() ?? false; }

    public function rules(): array
    {
        return ['exam_code' => ['required', 'string', 'max:16']];
    }

    public function ensureNotTooManyAttempts(): void
    {
        $key = 'exam-code:'.$this->user()->id.'|'.$this->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'exam_code' => 'Terlalu banyak percobaan kode. Tunggu '.RateLimiter::availableIn($key).' detik.',
            ]);
        }
        RateLimiter::hit($key, 60);
    }
}
