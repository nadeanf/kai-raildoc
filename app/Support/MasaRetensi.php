<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class MasaRetensi
{
    /**
     * Normalize free input ("3", "3 tahun", "3 Tahun") into "3 Tahun".
     */
    public static function normalize(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        if (preg_match('/(\d+)/', $value, $matches) !== 1) {
            return trim($value);
        }

        $years = (int) $matches[1];

        return $years.' Tahun';
    }

    public static function years(?string $value): ?int
    {
        $normalized = self::normalize($value);

        if ($normalized === null || preg_match('/(\d+)/', $normalized, $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }

    public static function endDate(CarbonInterface|string|null $tanggalRilis, ?string $masaRetensi): ?string
    {
        $years = self::years($masaRetensi);

        if ($tanggalRilis === null || $years === null) {
            return null;
        }

        return Carbon::parse($tanggalRilis)->addYears($years)->toDateString();
    }
}
