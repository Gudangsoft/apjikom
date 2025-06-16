<?php

namespace App\Enum;

enum ArticleStatus: int
{
    case DRAFT = 1;
    case PENDING = 2;
    case PUBLISHED = 3;
    case ARCHIEVED = 4;

    public function label()
    {
        return match($this){
            self::DRAFT=>'DRAFT',
            self::PENDING=>'PENDING',
            self::PUBLISHED=>'PUBLISHED',
            self::ARCHIEVED=>'ARCHIEVED',
        };
    }

}
