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
     * Nomor urut = jumlah dokumen pada bulan tsb + 1.
     */
    public static function getMonthlySequence(CarbonInterface|string|null $date = null): int
    {
        $date = $date ? Carbon::parse($date) : Carbon::now();

        $count = Document::query()
            ->whereYear('created_at', $date->year)
            ->whereMonth('created_at', $date->month)
            ->count();

        return $count + 1;
    }

    /**
     * Format: [nomor urut]/[bulan romawi]/[tahun].
     */
    public static function generate(CarbonInterface|string|null $date = null, ?int $customSequence = null): string
    {
        $date = $date ? Carbon::parse($date) : Carbon::now();
        $sequence = $customSequence ?? self::getMonthlySequence($date);
        $romanMonth = self::toRoman($date->month);
        $year = $date->year;

        return "{$sequence}/{$romanMonth}/{$year}";
    }

    public static function businessArea(): string
    {
        return config('smd.business_area', 'B060 - Yogyakarta');
    }
}