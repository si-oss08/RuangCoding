<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPenyelenggara() ?? false;
    }

    public function rules(): array
    {
        return ['npm' => ['required', 'string', 'exists:users,npm']];
    }

    public static function temporaryPassword(): string
    {
        // Password sementara acak, bukan 123456.
        return 'S9!'.Str::upper(Str::random(4)).'#'.random_int(10, 99);
    }
}
