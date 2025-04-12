<?php

namespace App\Models;

use App\Utils\ActionablePermission;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User;
use Illuminate\Notifications\Notifiable;

class Peserta extends User implements ActionablePermission,MustVerifyEmail,ShouldQueue
{
    use HasUlids,Notifiable,HasFactory,HasApiTokens;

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

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getID()
    {
        return $this->id;
    }

    public function role():BelongsTo
    {
        return $this->belongsTo(Role::class,'role_id');
    }

    public function hasRole(string $role)
    {
        return $this->role?->name == $role;
    }
}
