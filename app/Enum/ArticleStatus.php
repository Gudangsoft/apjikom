<?php

namespace App\Enum;

enum ArticleStatus: int
{
    case DRAFT = 1;
    case PENDING = 2;
    case PUBLISHED = 3;
    case ARCHIEVED = 4;

}
