<?php

namespace App\Http\Requests\Dosen;

use Illuminate\Foundation\Http\FormRequest;

class GradeRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isDosen() ?? false; }

    public function rules(): array
    {
        return [
            'fungsi' => ['required', 'integer', 'min:0', 'max:100'],
            'kode' => ['required', 'integer', 'min:0', 'max:100'],
            'uiux' => ['required', 'integer', 'min:0', 'max:100'],
            'kreatif' => ['required', 'integer', 'min:0', 'max:100'],
            'dosen_note' => ['nullable', 'string', 'max:2000'],
            'student_comment' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
