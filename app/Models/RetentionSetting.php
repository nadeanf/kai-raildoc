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
        'tahun_inaktif',
        'keterangan',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'tahun_inaktif' => 'integer',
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

    /**
     * Get default inactive retention years for category/classification.
     */
    public static function getInactiveYearsFor(string $kategori, ?string $klasifikasi = null): int
    {
        if ($klasifikasi) {
            $setting = static::query()
                ->where('kategori', $kategori)
                ->where('klasifikasi', $klasifikasi)
                ->first();

            if ($setting && $setting->tahun_inaktif !== null) {
                return $setting->tahun_inaktif;
            }
        }

        $defaultSetting = static::query()
            ->where('kategori', $kategori)
            ->whereNull('klasifikasi')
            ->first();

        if ($defaultSetting && $defaultSetting->tahun_inaktif !== null) {
            return $defaultSetting->tahun_inaktif;
        }

        return 2;
    }
}
