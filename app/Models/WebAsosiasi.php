<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Traits\HasActivityRecord;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class WebAsosiasi extends Model implements ActivityRecordable
{
    use HasUlids,HasActivityRecord;

    protected $guarded = [];

    protected $table = 'web_asosiasi';

    protected static $logEvents=['created','updated'];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    /** Relationship */

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function asosiasi()
    {
        return $this->belongsTo(Asosiasi::class);
    }

    /** Functions */

    public function resetWebAsosiasi(array $columns,Asosiasi $asosiasi)
    {
        $columnNull =[];

        foreach($columns as $column)
        {
            $columnNull[$column]=null;
        }

        $columnNull['asosiasi_id']=$asosiasi->id;

        return $this->upsert($columnNull,uniqueBy:['asosiasi_id'],update:$columns);
    }

    public function storagePath()
    {
        return 'web_asosiasi'.DIRECTORY_SEPARATOR.$this->id;
    }

    public function logPath():string
    {
        return storage_path('app/logs/'.$this->storagePath().'/laravel.log');
    }
}
