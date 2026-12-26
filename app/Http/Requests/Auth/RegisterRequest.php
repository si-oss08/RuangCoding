<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'npm' => ['nullable', 'string', 'max:30', 'regex:/^[0-9]{6,20}$/', 'unique:users,npm'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'npm.regex' => 'NPM / ID peserta harus berupa 6–20 digit angka.',
            'email.unique' => 'Email sudah terdaftar. Silakan masuk.',
            'npm.unique' => 'NPM / ID peserta sudah terdaftar.',
        ];
    }

    public function registerUser(): User
    {
        // ROLE dipaksa di sini, tidak pernah dari input (forceFill karena sengaja bukan $fillable).
        $user = User::create([
            'name' => $this->name,
            'email' => strtolower(trim($this->email)),
            'npm' => $this->npm,
            'password' => Hash::make($this->password),
        ]);
        $user->forceFill(['role' => 'peserta', 'must_change_password' => false])->save();

        return $user;
    }
}
