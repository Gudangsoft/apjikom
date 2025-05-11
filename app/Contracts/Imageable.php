<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphMany;

interface Imageable
{
    public function image():MorphMany;
    public function imagePath():string;
}