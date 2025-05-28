<?php

namespace App\Enum;

enum SemproStatus: string
{
    case UPCOMING='upcoming';
    case EXPIRED='expired';
    case ONGOING='ongoing';
}
