<?php

namespace App\Services;

class CodeService
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /** Kode acak tanpa karakter ambigu (O/I/0/1). */
    public function generate(string $prefix = 'EVT', int $length = 6): string
    {
        $out = '';
        for ($i = 0; $i < $length; $i++) {
            $out .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
        }

        return strtoupper($prefix).'-'.$out;
    }

    public function isValid(string $code, string $prefix = 'EVT', int $length = 6): bool
    {
        return (bool) preg_match('/^'.preg_quote($prefix, '/').'-[A-HJ-NP-Z2-9]{'.$length.'}$/', strtoupper(trim($code)));
    }

    public function eventCode(): string
    {
        return $this->generate('EVT', 6);
    }

    public function checkinCode(): string
    {
        return $this->generate('CHK', 6);
    }

    public function ticketCode(): string
    {
        return $this->generate('TIX', 8);
    }
}
