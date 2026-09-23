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
            self::Umum => '#228B22',
            self::Terbatas => '#E6B800',
            self::Rahasia => '#DC143C',
        };
    }
}
