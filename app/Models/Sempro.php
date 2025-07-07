<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Contracts\TextEditor;
use App\Enum\ActivityMember;
use App\Enum\LogAction;
use App\Enum\SemproRegistrant;
use App\Enum\SemproStatus;
use App\Facades\Utils;
use App\Traits\HasActivityRecord;
use App\Traits\HasPicture;
use App\Traits\HasTextEditor;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class Sempro extends Model implements TextEditor,ActivityRecordable
{
    use HasUlids,HasFactory,HasTextEditor,HasPicture,SoftDeletes,HasActivityRecord;

    const PROSIDING = 'Prosiding';

    const SEMINAR = 'Seminar';

    protected $table = 'sempro';

    protected $guarded=[];

    protected $hidden = ['takeBrosur','asosiasi','created_at','updated_at','deleted_at'];

    protected static $logEvents=['created','updated','deleted'];

    protected static $customEvents = ['created','updated'];

    protected static function booted():void
    {
        foreach(static::$customEvents as $event)
        {
            static::$event(function($sempro)use($event){

                if($event=='created')
                {
                    $sempro->logWrite(LogAction::PUBLISHED_SEMPRO->value,Auth::user());
                }

                if($event=='updated')
                {
                    if(array_key_exists('cetak_sertifikat',$sempro->getDirty()) && $sempro->cetak_sertifikat)
                    {
                        $sempro->logWrite(LogAction::READY_PRINT_CERTIFIED->value,Auth::user());
                    }
                }
            });
        }
    }
    /** Relationship */

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function asosiasi():BelongsTo
    {
        return $this->belongsTo(Asosiasi::class,'asosiasi_id');
    }

    public function peserta():HasMany
    {
        return $this->hasMany(Peserta::class,'sempro_id','id');
    }

    public function datapeserta():HasOne
    {
        return $this->hasOne(Peserta::class,'sempro_id','id')->where('account_id',Auth::user()->id);
    }

    public function memberActivity():MorphMany
    {
        return $this->morphMany(MemberActivity::class,'subject');
    }

    public function absenList():HasMany
    {
        return $this->hasMany(PesertaAbsensi::class,'sempro_id','id');
    }

    /** Function */

    public function isReadyPrintSertifikat():bool
    {
        $closeDate = Carbon::createFromFormat('d-m-Y',$this->tgl_selesai);

        return (bool) $this->cetak_sertifikat && $closeDate->lessThan(now()) && $this->sertifikat_sempro;
    }

    public function isOpenAbsensi():bool
    {
        if (! $this->absensi) {
            return false;
        }
    
        if ($this->absensi_manual) {
            return true;
        }

        if (is_null($this->absensi_open_at) || is_null($this->absensi_close_at)) {
            return false;
        }
    
        $open  = Carbon::parse($this->absensi_open_at);
        $close = Carbon::parse($this->absensi_close_at);
    
        return now()->between($open, $close);
    }

    public function joinSempro($account)
    {
        $isMember = $this->asosiasi()->hasMemberActive($account)->exists();

        $join =  $this->peserta()
                    ->create([
                        'account_id'=>$account->id,
                        'kode'=>Utils::codeGenerator('PA'),
                        'is_member'=>$isMember,
                        'amount'=>$isMember?$this->member:$this->non_member,
                    ]);

        if($join->exists)
        {
            $this->logWrite(ActivityMember::WANT_SEMPRO->value,$account);

            $this->memberActivity()
                    ->create([
                        'action'=>ActivityMember::WANT_SEMPRO,
                        'account_id'=>$account->id
                    ]);
        }

        return $join->exists;
    }

    public function totalPesertaYangTerverifikasi()
    {
        return $this->peserta()
                    ->whereNotNull('payment_validate_at')
                    ->whereNotNull('approve_by')
                    ->count();
    }

    public function openRegistration()
    {
        $openDate = Carbon::createFromFormat('d-m-Y',$this->tgl_buka);

        $closeDate = Carbon::createFromFormat('d-m-Y',$this->tgl_selesai);

        if($this->kunci_sempro)
        {
            return SemproRegistrant::LOCKED;
        }

        $status = $this->checkSchedule($openDate,$closeDate);

        if($status==SemproStatus::EXPIRED)
        {
            return SemproRegistrant::CLOSED;
        }

        if(!$this->status || ( $status == SemproStatus::UPCOMING))
        {
            return SemproRegistrant::NOTAVAILABLE;
        }

        if($this->kouta!==0 && $this->totalPesertaYangTerverifikasi()>=$this->kouta)
        {
           return SemproRegistrant::FULL;
        }

        if($status==SemproStatus::ONGOING)
        {
            return SemproRegistrant::OPEN;
        }

    }

    public function labelReader($model)
    {
        $model->status_label = $model->status==1 ? 'active' : 'deactivated';
        $model->asosiasi_logo =  $model->asosiasi?->logo;
        $model->asosiasi_label = $model->asosiasi->nama;
        $model->jenis_label = $model->jenis==1 ? Sempro::PROSIDING : Sempro::SEMINAR;
        $model->brosur_preview = $model->brosur ? Utils::getPrefixUrl($model->brosur,Picture::PREVIEW) : null;
        $model->sertifikat_sempro_preview = $model->sertifikat_sempro ? Utils::getPrefixUrl($model->sertifikat_sempro,Picture::PREVIEW) : null;

        $openDate = Carbon::createFromFormat('d-m-Y',$model->tgl_buka);
        $closeDate = Carbon::createFromFormat('d-m-Y',$model->tgl_selesai);

        $model->schedule = $this->checkSchedule($openDate,$closeDate);
    }

    public function checkSemproStatus()
    {
        $openDate = Carbon::createFromFormat('d-m-Y',$this->tgl_buka);
        $closeDate = Carbon::createFromFormat('d-m-Y',$this->tgl_selesai);

        return $this->checkSchedule($openDate,$closeDate);
    }

    public function checkSchedule($openDate,$closeDate)
    {
        $today = now();

        if ($openDate->lessThanOrEqualTo($today) && $closeDate->greaterThanOrEqualTo($today)) {
            return SemproStatus::ONGOING;
        }
        
        if ($openDate->greaterThan($today)) {
            return SemproStatus::UPCOMING;
        }
        
        if($closeDate->lessThan($today))
        {
            return SemproStatus::EXPIRED;
        }   

    }

    public function asosiasiManageBy($user)
    {
        if($user->super())return;

        if(!$this->asosiasi()->adminArea($user->id)->exists())
        {
            abort(401,__('auth.unauthorized'));
        }
    }

    public function logPath():string
    {
        $path = "sempro/$this->id";

        return storage_path('app/logs/'.$path.'/laravel.log');
    }

    public function updateBrosur($image):?string
    {
        $savedBrosur = $this->updatePicture($image,'sempro.brosur',['preview']);

        if(!$savedBrosur->exists)return null;

        $preview = Utils::imagePreview($image->getRealPath(),600);

        $savedPreview = Utils::saveGraphicToAsset($preview,$this->storagePath(),Image::setPreview($image->hashName()));

        $savedData = $this->update(['brosur'=>$savedBrosur->url]);

        return $savedData && $savedPreview ? $savedBrosur->url :null;
    }

    public function absensiPeserta($image):?string
    {
        $savedImage = $this->updatePicture($image,'absensi.peserta');

        if(!$savedImage->exists)return null;

        return $savedImage ? $savedImage->url : null;
    }

    public function updateSertifikat($image):?string
    {
        $savedSertifikat = $this->updatePicture($image,'sempro.sertifikat',['preview']);

        if(!$savedSertifikat->exists)return null;

        $preview = Utils::imagePreview($image->getRealPath(),300);

        $savedPreview = Utils::saveGraphicToAsset($preview,$this->storagePath(),Image::setPreview($image->hashName()));

        $savedData = $this->update(['sertifikat_sempro'=>$savedSertifikat->url]);

        return $savedData && $savedPreview ? $savedSertifikat->url : null;
    }

    public function storagePath()
    {
        return 'sempro'.DIRECTORY_SEPARATOR.$this->id;
    }
    
    public function createSempro(array $data)
    {
        $data['kode']=Utils::codeGenerator('SM');
        $data['absensi']=true;

        return $this->create($data);
    }

    public function getPeserta($account)
    {
        return $this->peserta()
                    ->where('account_id',$account->id)
                    ->firstOrFail();
    }

    public function isActive()
    {
        if(!(bool)$this->status)
        {
            abort(404);
        }
    }

    /** Scope Query */

    public function scopeOngoingSempro($query)
    {
        return $query->with(['asosiasi:id,nama,logo'])
                    ->filterSemproStatus(SemproStatus::ONGOING->value)
                    ->active()
                    ->withCount(['peserta as total_peserta'=>function($query){
                        $query->whereNotNull('payment_validate_at')
                                ->whereNotNull('approve_by');
                    }])
                    ->orderBy('tgl_buka','desc');
    }

    public function scopeFilterSemproStatus($query, $status)
    {

        return match($status)
        {
            SemproStatus::ONGOING->value=>$query->whereDate('tgl_buka','<=',now())
                                                ->whereDate('tgl_selesai','>=',now()),
            SemproStatus::UPCOMING->value=>$query->whereDate('tgl_buka','>',now()),
            SemproStatus::EXPIRED->value=>$query->whereDate('tgl_selesai','<',now()),
            default=>$query
        };
    }

    public function scopeHasPeserta($query,$account)
    {
        return $query->whereHas('peserta',function($q)use($account){
            $q->where('account_id',$account->id);
        });
    }

    public function scopeSearch($query,$key)
    {
        return $query->where('judul','like','%'.$key.'%');
    }

    public function scopeFilterDate($query,$startDate,$endDate)
    {
        return $query->whereBetween('tgl_buka',[$startDate,$endDate])
                ->whereBetween('tgl_selesai',[$startDate,$endDate]);
    }

    public function scopeAsosiasiAdminArea($query,$user)
    {
        return $query->whereHas('asosiasi',function($q)use($user){
            $q->adminArea($user->id);
        });
    }

    public function scopeActive($query)
    {
        return $query->where('status',true);
    }

    /** Accessor & Mutators */

    public function getAsosiasiLabelAttribute()
    {
        $asosiasi = $this->asosiasi;

        return !$asosiasi ? null : $asosiasi->nama;
    }

    public function getTglBukaAttribute($value)
    {
        return $this->tgl_buka = Utils::utcIndo($value);
    }

    public function getTglSelesaiAttribute($value)
    {
        return $this->tgl_selesai = Utils::utcIndo($value);
    }

    public function setTglBukaAttribute($value):void
    {
        $this->attributes['tgl_buka'] = Utils::indoUtc($value);
    }

    public function setTglSelesaiAttribute($value):void
    {
        $this->attributes['tgl_selesai'] = Utils::indoUtc($value);
    }

    public function getOpenDateAttribute()
    {
        return Carbon::createFromFormat('d-m-Y',$this->tgl_buka)->translatedFormat('d F Y');
    }

    public function getCloseDateAttribute()
    {
        return Carbon::createFromFormat('d-m-Y',$this->tgl_selesai)->translatedFormat('d F Y');
    }
}
