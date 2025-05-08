<?php

namespace App\Models;

use App\Contracts\HasActivityRecordInterface;
use App\Contracts\HasImage;
use App\Facades\Utils;
use App\Logging\HasActivityRecord;
use App\Traits\HasTextEditor;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

class Sempro extends Model implements HasActivityRecordInterface,HasImage
{
    use HasUlids,HasActivityRecord,HasFactory,HasTextEditor;

    protected $table = 'sempro';

    protected $guarded=[];

    protected $hidden = ['asosiasi','created_at','updated_at'];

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

    /** Function */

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

    public function getAsosiasiDataAttribute()
    {
        return $this->asosiasi()->select('id','nama')->first();
    }

    public function getTglBukaAttribute($value)
    {
        return $this->tgl_buka = Carbon::createFromFormat('Y-m-d',$value)->format('d-m-Y');
    }

    public function getTglSelesaiAttribute($value)
    {
        return $this->tgl_selesai = Carbon::createFromFormat('Y-m-d',$value)->format('d-m-Y');
    }

    public function setTglBukaAttribute($value)
    {
        $this->attributes['tgl_buka'] = Carbon::createFromFormat('d-m-Y', $value)->format('Y-m-d');
    }

    public function setTglSelesaiAttribute($value)
    {
        $this->attributes['tgl_selesai'] = Carbon::createFromFormat('d-m-Y', $value)->format('Y-m-d');
    }
}
