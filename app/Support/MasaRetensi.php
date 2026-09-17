<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class MasaRetensi
{
    /**
     * Normalize input into "3 Tahun", "3 Jam", or "3 Menit".
     */
    public static function normalize(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $value = trim($value);

        if (preg_match('/(\d+)\s*(menit|mnt|minute|minutes)/i', $value, $matches) === 1) {
            return ((int) $matches[1]).' Menit';
        }

        if (preg_match('/(\d+)\s*(jam|hour|hours)/i', $value, $matches) === 1) {
            return ((int) $matches[1]).' Jam';
        }

        if (preg_match('/(\d+)/', $value, $matches) !== 1) {
            return $value;
        }

        return ((int) $matches[1]).' Tahun';
    }

    /**
     * @return array{amount: int, unit: string}|null
     */
    public static function parse(?string $value): ?array
    {
        $normalized = self::normalize($value);

        if ($normalized === null || preg_match('/^(\d+)\s+(Tahun|Jam|Menit)$/', $normalized, $matches) !== 1) {
            return null;
        }

        return [
            'amount' => (int) $matches[1],
            'unit' => $matches[2],
        ];
    }

    public static function years(?string $value): ?int
    {
        $parsed = self::parse($value);

        if ($parsed === null || $parsed['unit'] !== 'Tahun') {
            return null;
        }

        return $parsed['amount'];
    }

    /**
     * Hitung akhir retensi.
     * Tahun dihitung dari tanggal rilis; Menit/Jam dari waktu simpan (untuk uji coba).
     */
    public static function endDate(CarbonInterface|string|null $tanggalRilis, ?string $masaRetensi): ?string
    {
        $parsed = self::parse($masaRetensi);

        if ($parsed === null) {
            return null;
        }

        if ($parsed['unit'] === 'Menit') {
            return Carbon::now()->addMinutes($parsed['amount'])->toDateTimeString();
        }

        if ($parsed['unit'] === 'Jam') {
            return Carbon::now()->addHours($parsed['amount'])->toDateTimeString();
        }

        if ($tanggalRilis === null) {
            return null;
        }

        return Carbon::parse($tanggalRilis)->addYears($parsed['amount'])->toDateTimeString();
    }
}
