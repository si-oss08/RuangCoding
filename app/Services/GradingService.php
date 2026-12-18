<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class GradingService
{
    public const BOBOT = [
        'fungsi' => 0.45,
        'kode' => 0.20,
        'uiux' => 0.20,
        'kreatif' => 0.15,
    ];

    /** Hitung TOTAL di server, jangan pernah percaya nilai dari browser. */
    public function calculate(int $fungsi, int $kode, int $uiux, int $kreatif): float
    {
        $clamp = fn ($v) => max(0, min(100, $v));
        $total = ($clamp($fungsi) * self::BOBOT['fungsi'])
            + ($clamp($kode) * self::BOBOT['kode'])
            + ($clamp($uiux) * self::BOBOT['uiux'])
            + ($clamp($kreatif) * self::BOBOT['kreatif']);

        return round($total, 2);
    }

    public function breakdown(int $fungsi, int $kode, int $uiux, int $kreatif): array
    {
        $clamp = fn ($v) => max(0, min(100, $v));
        return [
            'fungsi' => round($clamp($fungsi) * self::BOBOT['fungsi'], 2),
            'kode' => round($clamp($kode) * self::BOBOT['kode'], 2),
            'uiux' => round($clamp($uiux) * self::BOBOT['uiux'], 2),
            'kreatif' => round($clamp($kreatif) * self::BOBOT['kreatif'], 2),
        ];
    }
}
