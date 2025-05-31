<?php

namespace App\Enum;

enum PesertaStatus: string
{
    case VERIFIED='verified';
    case WAITING_PAYMENT='waiting_payment';
    case PAYMENT_VERIFICATION = 'payment_verification';

}
