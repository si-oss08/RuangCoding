<?php

namespace App\Services;

class ScoringService
{
    public const BOBOT = [
        'innovation' => 0.25,
        'functionality' => 0.35,
        'code_quality' => 0.20,
        'presentation' => 0.20,
    ];

    /** Hitung total skor juri di server, jangan pernah percaya nilai dari browser. */
    public function calculate(int $innovation, int $functionality, int $codeQuality, int $presentation): float
    {
        $clamp = fn ($v) => max(0, min(100, $v));
        $total = ($clamp($innovation) * self::BOBOT['innovation'])
            + ($clamp($functionality) * self::BOBOT['functionality'])
            + ($clamp($codeQuality) * self::BOBOT['code_quality'])
            + ($clamp($presentation) * self::BOBOT['presentation']);

        return round($total, 2);
    }

    public function breakdown(int $innovation, int $functionality, int $codeQuality, int $presentation): array
    {
        $clamp = fn ($v) => max(0, min(100, $v));

        return [
            'innovation' => round($clamp($innovation) * self::BOBOT['innovation'], 2),
            'functionality' => round($clamp($functionality) * self::BOBOT['functionality'], 2),
            'code_quality' => round($clamp($codeQuality) * self::BOBOT['code_quality'], 2),
            'presentation' => round($clamp($presentation) * self::BOBOT['presentation'], 2),
        ];
    }
}
