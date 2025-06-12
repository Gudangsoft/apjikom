<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class WebConfig extends Facade{

    protected static function getFacadeAccessor()
    {
        return 'webconfig';
    }
}