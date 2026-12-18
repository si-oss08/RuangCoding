<?php

namespace App\Services;

class ExamCodeService
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /** Kode acak anionik, minimal 6 karakter (tanpa O/I/0/1 yang membingungkan). */
    public function generate(string $prefix = 'UAS', int $length = 6): string
    {
        $out = '';
        for ($i = 0; $i < $length; $i++) {
            $out .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
        }
        return strtoupper($prefix).'-'.$out;
    }

    public function isValid(string $code, string $prefix = 'UAS', int $length = 6): bool
    {
        return (bool) preg_match('/^'.preg_quote($prefix, '/').'-[A-HJ-NP-Z2-9]{'.$length.'}$/', strtoupper(trim($code)));
    }

    public function classesCode(): string
    {
        return $this->generate('KLS', 6);
    }
}
