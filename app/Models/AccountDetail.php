<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AccountDetail extends Model
{
    use HasUlids;

    protected $table = 'account_detail';

    protected $guarded = [];

    protected $hidden = [
        'id',
        'created_at',
        'updated_at'
    ];

    /** Function */

    public function completingProfile(array $data)
    {
       return $this->updateOrCreate($data);
    }
}
