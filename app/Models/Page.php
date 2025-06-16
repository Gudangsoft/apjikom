<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Contracts\TextEditor;
use App\Enum\BooleanStatus;
use App\Traits\HasActivityRecord;
use App\Traits\HasTextEditor;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Page extends Model implements TextEditor,ActivityRecordable
{
    use HasUlids,HasTextEditor,HasActivityRecord;

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    protected static $logEvents=[];

    protected static $customEvents=['creating','updating'];

    protected static function booted():void
    {
        foreach(static::$customEvents as $event)
        {
            static::$event(function($page)use($event){

                if($event=='creating')
                {
                    if(empty($page->slug))
                    {
                        $page->slug = static::generateUniqueSlug($page);
                    }
                }

                if($event=='updating')
                {
                    if(array_key_exists('title',$page->getDirty()))
                    {
                        $page->slug = static::generateUniqueSlug($page,true);
                    }
                }

                $actor = [
                    'action'=>$event,
                    'actor_id'=>Auth::user()?->id ?? 'system',
                    'actor_type'=>Auth::user() ? get_class(Auth::user()) : 'system'
                ];
                
                static::recordDatabase($page,$actor);
                
                static::recordFile($page,$actor);
            });
        }
    }

    protected static function generateUniqueSlug($page,$update=false):string
    {
        $baseSlug = Str::slug($page->title);
        $slug = $baseSlug;
        $count =1;

        while(static::query()->when($update,fn($q)=>$q->where('id','!=',$page->id))->where('asosiasi_id',$page->asosiasi_id)->where('slug',$slug)->exists())
        {
            $slug ="{$baseSlug}-{$count}";
            $count++;
        }

        return $slug;
    }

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

    public function isPublished()
    {
        if($this->published != BooleanStatus::TRUE->value)
        {
            abort(404);
        }
    }

    public function resolveRouteBinding($value,$field = null)
    {
        return Str::isUlid($value)
                ? $this->where('id',$value)->firstOrFail()
                : $this->where('slug',$value)->firstOrFail();
    }

    public function link(string $website)
    {
        $parts = parse_url($website);

        $base = $parts['scheme'] . '://' . $parts['host'];

        return $website ? $base.'/'.$this->urlSlug : '#';
    }


    public function storagePath()
    {
        return 'page'.DIRECTORY_SEPARATOR.$this->id;
    }

    public function logPath():string
    {
        return storage_path('app/logs/'.$this->storagePath().'/laravel.log');
    }

    /** Scope Query */

    public function scopeSearch($query,$key)
    {
        return $query->where('title','like','%'.$key.'%');
    }

    public function scopeAsosiasiAdminArea($query,$user)
    {
        return $query->whereHas('asosiasi',function($q)use($user){
            $q->adminArea($user->id);
        });
    }

    public function scopePublishStatus($query,$key)
    {
        return $query->where('published',$key);
    }

    /** Accessor & Mutators */

    public function getUrlSlugAttribute()
    {
        return 'pages/'.$this->slug;
    }

}
