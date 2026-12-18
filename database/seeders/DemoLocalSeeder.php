<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\User;
use App\Services\ExamCodeService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Data demo HANYA untuk lingkungan lokal/pengujian.
 * Ditolak jika dijalankan di production.
 */
class DemoLocalSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('DemoLocalSeeder tidak boleh dijalankan di production.');
        }

        $dosen = User::firstOrNew(['email' => 'dosen@ruangngoding.test']);
        $dosen->forceFill([
            'name' => 'Dr. Hendra Wijaya',
            'email' => 'dosen@ruangngoding.test',
            'npm' => null,
            'password' => Hash::make('dosen12345'),
            'role' => 'dosen',
            'must_change_password' => false,
        ])->save();

        $kelas = Kelas::firstOrCreate(
            ['dosen_id' => $dosen->id, 'name' => '5.2', 'subject' => 'Pemrograman Web Lanjut'],
            ['class_code' => app(ExamCodeService::class)->classesCode()],
        );

        $mhs = User::firstOrNew(['npm' => '24105111001']);
        $mhs->forceFill([
            'name' => 'Mahasiswa Demo',
            'npm' => '24105111001',
            'email' => null,
            'password' => Hash::make('mahasiswa123'),
            'role' => 'mahasiswa',
            'kelas_id' => $kelas->id,
            'must_change_password' => false,
        ])->save();

        $this->command?->info('=== AKUN DEMO LOKAL ===');
        $this->command?->info('Dosen    : dosen@ruangngoding.test / dosen12345');
        $this->command?->info('Mahasiswa: NPM 24105111001 / mahasiswa123');
        $this->command?->info('Kelas    : '.$kelas->name.' — Kode Kelas: '.$kelas->class_code);
    }
}
