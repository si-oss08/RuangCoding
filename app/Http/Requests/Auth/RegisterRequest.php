<?php

namespace App\Http\Requests\Auth;

use App\Models\Kelas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'npm' => ['required', 'string', 'max:30', 'regex:/^[0-9]{6,20}$/', 'unique:users,npm'],
            'class_code' => ['required', 'string', 'max:16'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    protected function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $class = Kelas::where('class_code', strtoupper(trim($this->class_code)))->first();
            if (! $class) {
                $validator->errors()->add('class_code', 'Kode kelas tidak ditemukan.');
            }
            $this->merge(['kelas_id' => $class?->id]);
        });
    }

    public function registerUser(): \App\Models\User
    {
        // ROLE dipaksa di sini, tidak pernah dari input (forceFill karena sengaja bukan $fillable).
        $user = \App\Models\User::create([
            'name' => $this->name,
            'npm' => $this->npm,
            'password' => Hash::make($this->password),
            'kelas_id' => $this->kelas_id,
        ]);
        $user->forceFill(['role' => 'mahasiswa'])->save();

        return $user;
    }
}
