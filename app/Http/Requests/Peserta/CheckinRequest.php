<?php

namespace App\Http\Requests\Peserta;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class CheckinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPeserta() ?? false;
    }

    public function rules(): array
    {
        return ['checkin_code' => ['required', 'string', 'max:16']];
    }

    public function ensureNotTooManyAttempts(): void
    {
        $key = 'checkin-code:'.$this->user()->id.'|'.$this->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'checkin_code' => 'Terlalu banyak percobaan kode. Tunggu '.RateLimiter::availableIn($key).' detik.',
            ]);
        }
        RateLimiter::hit($key, 60);
    }
}
