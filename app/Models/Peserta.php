<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasUlids;

    protected $table = 'peserta';

    protected $fillable = [
        'name',
        'email',
        'role_id',
        'password'
    ];
}
