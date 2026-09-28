<?php

namespace App\Support;

use App\Models\Document;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class DocumentReference
{
    /**
     * Roman numerals for months (1-12).
     *
     * @var array<int, string>
     */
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

    /**
     * Convert month number (1-12) to Roman numeral.
     */
    public static function toRoman(int $month): string
    {
        return self::ROMAN_MONTHS[$month] ?? 'I';
    }

    /**
     * Hitung nomor urut dokumen dalam bulan tertentu.
     * Reset ke 1 setiap bulan baru.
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
     * Generate format nomor referensi: [nomor urut]/[bulan romawi]/[tahun].
     * Contoh: 30/IX/2026
     */
    public static function generate(CarbonInterface|string|null $date = null, ?int $customSequence = null): string
    {
        $date = $date ? Carbon::parse($date) : Carbon::now();
        $sequence = $customSequence ?? self::getMonthlySequence($date);
        $romanMonth = self::toRoman($date->month);
        $year = $date->year;

        return "{$sequence}/{$romanMonth}/{$year}";
    }

    /**
     * Business area code (e.g. B060).
     */
    public static function businessArea(): string
    {
        return config('smd.business_area', 'B060');
    }
}
