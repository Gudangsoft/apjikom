<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Enum\LogAction;
use App\Enum\WebConfigName;
use App\Traits\HasActivityRecord;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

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

    public function asosiasi():BelongsTo
    {
        return $this->belongsTo(Asosiasi::class);
    }

    /** Functions */

    public function resetWebAsosiasi(array $columns,Asosiasi $asosiasi,WebConfigName $config)
    {
        $columnNull =[];

        foreach($columns as $column)
        {
            $columnNull[$column]=null;
        }

        $columnNull['asosiasi_id']=$asosiasi->id;

        $resetAction =  $this->upsert($columnNull,uniqueBy:['asosiasi_id'],update:$columns);

        $asosiasi->logWriteContext(self::resetConfigName($config),$asosiasi->customDirty($columnNull),Auth::user());

        return $resetAction;
    }

    public static function setConfigName(WebConfigName $config):string
    {
        return 'set-'.$config->value.'.asosiasi';
    }

    public static function resetConfigName(WebConfigName $config):string
    {
        return 'reset-'.$config->value.'.asosiasi';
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
