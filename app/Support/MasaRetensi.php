<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class MasaRetensi
{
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

    /**
     * Hitung total tahun retensi (aktif + inaktif) sesuai arahan pembimbing:
     * 1. Jika aktif kosong / '-' / '0' -> aktif = 0, total = inaktif.
     * 2. Jika aktif berupa teks tanpa angka ('Selama masih digunakan'), aktif = inaktif, total = 2x inaktif.
     * 3. Jika aktif dan inaktif memiliki angka -> total = aktif + inaktif.
     */
    public static function calculateTotalYears(?string $masaAktif, ?string $masaInaktif): int
    {
        $inaktifYears = self::extractYears($masaInaktif) ?? 0;

        $trimmedAktif = trim((string) $masaAktif);
        if ($trimmedAktif === '' || $trimmedAktif === '-' || $trimmedAktif === '0' || $trimmedAktif === '0 Tahun') {
            $aktifYears = 0;
        } else {
            $parsedAktif = self::extractYears($trimmedAktif);
            if ($parsedAktif !== null) {
                $aktifYears = $parsedAktif;
            } else {
                // Teks tanpa angka (contoh: "Selama masih digunakan", "Selama berlaku")
                // Sesuai arahan pembimbing: aktif dianggap sama dengan inaktif
                $aktifYears = $inaktifYears;
            }
        }

        return $aktifYears + $inaktifYears;
    }

    public static function totalLabel(?string $masaAktif, ?string $masaInaktif): string
    {
        $total = self::calculateTotalYears($masaAktif, $masaInaktif);

        if ($total <= 0) {
            return $masaAktif ?: ($masaInaktif ?: '5 Tahun');
        }

        return "{$total} Tahun";
    }

    public static function extractYears(?string $value): ?int
    {
        if ($value === null || trim($value) === '' || trim($value) === '-') {
            return null;
        }

        if (preg_match('/(\d+)/', $value, $matches) === 1) {
            return (int) $matches[1];
        }

        return null;
    }
}
