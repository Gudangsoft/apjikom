<?php

namespace App\Enum;

enum PesertaStatus: string
{
    case VERIFIED='Verified';
    case WAITING_PAYMENT='waiting_payment';

}
