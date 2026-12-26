<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

#[Signature('app:make-penyelenggara {email} {name} {--password=}')]
#[Description('Buat akun penyelenggara event (tidak tersedia lewat form publik)')]
class MakePenyelenggara extends Command
{
    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        $name = trim($this->argument('name'));

        if (User::where('email', $email)->exists()) {
            $this->error("Email {$email} sudah terdaftar.");

            return self::FAILURE;
        }

        $password = $this->option('password') ?: $this->secret('Password penyelenggara (min. 8 karakter)');
        if (! $password || strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');

            return self::FAILURE;
        }

        $penyelenggara = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);
        $penyelenggara->forceFill(['role' => 'penyelenggara', 'must_change_password' => false])->save();

        $this->info("Penyelenggara {$name} ({$email}) dibuat.");

        return self::SUCCESS;
    }
}
