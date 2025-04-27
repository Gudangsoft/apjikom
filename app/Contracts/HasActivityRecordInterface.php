<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphMany;

interface HasActivityRecordInterface
{
    public function log():MorphMany;
}