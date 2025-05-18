<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Contracts\TextEditor;
use App\Facades\Utils;
use App\Traits\HasActivityRecord;
use App\Traits\HasPicture;
use App\Traits\HasTextEditor;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sempro extends Model implements ActivityRecordable,TextEditor
{
    use HasUlids,HasActivityRecord,HasFactory,HasTextEditor,HasPicture,SoftDeletes;

    protected $table = 'sempro';

    protected $guarded=[];

    protected $hidden = ['takeBrosur','asosiasi','created_at','updated_at','deleted_at'];

    protected static $logEvents=['created','updated','deleted'];

    /** Relationship */

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function asosiasi()
    {
        return $this->belongsTo(Asosiasi::class,'asosiasi_id');
    }

    /** Function */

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

    public function storagePath()
    {
        return 'sempro'.DIRECTORY_SEPARATOR.$this->id;
    }
    
    public function createSempro(array $data)
    {
        $data['kode']=Utils::codeGenerator('SM');

        return $this->create($data);
    }

    /** Scope Query */

    public function scopeSearch($query,$key)
    {
        return $query->where('judul','like','%'.$key.'%');
    }

    public function scopeFilterDate($query,$startDate,$endDate)
    {
        return $query->whereBetween('tgl_buka',[$startDate,$endDate])
                ->whereBetween('tgl_selesai',[$startDate,$endDate]);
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
}
