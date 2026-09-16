<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum SaranaDistribusi: string
{
    use HasValues;

    case Email = 'Email';
    case Kurir = 'Kurir';
    case PenyerahanLangsung = 'Penyerahan Langsung';
}
