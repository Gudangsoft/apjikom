<?php

namespace App\Enum;

enum SemproRegistrant: string
{
    case NOTAVAILABLE = 'notavailable';
    case OPEN = 'open';
    case CLOSED = 'closed';
    case LOCKED = 'locked';
    case FULL ='full';
}
