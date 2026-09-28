<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetentionSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori',
        'klasifikasi',
        'tahun',
        'keterangan',
    ];

    protected $casts = [
        'tahun' => 'integer',
    ];

    /**
     * Get default years for category/classification.
     */
    public static function getYearsFor(string $kategori, ?string $klasifikasi = null): int
    {
        if ($klasifikasi) {
            $setting = static::query()
                ->where('kategori', $kategori)
                ->where('klasifikasi', $klasifikasi)
                ->first();

            if ($setting) {
                return $setting->tahun;
            }
        }

        $defaultSetting = static::query()
            ->where('kategori', $kategori)
            ->whereNull('klasifikasi')
            ->first();

        if ($defaultSetting) {
            return $defaultSetting->tahun;
        }

        return match ($kategori) {
            'Umum' => 5,
            'Terbatas' => 3,
            'Rahasia' => 10,
            default => 5,
        };
    }
}
