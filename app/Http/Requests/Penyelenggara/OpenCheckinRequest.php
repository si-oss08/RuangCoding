<?php

namespace App\Http\Requests\Penyelenggara;

use Illuminate\Foundation\Http\FormRequest;

class OpenCheckinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPenyelenggara() ?? false;
    }

    public function rules(): array
    {
        return [
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:1440'],
            'late_threshold_minutes' => ['nullable', 'integer', 'min:1', 'max:240'],
        ];
    }
}
