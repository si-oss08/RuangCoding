<?php

namespace App\Http\Requests\Dosen;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isDosen() ?? false; }

    public function rules(): array
    {
        return [
            'attendance_status' => ['required', Rule::in(['hadir', 'terlambat', 'tidak_hadir', 'izin_sakit'])],
            'verified' => ['sometimes', 'boolean'],
        ];
    }
}
