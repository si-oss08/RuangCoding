<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

#[Signature('app:make-dosen {email} {name} {--password=}')]
#[Description('Buat akun dosen (tidak tersedia lewat form publik)')]
class MakeDosen extends Command
{
    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        $name = trim($this->argument('name'));

        if (User::where('email', $email)->exists()) {
            $this->error("Email {$email} sudah terdaftar.");
            return self::FAILURE;
        }

        $password = $this->option('password') ?: $this->secret('Password dosen (min. 8 karakter)');
        if (! $password || strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');
            return self::FAILURE;
        }

        $dosen = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);
        $dosen->forceFill(['role' => 'dosen', 'must_change_password' => false])->save();

        $this->info("Dosen {$name} ({$email}) dibuat.");
        return self::SUCCESS;
    }
}
