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
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email sudah terdaftar. Silakan masuk.',
        ];
    }

    public function registerUser(): User
    {
        // ROLE dipaksa di sini, tidak pernah dari input (forceFill karena sengaja bukan $fillable).
        $user = User::create([
            'name' => $this->name,
            'email' => strtolower(trim($this->email)),
            'npm' => $this->generateNpm(),
            'password' => Hash::make($this->password),
        ]);
        $user->forceFill(['role' => 'peserta', 'must_change_password' => false])->save();

        return $user;
    }

    private function generateNpm(): string
    {
        do {
            $npm = (string) random_int(1000000000, 9999999999);
        } while (User::where('npm', $npm)->exists());

        return $npm;
    }
}
