<?php

namespace App\Enum;

enum MemberStatus: string
{
    case ACTIVE = 'active';
    case PENDING = 'pending';
    case EXPIRED = 'expired';
    case REVALIDATE = 'revalidate';
}
