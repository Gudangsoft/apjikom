<?php

namespace App\Models;

use App\Utils\ActionablePermission;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model implements ActionablePermission
{
    use HasUlids,HasFactory;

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
