<?php

namespace App\Http\Requests\Penyelenggara;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPenyelenggara() ?? false;
    }

    public function rules(): array
    {
        return [
            'attendance_status' => ['required', Rule::in(['belum_hadir', 'hadir', 'terlambat', 'tidak_hadir', 'izin'])],
            'verified' => ['sometimes', 'boolean'],
        ];
    }
}
