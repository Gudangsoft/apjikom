<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberAsosiasi extends Model
{
    protected $table = 'member_asosiasi';

    public function scopeActiveMember($query)
    {
        $query->whereNotNull('member_asosiasi.validate_at')
                ->where('member_asosiasi.valid_until','>=',today());
    }
}
