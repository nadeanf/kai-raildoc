<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum JenisDokumen: string
{
    use HasValues;

    case Hardcopy = 'Hardcopy';
    case Softcopy = 'Softcopy';
}
