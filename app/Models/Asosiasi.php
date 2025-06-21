<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Contracts\TextEditor;
use App\Enum\ArticleStatus;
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
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[ScopedBy(StatusScope::class)]
class Asosiasi extends Model implements ActivityRecordable,TextEditor
{
    /** @use HasFactory<\Database\Factories\AsosiasiFactory> */
    use HasFactory,HasUlids,HasActivityRecord,HasTextEditor,HasPicture,SoftDeletes,HasMemberAsosiasi;

    protected $table = 'asosiasi';

    protected $guarded = [];

    protected $hidden = [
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

    public function banner()
    {
        return $this->hasMany(WebBanner::class);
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

    public function web()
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
