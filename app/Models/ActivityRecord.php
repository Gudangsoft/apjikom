<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityRecord extends Model
{
    use HasUlids;

    protected $table = 'activity_log';

    protected $guarded=[];

    const UPDATED_AT = null;

    /** Relationship */

    public function subject():MorphTo
    {
        return $this->morphTo();
    }

    public function actor():MorphTo
    {
        return $this->morphTo();
    }

}
