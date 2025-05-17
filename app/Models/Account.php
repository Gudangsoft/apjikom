<?php

namespace App\Models;

use App\Contracts\ActionablePermission;
use App\Contracts\ActivityRecordable;
use App\Facades\Utils;
use App\Notifications\EmailVerifyAccount;
use App\Notifications\ResetPasswordAccount;
use App\Traits\HasActionablePermission;
use App\Traits\HasActivityRecord;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Account extends User implements ActionablePermission,MustVerifyEmail,ActivityRecordable
{
    use HasUlids,Notifiable,HasFactory,HasApiTokens,HasActionablePermission,HasActivityRecord;

    protected $guarded = [];

    protected $hidden = [
        'google_id',
        'takeAvatar',
        'password',
        'remember_token',
        'email_verified_at',
        'via',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    protected static $logEvents = ['created','updated'];

    /** Relationship */

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function role():BelongsTo
    {
        return $this->belongsTo(Role::class,'role_id');
    }

    public function hasRole(string $role)
    {
        return $this->role?->name == $role;
    }

    public function asosiasi()
    {
        return $this->belongsToMany(Asosiasi::class,'member_asosiasi','asosiasi_id','account_id')
                    ->withPivot('validate_at');
    }

    public function detail():HasOne
    {
       return $this->hasOne(AccountDetail::class,'id','account_id');
    }

    public function takeAvatar():MorphOne
    {
        return $this->morphOne(Picture::class,'picturable');
    }

    /** Function */

    public function updateAvatar($image):?string
    {
        $disk = Image::disk();

        if($this->takeAvatar)
        {
            $disk->delete($this->takeAvatar->path);

            $this->takeAvatar->delete();
        }

        $path = Utils::saveImageToAsset($image,$this->imagePath());

        if(!$path)return null;
        
        $saved = $this->takeAvatar()->create([
            'category'=>'avatar',
            'path'=>$path,
        ]);

        return $saved->exists ? $disk->url($path) :null;

    }

    public function imagePath():string
    {
        return 'account/'.$this->id;
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new EmailVerifyAccount);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordAccount($token));
    }

    public function logPath():string
    {
        $path = "account/$this->id";

        return storage_path('app/logs/'.$path.'/laravel.log');
    }

    public function hasDetail()
    {
        return $this->account_id!==null;
    }

    public function hasGoogleAccount() : bool
    {
        return boolval($this->google_id);
    }

    public function createAccount($email,$password):Account
    {
        return $this->create([
            'email'=>$email,
            'role_id'=>(new Role())->roleId('account'),
            'password'=>$password,
            'via'=>request()->getSchemeAndHttpHost()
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

    public function updatePassword(string $password)
    {
        return $this->update([
            'password'=>$password
        ]);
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
