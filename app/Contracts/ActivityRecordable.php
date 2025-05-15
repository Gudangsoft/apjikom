<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphMany;

interface ActivityRecordable
{
    public function log():MorphMany;
    public function logPath():string;
}