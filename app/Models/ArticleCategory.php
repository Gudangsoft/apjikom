<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Traits\HasActivityRecord;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

class ArticleCategory extends Model implements ActivityRecordable
{
    use HasUlids,HasActivityRecord;

    protected $guarded = [];

    protected $table = 'article_categories';

    protected static $logEvents=['created','updated','deleted'];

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

    public function addCategory($data)
    {
        $action = $this->upsert($data,uniqueBy:['name'],update:['name']);

        $category = $this->query()
                        ->where('name',$data['name'])
                        ->first();

        $category->logWriteContext('created',$this->customDirty($data),Auth::user());

        return $action;
    }

    public function storagePath()
    {
        return 'articlecategory'.DIRECTORY_SEPARATOR.$this->id;
    }

    public function logPath():string
    {
        return storage_path('app/logs/'.$this->storagePath().'/laravel.log');
    }
}
