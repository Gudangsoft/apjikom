<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Facades\Utils;
use App\Traits\HasActivityRecord;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class WebBanner extends Model implements ActivityRecordable
{
    use HasUlids,HasActivityRecord;

    protected $table='web_banner';

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    protected static $logEvents = ['created','updated','deleted'];

    /** Relationship */

    public function asosiasi():BelongsTo
    {
        return $this->belongsTo(Asosiasi::class);
    }

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    /** Functions */

    public function storagePath()
    {
        return 'web_banner'.DIRECTORY_SEPARATOR.$this->id;
    }

    public function logPath():string
    {
        return storage_path('app/logs/'.$this->storagePath().'/laravel.log');
    }

    public function deleteBanner()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Utils::assets();

        if($disk->delete($this->image))
        {
            return $this->delete();
        }
    }
}
