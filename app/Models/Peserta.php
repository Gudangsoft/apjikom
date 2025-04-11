<?php

namespace App\Models;

use App\Utils\ActionablePermission;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User; 

class Peserta extends User implements ActionablePermission,MustVerifyEmail
{
    use HasUlids,HasFactory,HasApiTokens;

    protected $table = 'peserta';

    protected $fillable = [
        'name',
        'email',
        'role_id',
        'password'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
        'created_at',
        'updated_at',
    ];

    public function getID()
    {
        return $this->id;
    }
}
