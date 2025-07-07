<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Contracts\TextEditor;
use App\Enum\ActivityMember;
use App\Enum\LogAction;
use App\Enum\WebConfigName;
use App\Facades\Utils;
use App\Models\Scopes\StatusScope;
use App\Traits\HasActivityRecord;
use App\Traits\HasMemberAsosiasi;
use App\Traits\HasPicture;
use App\Traits\HasTextEditor;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

#[ScopedBy(StatusScope::class)]
class Asosiasi extends Model implements TextEditor,ActivityRecordable
{
    /** @use HasFactory<\Database\Factories\AsosiasiFactory> */
    use HasFactory,HasUlids,HasTextEditor,HasPicture,SoftDeletes,HasMemberAsosiasi,HasActivityRecord;

    protected $table = 'asosiasi';

    protected $guarded = [];

    protected $hidden = [
        'sertifikat_asosiasi',
        'sk_pengangkatan',
        'kartu_anggota',
        'tipeAsosiasi',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected static $logEvents=['created','updated','deleted'];

    /** Relationship */

    public function memberActivity():MorphMany
    {
        return $this->morphMany(MemberActivity::class,'subject');
    }

    public function memberNotification():MorphMany
    {
        return $this->morphMany(MemberNotification::class,'subject');
    }

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function tipeAsosiasi() : BelongsTo
    {
        return $this->belongsTo(TipeAsosiasi::class,'tipe_asosiasi_id');
    }

    public function account():BelongsToMany
    {
        return $this->belongsToMany(Account::class,'member_asosiasi','asosiasi_id','account_id')
                    ->withPivot(['joined_at','validate_at','valid_until','revalidate_at']);
    }

    public function admin():BelongsToMany
    {
        return $this->belongsToMany(User::class,'admin_asosiasi','asosiasi_id','user_id')
                    ->withTimestamps();
    }

    public function sempro():HasMany
    {
        return $this->hasMany(Sempro::class,'asosiasi_id');
    }

    public function article():HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function articleCategory():HasMany
    {   
        return $this->hasMany(ArticleCategory::class);
    }

    public function banner():HasMany
    {
        return $this->hasMany(WebBanner::class);
    }

    public function web():HasOne
    {
        return $this->hasOne(WebAsosiasi::class,'asosiasi_id','id');
    }

    /** Scope Query */

    public function scopeSearch($query,$key)
    {
        return $query->where('nama','like','%'.$key.'%');
    }

    public function scopeAdminArea($query,$userId)
    {
        return $query->whereHas('admin',function($q)use($userId){
            $q->where('user_id',$userId);
        });
    }

    public function scopeHasMemberActive($query,$account)
    {
        return $query->whereHas('account',function($q)use($account){
                    $q->where('member_asosiasi.account_id',$account->id)
                        ->whereNotNull('member_asosiasi.validate_at')
                        ->where('member_asosiasi.valid_until','>=',today());
        });
    }

    /** Function */

    public function setConfigWeb(Asosiasi $asosiasi,WebConfigName $config,array $configuration,array $columToUpdate)
    {
        $update = $asosiasi->web()
            ->upsert($configuration,uniqueBy:['asosiasi_id'],update:$columToUpdate);

        if($update)
        {
            $asosiasi->logWriteContext(WebAsosiasi::setConfigName($config),$asosiasi->customDirty($configuration),Auth::user());
        }    

        return $update;
    }

    public function removeAdmin(Asosiasi $asosiasi,User $user)
    {
        $remove = $asosiasi->admin()->detach($user->id);

        if(!$asosiasi->admin()->where('user_id',$user->id)->exists())
        {
            $asosiasi->logWriteContext(LogAction::REMOVE_ADMIN_ASOSIASI->value,['user_id'=>$user->id],Auth::user());
        }

        return $remove;
    }

    public function addAdmin(Asosiasi $asosiasi,User $user)
    {
        $add = $asosiasi->admin()->syncWithoutDetaching($user->id);

        if($asosiasi->admin()->where('user_id',$user->id)->exists())
        {
            $asosiasi->logWriteContext(LogAction::ADD_ADMIN_ASOSIASI->value,['user_id'=>$user->id],Auth::user());
        }

        return $add;
    }

    public function wantReactivate(Account $account)
    {
        $update = $this->account()->updateExistingPivot($account->id,[
                    'revalidate_at'=>now()->format('Y-m-d')
                    ]);

        $this->memberActivity()->create([
            'account_id'=>$account->id,
            'action'=>ActivityMember::WANT_REVALIDATE->value
        ]);

        $this->memberNotification()->create([
            'account_id'=>$account->id,
            'action'=>ActivityMember::WANT_REVALIDATE->value
        ]);

        $this->logWrite(ActivityMember::WANT_REVALIDATE->value,$account);

        return $update;
    }

    public function wantJoin(Account $account)
    {
        $join = $account->asosiasi()->syncWithoutDetaching($this->id);

        $this->memberActivity()->create([
            'account_id'=>$account->id,
            'action'=>ActivityMember::WANT_JOIN->value
        ]);

        $this->memberNotification()->create([
            'account_id'=>$account->id,
            'action'=>ActivityMember::WANT_JOIN->value
        ]);

        $this->logWrite(ActivityMember::WANT_JOIN->value,$account);

        return $join;
    }

    public function reactivateMember(Account $account)
    {
        $context = ['approve_by'=>Auth::user()->id];

        $approve = $this->account()
                    ->updateExistingPivot($account->id,[
                    'revalidate_at'=>null,
                    'validate_at'=>now()->format('Y-m-d'),
                    'valid_until'=>now()->addMonths($this->keanggotaan)->format('Y-m-d')
                ]);

        $this->memberActivity()
                ->create([
                    'action'=>ActivityMember::RENEW_MEMBER->value,
                    'account_id'=>$account->id,
                    'context'=>json_encode($context)
                ]);

        if($notification = $this->notifiedAccount($account,ActivityMember::WANT_REVALIDATE)->first())
        {
            $notification->delete();
        }
        
        $this->logWriteContext(ActivityMember::RENEW_MEMBER->value,$context,$account);

        return $approve;

    }

    public function notifiedAccount(Account $account,ActivityMember $activityMember)
    {
        return $this->memberNotification()
                ->where('account_id',$account->id)
                ->where('action',$activityMember->value);

    }

    public function approveMember(Account $account)
    {
        $context = ['approve_by'=>Auth::user()->id];

        $approve = $this->account()
                        ->updateExistingPivot($account->id,[
                            'joined_at'=>now()->format('Y-m-d'),
                            'validate_at'=>now()->format('Y-m-d'),
                            'valid_until'=>now()->addMonths($this->keanggotaan)->format('Y-m-d')
                        ]);

        $this->memberActivity()
                        ->create([
                            'action'=>ActivityMember::JOIN_ASOSIASI->value,
                            'account_id'=>$account->id,
                            'context'=>json_encode($context)
                        ]);

        if($notification = $this->notifiedAccount($account,ActivityMember::WANT_JOIN)->first())
        {
            $notification->delete();
        }

        $this->logWriteContext(ActivityMember::JOIN_ASOSIASI->value,$context,$account);

        return $approve;
    }

    public function addBannerWebsite(Asosiasi $asosiasi,array $data)
    {
        $banner = Utils::saveGraphicToAsset($data['image'],$this->storagePath());

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */

        $disk = Utils::assets();

        $link = $disk->url($banner);

        $data['link']=$link;

        $data['image']=$banner;

        return $asosiasi->banner()->create($data);

    }

    public function alreadyJoined($account):bool
    {
        return $this->account()
                    ->wherePivot('account_id',$account->id)
                    ->wherePivotNotNull('validate_at')
                    ->wherePivotNotNull('valid_until')
                    ->exists();
    }

    public function isMemberActive($account)
    {
        return $this->account()
                    ->with(['detail'])
                    ->where('member_asosiasi.account_id',$account->id)
                    ->wherePivotNotNull('validate_at')
                    ->wherePivot('valid_until','>=',today())
                    ->firstOrFail();
    }

    public function memberActive()
    {
        return $this->account()
                    ->wherePivotNotNull('validate_at')
                    ->wherePivot('valid_until','>=',today());
    }



    public function hasAdmin($user)
    {
        if($user->super())return;

        if(!$this->admin()->where('user_id',$user->id)->exists())
        {
            abort(401,__('auth.unauthorized'));
        }
    }

    public function updateLogo($image):?string
    {
        $saved = $this->updatePicture($image,'asosiasi.logo');

        if(!$saved)return null;

        $update = $this->update([
            'logo'=>$saved->url
        ]);

        return $update ? $saved->url :null;
    }

    public function updateMembercard($image):?string
    {
        $saved = $this->updatePicture($image,'asosiasi.membercard');

        if(!$saved)return null;

        $update = $this->update([
            'kartu_anggota'=>$saved->url
        ]);

        return $update ? $saved->url :null;

    }

    public function logPath():string
    {
        return storage_path('app/logs/'.$this->storagePath().'/laravel.log');
    }

    public function createAsosiasi(array $data)
    {
        $data['kode']=Utils::codeGenerator('AS');
        
        return $this->create($data);
    }

    public function storagePath()
    {
        return 'asosiasi'.DIRECTORY_SEPARATOR.$this->id;
    }

    /** Accessor & Mutators */

    public function getAsosiasiLabelAttribute()
    {
        return Str::headline($this->nama);
    }

}
