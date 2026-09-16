<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum KategoriDokumen: string
{
    use HasValues;

    case Umum = 'Umum';
    case Terbatas = 'Terbatas';
    case Rahasia = 'Rahasia';

    public function color(): string
    {
        return match ($this) {
            self::Umum => '#16a34a',
            self::Terbatas => '#ca8a04',
            self::Rahasia => '#dc2626',
        };
    }
}
