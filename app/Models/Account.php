<?php

namespace App\Models;

use App\Contracts\ActionablePermission;
use App\Contracts\ActivityRecordable;
use App\Contracts\Identiable;
use App\Enum\LogAction;
use App\Enum\MemberStatus;
use App\Enum\PesertaStatus;
use App\Notifications\EmailVerifyAccount;
use App\Notifications\ResetPasswordAccount;
use App\Traits\HasActionablePermission;
use App\Traits\HasActivityRecord;
use App\Traits\HasMemberAsosiasi;
use App\Traits\HasPicture;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Account extends User implements ActionablePermission,MustVerifyEmail,Identiable,ActivityRecordable
{
    public const ACTIVE = 'active';
    public const BANNED = 'banned';

    use HasUlids,
        Notifiable,
        HasFactory,
        HasApiTokens,
        HasActionablePermission,
        HasPicture,
        HasMemberAsosiasi,
        HasActivityRecord;

    protected $guarded = [];

    protected $hidden = [
        'google_id',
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

    protected static $logEvents = ['created'];

    protected static function booted():void
    {

        static::updated(function($model){

            $changed = $model->getDirty();

            if(array_key_exists('password',$changed))
            {
                $model->logWrite(LogAction::UPDATE_PASSWORD->value,Auth::user());
            }

            if(array_key_exists('email_verified_at',$changed))
            {
                $model->logWrite(LogAction::ACCOUNT_VERIFIED_EMAIL->value,Auth::user());
            }

            $allowed = ['name','avatar','status'];

            if(array_intersect($allowed,array_keys($changed)))
            {
                $model->logWrite('updated',Auth::user());
            }
        });
    }

    /** Relationship */

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function role():BelongsTo
    {
        return $this->belongsTo(Role::class,'role_id');
    }

    public function asosiasi():BelongsToMany
    {
        return $this->belongsToMany(Asosiasi::class,'member_asosiasi','account_id','asosiasi_id')
                    ->withPivot(['joined_at','validate_at','valid_until','revalidate_at']);
    }

    public function detail():HasOne
    {
       return $this->hasOne(AccountDetail::class,'id','account_id');
    }

    public function peserta():HasMany
    {
        return $this->hasMany(Peserta::class,'account_id','id');
    }

    /** Function */

    public function logLogin()
    {
        $this->logWriteContext(LogAction::LOGIN_ACCOUNT->value,['ua'=>request()->userAgent(),'ip'=>request()->ip()],$this);
    }

    public function getIdentity()
    {
        $this->makeHidden(['account_id','status']);

        return $this;
    }

    public function followSempro($request)
    {
        return $this->peserta()
                ->select(
                'peserta.id',
                'peserta.kode',
                'peserta.account_id',
                'peserta.sempro_id',
                'peserta.absen_at',
                'peserta_absensi.image as absensi_image'
                )
                ->leftJoin('peserta_absensi', function ($join) {
                    $join->on('peserta.account_id', '=', 'peserta_absensi.account_id')
                    ->on('peserta.sempro_id', '=', 'peserta_absensi.sempro_id');
                })
                ->pesertaStatus(PesertaStatus::VERIFIED->value)
                ->whereHas('sempro', function ($query) use ($request) {
                    $query->when($request->filled('search'), function ($q) use ($request) {
                        $q->search($request->search);
                    });
                })
                ->with([
                    'account:id,name,avatar',
                    'sempro:id,judul,cetak_sertifikat,asosiasi_id,tgl_buka,tgl_selesai,brosur,absensi,absensi_manual',
                    'sempro.asosiasi:id,nama,logo',
                ]);
    }

    public function hasRole(string $role)
    {
        return $this->role?->name == $role;
    }

    public function updateAvatar($image):?string
    {
        $savedAvatar = $this->updatePicture($image,'avatar');

        if(!$savedAvatar->exists)return null;

        $update = $this->update([
            'avatar'=>$savedAvatar->url
        ]);

        return $update ? $savedAvatar->url : null;
    }

    public function storagePath():string
    {
        return 'account'.DIRECTORY_SEPARATOR.$this->id;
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
        $path = "account".DIRECTORY_SEPARATOR.$this->id;

        return storage_path('app/logs/'.$path.'/laravel.log');
    }

    public function hasDetail():bool
    {
        return boolval($this->account_id);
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

    public function pesertaFromSempro($sempro)
    {
        return $this->peserta()
                    ->where('account_id',$this->id)
                    ->where('sempro_id',$sempro->id)
                    ->firstOrFail();
    }

    /** Scope Query */

    public function scopeManageByAdmin($query,$user,$request)
    {
        if($user->super())
        {
            if($request->filled('asosiasi_id'))
            {
                $query->whereHas('asosiasi',function($q)use($request){
                    $q->where('asosiasi_id',$request->validated('asosiasi_id'));
                })->with(['asosiasi']);
            }
        }else
        {
            $allowed = $user->asosiasi->pluck('id')->toArray();
            
            $query->whereHas('asosiasi',function($q)use($request,$allowed){
                
                if($request->filled('asosiasi_id'))
                {
                    if(in_array($request->validated('asosiasi_id'),$allowed))
                    {
                        $q->where('asosiasi_id',$request->validated('asosiasi_id'));
                    }else
                    {
                        $q->whereRaw('0=1');
                    }
                    
                }else
                {
                    $q->whereIn('asosiasi_id',$allowed);
                }
            })
            ->with(['asosiasi'=>function($query)use($allowed){
                $query->whereIn('asosiasi_id',$allowed);
            }]);
        }
    }

    public function scopeFilterMemberStatus($query, $status)
    {
        return $query->whereHas('asosiasi',function($query)use($status){

            $today = Carbon::today();

            return match($status)
            {
                MemberStatus::ACTIVE->value=>$query->whereNotNull('validate_at')
                                                    ->where('valid_until','>=',$today),
                MemberStatus::PENDING->value=>$query->whereNull('validate_at'),
                MemberStatus::EXPIRED->value=>$query->whereNotNull('validate_at')
                                                        ->whereNotNull('valid_until')
                                                        ->where('valid_until','<=',$today)
                                                        ->whereNull('revalidate_at'),
                MemberStatus::REVALIDATE->value=>$query->whereNotNull('revalidate_at'),
                default=>$query
            };
        });
    }
    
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
