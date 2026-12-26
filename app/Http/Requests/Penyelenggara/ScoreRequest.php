<?php

namespace App\Http\Requests\Penyelenggara;

use Illuminate\Foundation\Http\FormRequest;

class ScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPenyelenggara() ?? false;
    }

    public function rules(): array
    {
        return [
            'innovation' => ['required', 'integer', 'min:0', 'max:100'],
            'functionality' => ['required', 'integer', 'min:0', 'max:100'],
            'code_quality' => ['required', 'integer', 'min:0', 'max:100'],
            'presentation' => ['required', 'integer', 'min:0', 'max:100'],
            'private_note' => ['nullable', 'string', 'max:2000'],
            'participant_feedback' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
