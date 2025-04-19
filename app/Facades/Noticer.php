<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class Noticer extends Facade{

    protected static function getFacadeAccessor()
    {
        return 'noticer';
    }
}