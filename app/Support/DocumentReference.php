<?php

namespace App\Support;

use App\Models\Document;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class DocumentReference
{
    private const ROMAN_MONTHS = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
        9 => 'IX',
        10 => 'X',
        11 => 'XI',
        12 => 'XII',
    ];

    public static function toRoman(int $month): string
    {
        return self::ROMAN_MONTHS[$month] ?? 'I';
    }

    /**
     * Hitung nomor urut berdasarkan jumlah dokumen pada periode bulan terkait.
     * Mengembalikan jumlah dokumen (minimal 1 jika belum ada dokumen).
     */
    public static function getMonthlySequence(CarbonInterface|string|null $date = null): int
    {
        $date = $date ? Carbon::parse($date) : Carbon::now();
        $year = $date->year;
        $month = $date->month;

        $count = Document::query()
            ->where(function ($q) use ($year, $month) {
                $q->where(function ($inner) use ($year, $month) {
                    $inner->whereYear('tanggal_rilis', $year)
                        ->whereMonth('tanggal_rilis', $month);
                })->orWhere(function ($inner) use ($year, $month) {
                    $inner->whereYear('created_at', $year)
                        ->whereMonth('created_at', $month);
                });
            })
            ->count();

        return max(1, $count);
    }

    /**
     * Format: [nomor urut]/[bulan romawi]/[tahun].
     * Contoh: 3/IX/2026 atau 13/IX/2026
     */
    public static function generate(CarbonInterface|string|int|null $date = null, ?int $customSequence = null): string
    {
        if (is_int($date)) {
            $customSequence = $date;
            $date = Carbon::now();
        } else {
            $date = $date ? Carbon::parse($date) : Carbon::now();
        }

        $sequence = $customSequence ?? self::getMonthlySequence($date);
        $romanMonth = self::toRoman((int) $date->month);
        $year = $date->year;

        return "{$sequence}/{$romanMonth}/{$year}";
    }

    public static function businessArea(): string
    {
        return config('smd.business_area', 'B060 - Yogyakarta');
    }
}
