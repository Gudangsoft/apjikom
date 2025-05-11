<?php

namespace App\Models;

use App\Contracts\ActionablePermission;
use App\Traits\HasActionablePermission;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Account extends User implements ActionablePermission,MustVerifyEmail
{
    use HasUlids,Notifiable,HasFactory,HasApiTokens,HasActionablePermission;

    protected $fillable = [
        'name',
        'email',
        'role_id',
        'password',
        'google_id'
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

    /** Relationship */

    public function role():BelongsTo
    {
        return $this->belongsTo(Role::class,'role_id');
    }

    public function hasRole(string $role)
    {
        return $this->role?->name == $role;
    }

    /** Function */

    public function hasGoogleAccount() : bool
    {
        return boolval($this->google_id);
    }

    public function createAccount($name,$email,$password):Account
    {
        return $this->create([
            'name'=>$name,
            'email'=>$email,
            'role_id'=>(new Role())->roleId('account'),
            'password'=>$password
        ]);
    }

    public function updateGoogleId(string $googleId)
    {
        $this->update(['google_id'=>$googleId]);

        return $this;
    }

    public function verified()
    {
        $this->forceFill([
            'email_verified_at'=>now()
        ]);

        $this->save();

        return $this;
    }

    public function updateName($name)
    {
        $this->update(['name'=>$name]);

        return $this;
    }

    /** Scope Query */

    public function scopeRoleAccount($query)
    {
        $adminId = (new Role())->roleId('account');

        return $query->where('role_id',$adminId);
    }

    public function scopeSearch($query,$key)
    {
        return $query->where('email','like','%'.$key.'%')
                    ->orWhere('name','like','%'.$key.'%');
    }
    
    public function scopeVerifiedAccount($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    /** Accessors & Mutators  */

    public function getFullNameAttribute()
    {
        return Str::headline($this->name);

    }

    public function getProfilePathAttribute()
    {
        return route('account.profiles');
    }
}
