<?php

namespace App\Http\Requests\Dosen;

use Illuminate\Foundation\Http\FormRequest;

class ExtraTimeRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isDosen() ?? false; }

    public function rules(): array
    {
        return ['minutes' => ['required', 'integer', 'min:1', 'max:240']];
    }
}
