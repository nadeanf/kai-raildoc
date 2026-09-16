<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum StatusDokumen: string
{
    use HasValues;

    case Aktif = 'Aktif';
    case TidakAktif = 'Tidak Aktif';
}
