<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum Lingkup: string
{
    use HasValues;

    case Internal = 'Internal';
    case Eksternal = 'Eksternal';
}
