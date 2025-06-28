<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class MemberActivity extends Model
{
    use HasUlids;

    protected $table = 'member_activity';

    protected $guarded = [];

    protected $visible =['action','account','activity'];

    /** Relationship */

    public function subject()
    {
        return $this->morphTo();
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    

}
