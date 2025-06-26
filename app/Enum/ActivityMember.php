<?php

namespace App\Enum;

enum ActivityMember :string
{
    case WANT_JOIN = 'want.join' ;
    case JOIN_ASOSIASI = 'join.asosiasi';
    case WANT_REVALIDATE = 'want.revalidate';
    case RENEW_MEMBER = 'renew.member';
    case WANT_SEMPRO = 'want.sempro';
    case JOIN_SEMPRO = 'join.sempro';
}