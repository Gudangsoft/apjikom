<?php

namespace App\Models;

use App\Contracts\HasActivityRecordInterface;
use App\Logging\HasActivityRecord;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

class Sempro extends Model implements HasActivityRecordInterface
{
    use HasUlids,HasActivityRecord,HasFactory;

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
