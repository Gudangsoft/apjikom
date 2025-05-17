<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Contracts\Imageable;
use App\Facades\Utils;
use App\Traits\HasActivityRecord;
use App\Traits\HasTextEditor;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sempro extends Model implements ActivityRecordable,Imageable
{
    use HasUlids,HasActivityRecord,HasFactory,HasTextEditor,SoftDeletes;

    protected $table = 'sempro';

    protected $guarded=[];

    protected $hidden = ['takeBrosur','asosiasi','created_at','updated_at','deleted_at'];

    protected static $logEvents=['created','updated'];

    /** Relationship */

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function asosiasi()
    {
        return $this->belongsTo(Asosiasi::class,'asosiasi_id');
    }

    public function image(): MorphMany
    {
        return $this->morphMany(Image::class,'imageable');
    }

    public function takeBrosur(): HasOne
    {
        return $this->hasOne(Image::class,'id','brosur');
    }

    /** Function */

    public function logPath():string
    {
        $path = "sempro/$this->id";

        return storage_path('app/logs/'.$path.'/laravel.log');
    }


    public function updateBrosur($image):?string
    {
        if($oldBrosur = $this->takeBrosur()->first())
        {
            Image::disk()->delete($oldBrosur->path);
        
            Image::disk()->delete($oldBrosur->previewPath);

            $oldBrosur->delete();
        }

        $preview = Utils::imagePreview($image->getRealPath(),600);

        $savedImage = utils::saveImageToAsset($image,$this->imagePath());

        $savedPreview = Utils::saveImageToAsset($preview,$this->imagePath(),Image::setPreview($image->hashName()));

        if($savedImage && $savedPreview)
        {
            $saved = $this->image()->create([
                'category'=>'brosur',
                'path'=>$savedImage,
            ]);

            $updated = $this->update([
                'brosur'=>$saved->id
            ]);

            return $saved->exists && $updated ? Image::disk()->url($savedImage) : null;
        }
        
    }

    public function imagePath(): string
    {
        return 'sempro/'.$this->id;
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
